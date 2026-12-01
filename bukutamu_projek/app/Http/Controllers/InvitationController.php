<?php

namespace App\Http\Controllers;

use App\Imports\GuestsImport;
use App\Jobs\SendInvitation;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class InvitationController extends Controller
{
    public function index(Request $r)
    {
        $events = Event::orderBy('name')->get();
        $event = $events->firstWhere('id', (int) $r->event_id) ?? $events->first();
        $guests = $event ? Guest::where('event_id', $event->id)->orderByDesc('category')->orderBy('name')->get() : collect();
        return view('admin.invitations.index', compact('events', 'event', 'guests'));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'event_id' => 'required|exists:events,id', 'name' => 'required|max:120',
            'phone' => 'nullable|max:30', 'email' => 'nullable|email', 'institution' => 'nullable|max:150',
            'category' => 'required|in:vip,regular',
        ]);
        Guest::create($data + ['source' => 'invited', 'status' => 'invited']);
        return back()->with('ok', 'Tamu undangan ditambahkan.');
    }

    /** Impor Excel/CSV: kolom nama, telepon, email, instansi, kategori. */
    public function import(Request $r)
    {
        $r->validate(['event_id' => 'required|exists:events,id', 'file' => 'required|file|mimes:xlsx,xls,csv,txt']);
        $rows = Excel::toArray(new GuestsImport, $r->file('file'))[0] ?? [];
        $n = 0;
        foreach ($rows as $row) {
            if (blank($row['nama'] ?? null)) {
                continue;
            }
            Guest::create([
                'event_id' => $r->event_id, 'name' => $row['nama'], 'phone' => $row['telepon'] ?? null,
                'email' => $row['email'] ?? null, 'institution' => $row['instansi'] ?? null,
                'category' => strtolower((string) ($row['kategori'] ?? '')) === 'vip' ? 'vip' : 'regular',
                'source' => 'invited', 'status' => 'invited',
            ]);
            $n++;
        }
        return back()->with('ok', "$n tamu berhasil diimpor.");
    }

    /** Blast undangan + link QR via WhatsApp / Email (diproses lewat queue). */
    public function send(Request $r)
    {
        $r->validate(['ids' => 'required|array', 'channel' => 'required|in:wa,email,both']);
        $ids = Guest::whereIn('id', $r->ids)->pluck('id');
        foreach ($ids as $id) {
            SendInvitation::dispatch($id, $r->channel);
        }
        return back()->with('ok', count($ids).' undangan dimasukkan ke antrean pengiriman.');
    }
}
