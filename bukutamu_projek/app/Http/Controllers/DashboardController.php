<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index(Request $r)
    {
        $base = Guest::visibleTo($r->user())->when($r->event_id, fn ($q, $v) => $q->where('event_id', $v));

        $stats = [
            'total' => (clone $base)->count(),
            'today' => (clone $base)->whereDate('checked_in_at', today())->count(),
            'inside' => (clone $base)->where('status', 'checked_in')->count(),
            'invited' => (clone $base)->where('status', 'invited')->count(),
            'rsvp_yes' => (int) (clone $base)->where('rsvp', 'yes')->sum('pax'),
        ];

        $ins = (clone $base)->whereNotNull('checked_in_at')->get(['checked_in_at', 'purpose', 'category']);

        $daily = [];
        foreach (range(13, 0) as $i) {
            $daily[now()->subDays($i)->format('Y-m-d')] = 0;
        }
        $monthly = [];
        foreach (range(11, 0) as $i) {
            $monthly[now()->startOfMonth()->subMonths($i)->format('Y-m')] = 0;
        }
        $hours = array_fill(0, 24, 0);

        foreach ($ins as $g) {
            $d = $g->checked_in_at->format('Y-m-d');
            $m = $g->checked_in_at->format('Y-m');
            if (isset($daily[$d])) {
                $daily[$d]++;
            }
            if (isset($monthly[$m])) {
                $monthly[$m]++;
            }
            $hours[(int) $g->checked_in_at->format('G')]++;
        }

        $purposes = $ins->map(fn ($g) => Str::title(trim($g->purpose ?: 'Lainnya')))->countBy()->sortDesc()->take(8);

        $recent = (clone $base)->with('event')->latest()->limit(8)->get();

        return view('admin.dashboard', [
            'stats' => $stats, 'recent' => $recent, 'events' => Event::orderBy('name')->get(),
            'daily' => $daily, 'monthly' => $monthly, 'hours' => $hours, 'purposes' => $purposes,
            'categories' => $ins->countBy('category'),
        ]);
    }
}
