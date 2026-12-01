@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
  <h1 class="text-2xl font-bold">Dashboard @if(!auth()->user()->isAdmin())<span class="text-sm font-normal text-slate-500">(data hari ini)</span>@endif</h1>
  <form method="get"><select name="event_id" class="inp" onchange="this.form.submit()"><option value="">Semua acara</option>
    @foreach($events as $e)<option value="{{ $e->id }}" @selected(request('event_id')==$e->id)>{{ $e->name }}</option>@endforeach</select></form>
</div>

<div class="grid grid-cols-2 lg:grid-cols-5 gap-3 mb-6">
  @foreach([['Total tamu',$stats['total']],['Check-in hari ini',$stats['today']],['Sedang di dalam',$stats['inside']],['Belum hadir',$stats['invited']],['RSVP hadir (orang)',$stats['rsvp_yes']]] as [$l,$v])
    <div class="card"><div class="text-xs text-slate-500">{{ $l }}</div><div class="text-3xl font-bold" style="color:var(--brand)">{{ $v }}</div></div>
  @endforeach
</div>

<div class="grid lg:grid-cols-2 gap-4 mb-6">
  <div class="card"><h2 class="font-semibold mb-2">Tamu harian (14 hari)</h2><canvas id="cDaily" height="140"></canvas></div>
  <div class="card"><h2 class="font-semibold mb-2">Tamu bulanan (12 bulan)</h2><canvas id="cMonthly" height="140"></canvas></div>
  <div class="card"><h2 class="font-semibold mb-2">Jam tersibuk</h2><canvas id="cHours" height="140"></canvas></div>
  <div class="card"><h2 class="font-semibold mb-2">Kategori tujuan kunjungan</h2><canvas id="cPurpose" height="140"></canvas></div>
</div>

<div class="card overflow-x-auto">
  <h2 class="font-semibold mb-2">Tamu terbaru</h2>
  <table class="w-full"><thead><tr><th>Nama</th><th>Instansi</th><th>Acara</th><th>Status</th><th>Masuk</th></tr></thead><tbody>
  @forelse($recent as $g)<tr><td>{{ $g->name }}</td><td>{{ $g->institution }}</td><td>{{ $g->event->name }}</td><td>{{ $g->status_label }}</td><td>{{ $g->checked_in_at?->format('d/m H:i') }}</td></tr>
  @empty<tr><td colspan="5" class="text-slate-500">Belum ada data.</td></tr>@endforelse</tbody></table>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
  const brand = getComputedStyle(document.documentElement).getPropertyValue('--brand').trim();
  const mk = (id, type, labels, data, extra = {}) => new Chart(document.getElementById(id), {
    type, data: { labels, datasets: [{ data, backgroundColor: type === 'doughnut' ? ['#4f46e5','#06b6d4','#22c55e','#f59e0b','#ef4444','#a855f7','#64748b','#ec4899'] : brand, borderColor: brand, tension: .3 }] },
    options: { plugins: { legend: { display: type === 'doughnut' } }, scales: type === 'doughnut' ? {} : { y: { beginAtZero: true, ticks: { precision: 0 } } }, ...extra }
  });
  mk('cDaily', 'line', @json(array_map(fn($d)=>substr($d,5), array_keys($daily))), @json(array_values($daily)));
  mk('cMonthly', 'bar', @json(array_keys($monthly)), @json(array_values($monthly)));
  mk('cHours', 'bar', @json(array_map(fn($h)=>sprintf('%02d:00',$h), array_keys($hours))), @json(array_values($hours)));
  mk('cPurpose', 'doughnut', @json($purposes->keys()), @json($purposes->values()));
</script>
@endpush
