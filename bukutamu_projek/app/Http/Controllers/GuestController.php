<?php

namespace App\Http\Controllers;

use App\Exports\GuestsExport;
use App\Models\Event;
use App\Models\Guest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class GuestController extends Controller
{
    private function query(Request $r)
    {
        return Guest::with('event')->visibleTo($r->user())->filter($r);
    }

    public function index(Request $r)
    {
        return view('admin.guests.index', [
            'guests' => $this->query($r)->latest()->paginate(20)->withQueryString(),
            'events' => Event::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.guests.form', ['guest' => new Guest(['category' => 'regular']), 'events' => Event::where('is_active', true)->get()]);
    }

    private function rules(): array
    {
        return [
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:120',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:120',
            'institution' => 'nullable|string|max:150',
            'address' => 'nullable|string|max:255',
            'purpose' => 'nullable|string|max:255',
            'category' => 'required|in:vip,regular',
            'host_name' => 'nullable|string|max:120',
            'host_phone' => 'nullable|string|max:30',
            'host_email' => 'nullable|email|max:120',
            'message' => 'nullable|string|max:1000',
        ];
    }

    /** Resepsionis menginput tamu walk-in secara manual. */
    public function store(Request $r)
    {
        $guest = Guest::create($r->validate($this->rules()) + ['source' => 'walkin', 'status' => 'invited']);
        if ($r->boolean('checkin')) {
            $guest->checkIn();
        }
        return redirect()->route('admin.guests.index')->with('ok', 'Tamu ditambahkan.');
    }

    public function edit(Guest $guest)
    {
        return view('admin.guests.form', ['guest' => $guest, 'events' => Event::all()]);
    }

    public function update(Request $r, Guest $guest)
    {
        $guest->update($r->validate($this->rules() + ['status' => 'required|in:invited,checked_in,checked_out']));
        return redirect()->route('admin.guests.index')->with('ok', 'Data tamu diperbarui.');
    }

    public function destroy(Guest $guest)
    {
        $guest->delete();
        return back()->with('ok', 'Tamu dihapus.');
    }

    public function checkin(Request $r, Guest $guest)
    {
        $this->authorizeToday($r, $guest);
        return back()->with('ok', $guest->applyScan('in')['message']);
    }

    public function checkout(Request $r, Guest $guest)
    {
        $this->authorizeToday($r, $guest);
        return back()->with('ok', $guest->applyScan('out')['message']);
    }

    private function authorizeToday(Request $r, Guest $guest): void
    {
        abort_unless(Guest::visibleTo($r->user())->whereKey($guest->id)->exists(), 403);
    }

    public function toggleMessage(Guest $guest)
    {
        $guest->update(['message_approved' => ! $guest->message_approved]);
        return back();
    }

    public function scanPage()
    {
        return view('admin.scan');
    }

    public function scan(Request $r)
    {
        $guest = Guest::visibleTo($r->user())->where('code', strtoupper(trim((string) $r->input('code'))))->first();
        if (! $guest) {
            return response()->json(['ok' => false, 'message' => 'QR Code tidak dikenali atau bukan data hari ini.'], 404);
        }
        return response()->json($guest->applyScan($r->input('action') === 'out' ? 'out' : 'in'));
    }

    public function export(Request $r, string $format)
    {
        $guests = $this->query($r)->latest()->get();
        $name = 'rekap-tamu-'.now()->format('Ymd-His');

        if ($format === 'pdf') {
            return Pdf::loadView('admin.guests.pdf', ['guests' => $guests])
                ->setPaper('a4', 'landscape')->download("$name.pdf");
        }
        $export = new GuestsExport($guests);
        return $format === 'csv'
            ? Excel::download($export, "$name.csv", \Maatwebsite\Excel\Excel::CSV)
            : Excel::download($export, "$name.xlsx");
    }
}
