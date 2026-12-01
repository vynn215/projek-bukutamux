@extends('layouts.app')
@section('title', 'Acara')
@section('content')
<div class="flex justify-between mb-4"><h1 class="text-2xl font-bold">Acara / Lokasi</h1><a class="btn" href="{{ route('admin.events.create') }}">+ Acara baru</a></div>
<div class="grid gap-4 lg:grid-cols-2">
@foreach($events as $e)
<div class="card">
  <div class="flex justify-between"><div><h2 class="font-bold text-lg">{{ $e->name }}</h2><p class="text-xs text-slate-500">{{ $e->type==='office' ? 'Kantor / instansi' : 'Acara / pernikahan' }} · {{ $e->guests_count }} tamu {{ $e->is_active ? '' : '· NONAKTIF' }}</p></div>
  <div class="flex gap-1 h-fit"><a class="btn-o" href="{{ route('admin.events.edit',$e) }}">Edit</a>
  <form method="post" action="{{ route('admin.events.destroy',$e) }}" onsubmit="return confirm('Hapus acara beserta semua tamunya?')">@csrf @method('DELETE')<button class="btn-o text-red-600">Hapus</button></form></div></div>
  <div class="mt-3 text-sm space-y-1">
    <div>Form tamu: <a class="underline" href="{{ route('guest.form',$e) }}" target="_blank">{{ route('guest.form',$e) }}</a></div>
    <div>Mode kiosk: <a class="underline" href="{{ route('kiosk',$e) }}" target="_blank">{{ route('kiosk',$e) }}</a></div>
    @if($e->show_wishes)<div>Live wall: <a class="underline" href="{{ route('wall',$e) }}" target="_blank">{{ route('wall',$e) }}</a></div>@endif
  </div>
</div>
@endforeach
</div>
@endsection
