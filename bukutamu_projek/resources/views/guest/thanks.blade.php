@extends('layouts.public')
@section('title', 'Terima kasih')
@section('content')
<div class="min-h-screen flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white rounded-2xl shadow p-6 text-center">
    <div class="text-5xl mb-2">✅</div>
    <h1 class="text-2xl font-bold">Terima kasih, {{ $guest->name }}!</h1>
    <p class="text-slate-600 mt-1">Check-in tercatat pukul {{ $guest->checked_in_at?->format('H:i') }}.</p>
    @if($guest->host_name)<p class="text-sm text-slate-500 mt-2">{{ $guest->host_name }} telah diberi tahu.</p>@endif
    <div class="my-4 flex justify-center">{!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(150)->generate($guest->code) !!}</div>
    <p class="text-xs text-slate-500">Simpan QR ini untuk check-out. Kode: <b>{{ $guest->code }}</b></p>
    <div class="mt-4 flex flex-col gap-2">
      <a class="btn text-center" href="{{ route('badge', $guest) }}?print=1" target="_blank">🖨️ Cetak badge tamu</a>
      @if($event->show_wishes)<a class="underline text-sm" href="{{ route('wall', $event) }}">Lihat dinding ucapan</a>@endif
    </div>
  </div>
</div>
@if($event->auto_print_badge)<iframe class="hidden" src="{{ route('badge', $guest) }}?print=1"></iframe>@endif
@endsection
