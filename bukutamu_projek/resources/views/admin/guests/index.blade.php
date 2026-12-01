@extends('layouts.app')
@section('title', 'Data Tamu')
@section('content')
@php $adm = auth()->user()->isAdmin(); @endphp
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
  <h1 class="text-2xl font-bold">Data Tamu @unless($adm)<span class="text-sm font-normal text-slate-500">(hari ini)</span>@endunless</h1>
  <div class="flex flex-wrap gap-2">
    <a class="btn" href="{{ route('admin.guests.create') }}">+ Tambah tamu</a>
    @if($adm)
      @foreach(['xlsx'=>'Excel','csv'=>'CSV','pdf'=>'PDF'] as $f=>$l)<a class="btn-o" href="{{ route('admin.guests.export', array_merge(['format'=>$f], request()->query())) }}">⬇ {{ $l }}</a>@endforeach
    @endif
  </div>
</div>

<form class="card mb-4 grid gap-2 sm:grid-cols-3 lg:grid-cols-6" method="get">
  <input class="inp lg:col-span-2" name="q" value="{{ request('q') }}" placeholder="Cari nama, telepon, email, instansi…">
  <select class="inp" name="event_id"><option value="">Semua acara</option>@foreach($events as $e)<option value="{{ $e->id }}" @selected(request('event_id')==$e->id)>{{ $e->name }}</option>@endforeach</select>
  <select class="inp" name="status"><option value="">Semua status</option>@foreach(['invited'=>'Diundang','checked_in'=>'Di dalam','checked_out'=>'Sudah keluar'] as $v=>$l)<option value="{{ $v }}" @selected(request('status')==$v)>{{ $l }}</option>@endforeach</select>
  <select class="inp" name="category"><option value="">VIP & reguler</option><option value="vip" @selected(request('category')=='vip')>VIP</option><option value="regular" @selected(request('category')=='regular')>Reguler</option></select>
  <input class="inp" name="purpose" value="{{ request('purpose') }}" placeholder="Keperluan">
  @if($adm)<input class="inp" type="date" name="from" value="{{ request('from') }}"><input class="inp" type="date" name="to" value="{{ request('to') }}">@endif
  <div class="flex gap-2"><button class="btn">Filter</button><a class="btn-o" href="{{ route('admin.guests.index') }}">Reset</a></div>
</form>

<label class="mb-2 flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" id="auto"> Muat ulang otomatis tiap 15 detik (real-time)</label>

<div class="card overflow-x-auto p-0">
<table class="w-full min-w-[900px]"><thead><tr><th>Tamu</th><th>Kontak</th><th>Keperluan / Tuan rumah</th><th>Masuk</th><th>Keluar</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($guests as $g)
<tr>
  <td><div class="flex gap-2">@if($g->selfie_url)<img src="{{ $g->selfie_url }}" class="h-10 w-10 rounded-full object-cover">@endif
    <div><b>{{ $g->name }}</b> @if($g->category==='vip')<span class="text-[10px] bg-amber-200 text-amber-800 rounded px-1">VIP</span>@endif<div class="text-xs text-slate-500">{{ $g->institution }} · {{ $g->event->name }}</div>
    @if($g->message)<div class="text-xs italic text-slate-500 mt-1 {{ $g->message_approved ? '' : 'line-through' }}">“{{ \Illuminate\Support\Str::limit($g->message, 60) }}”</div>@endif</div></div></td>
  <td class="text-xs">{{ $g->phone }}<br>{{ $g->email }}</td>
  <td class="text-xs">{{ $g->purpose }}<br><span class="text-slate-500">{{ $g->host_name }}</span></td>
  <td class="text-xs">{{ $g->checked_in_at?->format('d/m H:i') }}</td>
  <td class="text-xs">{{ $g->checked_out_at?->format('d/m H:i') }}<br><b>{{ $g->duration }}</b></td>
  <td><span class="rounded-full px-2 py-0.5 text-xs {{ ['invited'=>'bg-slate-200','checked_in'=>'bg-green-200 text-green-800','checked_out'=>'bg-blue-200 text-blue-800'][$g->status] }}">{{ $g->status_label }}</span>
    @if($g->rsvp)<div class="text-[11px] text-slate-500 mt-1">RSVP: {{ $g->rsvp }} ({{ $g->pax }})</div>@endif</td>
  <td><div class="flex flex-wrap gap-1">
    @if($g->status!=='checked_in')<form method="post" action="{{ route('admin.guests.checkin',$g) }}">@csrf<button class="btn-o">Check-in</button></form>@endif
    @if($g->status==='checked_in')<form method="post" action="{{ route('admin.guests.checkout',$g) }}">@csrf<button class="btn-o">Check-out</button></form>@endif
    <a class="btn-o" target="_blank" href="{{ route('badge',$g) }}?print=1">Badge</a>
    @if($adm)
      <a class="btn-o" href="{{ route('admin.guests.edit',$g) }}">Edit</a>
      @if($g->message)<form method="post" action="{{ route('admin.guests.message',$g) }}">@csrf<button class="btn-o">{{ $g->message_approved ? 'Sembunyikan' : 'Tampilkan' }} ucapan</button></form>@endif
      <form method="post" action="{{ route('admin.guests.destroy',$g) }}" onsubmit="return confirm('Hapus tamu ini?')">@csrf @method('DELETE')<button class="btn-o text-red-600">Hapus</button></form>
    @endif
  </div></td>
</tr>
@empty<tr><td colspan="7" class="text-slate-500">Tidak ada data.</td></tr>@endforelse
</tbody></table></div>
<div class="mt-4">{{ $guests->links() }}</div>
@endsection
@push('scripts')
<script>
  const a = document.getElementById('auto'); a.checked = localStorage.getItem('gb-auto') === '1';
  a.addEventListener('change', () => localStorage.setItem('gb-auto', a.checked ? '1' : '0'));
  setInterval(() => { if (a.checked && !['INPUT','SELECT','TEXTAREA'].includes(document.activeElement.tagName)) location.reload(); }, 15000);
</script>
@endpush
