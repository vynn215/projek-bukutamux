<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Setting;
use App\Services\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

class PublicController extends Controller
{
    private function open(Event $event): Event
    {
        abort_unless($event->is_active, 404);
        return $event;
    }

    public function form(Request $r, Event $event)
    {
        $invite = $r->filled('c') ? Guest::where('event_id', $event->id)->where('code', $r->c)->first() : null;
        return view('guest.form', ['event' => $this->open($event), 'kiosk' => false, 'invite' => $invite]);
    }

    public function kiosk(Event $event)
    {
        return view('guest.kiosk', ['event' => $this->open($event), 'kiosk' => true, 'invite' => null]);
    }

    public function kioskExit(Request $r, Event $event)
    {
        $ok = hash_equals((string) Setting::val('kiosk_pin', '1234'), (string) $r->input('pin'));
        return response()->json(['ok' => $ok], $ok ? 200 : 403);
    }

    public function thanks(Event $event, Guest $guest)
    {
        abort_unless($guest->event_id === $event->id, 404);
        return view('guest.thanks', compact('event', 'guest'));
    }

    public function badge(Request $r, Guest $guest)
    {
        return view('admin.badge', ['guest' => $guest->load('event'), 'print' => $r->boolean('print')]);
    }

    // ---- Undangan: QR + RSVP + ucapan
    public function invitation(Guest $guest)
    {
        return view('guest.invitation', ['guest' => $guest->load('event')]);
    }

    public function rsvp(Request $r, Guest $guest)
    {
        $data = $r->validate([
            'rsvp' => 'required|in:yes,no,maybe',
            'pax' => 'nullable|integer|min:1|max:20',
            'message' => 'nullable|string|max:1000',
        ]);
        $guest->update([
            'rsvp' => $data['rsvp'],
            'pax' => $data['rsvp'] === 'no' ? 0 : ($data['pax'] ?? 1),
            'message' => $data['message'] ?? $guest->message,
        ]);
        return back()->with('ok', 'Terima kasih! Konfirmasi dan ucapan Anda sudah kami terima.');
    }

    // ---- Live wall ucapan
    public function wall(Event $event)
    {
        return view('guest.wall', ['event' => $this->open($event)]);
    }

    public function wallFeed(Event $event)
    {
        $items = Guest::where('event_id', $event->id)->where('message_approved', true)
            ->whereNotNull('message')->where('message', '!=', '')
            ->latest('updated_at')->limit(30)->get(['id', 'name', 'message', 'rsvp', 'updated_at'])
            ->map(fn ($g) => ['id' => $g->id, 'name' => $g->name, 'message' => $g->message, 'rsvp' => $g->rsvp,
                'time' => $g->updated_at->diffForHumans()]);
        return response()->json($items);
    }

    // ---- Scan QR (kiosk)
    public function scan(Request $r, Event $event)
    {
        $guest = Guest::where('event_id', $event->id)->where('code', strtoupper(trim((string) $r->input('code'))))->first();
        if (! $guest) {
            return response()->json(['ok' => false, 'message' => 'QR Code tidak dikenali untuk acara ini.'], 404);
        }
        return response()->json($guest->applyScan($r->input('action') === 'out' ? 'out' : 'in'));
    }

    // ---- Sinkronisasi / pendaftaran (online & antrean offline PWA)
    public function sync(Request $r, Notifier $notifier)
    {
        $items = $r->input('items', []);
        abort_unless(is_array($items) && count($items) <= 50, 422);

        $events = [];
        $results = [];
        $done = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $uuid = $item['client_uuid'] ?? null;
            $slug = $item['event'] ?? '';
            $events[$slug] ??= Event::where('slug', $slug)->where('is_active', true)->first();
            try {
                $res = $events[$slug]
                    ? $this->register($events[$slug], $item, $notifier)
                    : ['client_uuid' => $uuid, 'status' => 'error', 'errors' => ['Acara tidak ditemukan.']];
            } catch (\Throwable $e) {
                report($e);
                continue; // jangan hapus dari antrean; coba lagi nanti
            }
            $results[] = $res;
            $done[] = $uuid; // ok maupun error validasi dianggap selesai agar antrean tidak macet
        }

        return response()->json(['results' => $results, 'synced' => $done]);
    }

    private function register(Event $event, array $i, Notifier $notifier): array
    {
        $uuid = $i['client_uuid'] ?? null;

        $v = Validator::make($i, [
            'client_uuid' => 'required|string|max:64',
            'name' => 'required|string|max:120',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:120',
            'institution' => 'nullable|string|max:150',
            'address' => 'nullable|string|max:255',
            'purpose' => 'nullable|string|max:255',
            'host_name' => 'nullable|string|max:120',
            'host_phone' => 'nullable|string|max:30',
            'host_email' => 'nullable|email|max:120',
            'rsvp' => 'nullable|in:yes,no,maybe',
            'pax' => 'nullable|integer|min:1|max:20',
            'message' => 'nullable|string|max:1000',
            'selfie' => 'nullable|string|max:3000000',
            'signature' => 'nullable|string|max:3000000',
            'custom' => 'nullable|array',
        ], [], ['name' => 'Nama', 'email' => 'Email', 'host_email' => 'Email tuan rumah']);

        $v->after(function ($v) use ($i, $event) {
            if (empty($i['phone']) && empty($i['email'])) {
                $v->errors()->add('phone', 'Isi nomor telepon atau email.');
            }
            if ($event->require_nda && empty($i['nda'])) {
                $v->errors()->add('nda', 'Anda harus menyetujui tata tertib.');
            }
            if ($event->require_selfie && empty($i['selfie'])) {
                $v->errors()->add('selfie', 'Foto selfie wajib diambil.');
            }
            if ($event->require_signature && empty($i['signature'])) {
                $v->errors()->add('signature', 'Tanda tangan wajib diisi.');
            }
            foreach ($event->custom_fields ?? [] as $f) {
                if (! empty($f['required']) && blank($i['custom'][$f['key']] ?? null)) {
                    $v->errors()->add('custom', $f['label'].' wajib diisi.');
                }
            }
        });

        if ($v->fails()) {
            return ['client_uuid' => $uuid, 'status' => 'error', 'errors' => $v->errors()->all()];
        }

        // Idempoten: data offline yang terkirim dua kali tidak membuat duplikat
        if ($exists = Guest::where('client_uuid', $uuid)->first()) {
            return $this->okResult($event, $exists);
        }

        $guest = null;
        if (! empty($i['invitation_code'])) {
            $guest = Guest::where('event_id', $event->id)->where('code', $i['invitation_code'])->first();
        }
        $guest ??= new Guest(['event_id' => $event->id, 'category' => 'regular', 'source' => 'walkin']);

        $at = now();
        try {
            if (! empty($i['captured_at'])) {
                $c = Carbon::parse($i['captured_at']);
                if ($c->lte(now())) {
                    $at = $c;
                }
            }
        } catch (\Throwable $e) {
        }

        $custom = collect($i['custom'] ?? [])->only(collect($event->custom_fields ?? [])->pluck('key')->all())->all();

        $guest->fill([
            'client_uuid' => $uuid,
            'name' => $i['name'],
            'phone' => $i['phone'] ?? null,
            'email' => $i['email'] ?? null,
            'institution' => $i['institution'] ?? null,
            'address' => $i['address'] ?? null,
            'purpose' => $i['purpose'] ?? null,
            'host_name' => $i['host_name'] ?? null,
            'host_phone' => $i['host_phone'] ?? null,
            'host_email' => $i['host_email'] ?? null,
            'rsvp' => $i['rsvp'] ?? $guest->rsvp,
            'pax' => $i['pax'] ?? $guest->pax ?? 1,
            'message' => $i['message'] ?? $guest->message,
            'custom' => $custom ?: null,
            'selfie_path' => Guest::storeImage($i['selfie'] ?? null, 'selfies') ?? $guest->selfie_path,
            'signature_path' => Guest::storeImage($i['signature'] ?? null, 'signatures') ?? $guest->signature_path,
            'nda_accepted_at' => ! empty($i['nda']) ? $at : $guest->nda_accepted_at,
            'status' => 'checked_in',
            'checked_in_at' => $at,
            'checked_out_at' => null,
        ]);
        if (($i['source'] ?? '') === 'offline') {
            $guest->source = 'offline';
        }
        $guest->save();

        $notifier->hostArrived($guest);

        return $this->okResult($event, $guest);
    }

    private function okResult(Event $event, Guest $guest): array
    {
        return [
            'client_uuid' => $guest->client_uuid, 'status' => 'ok', 'name' => $guest->name, 'code' => $guest->code,
            'thanks_url' => route('guest.thanks', [$event, $guest]), 'badge_url' => route('badge', $guest),
        ];
    }
}
