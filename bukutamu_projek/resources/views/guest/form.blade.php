@extends('layouts.public')
@section('title', $event->name)
@section('content')
<div class="max-w-2xl mx-auto p-4 sm:p-8">
  <div class="bg-white/95 rounded-2xl shadow p-5 sm:p-8">
    <div class="text-center mb-6">
      @if($brand['logo'])<img src="{{ $brand['logo'] }}" class="h-14 mx-auto mb-2">@endif
      <h1 class="text-2xl font-bold" style="color:var(--brand)">{{ $event->name }}</h1>
      <p class="text-slate-500 text-sm">{{ $event->starts_at?->translatedFormat('l, d F Y H:i') }} {{ $event->location ? '· '.$event->location : '' }}</p>
      @if($invite)<p class="mt-2 text-sm text-green-700">Selamat datang, {{ $invite->name }}. Data Anda sudah terisi.</p>@endif
    </div>
    @include('guest._form')
    @if($event->show_wishes)<p class="text-center mt-4 text-sm"><a class="underline" href="{{ route('wall', $event) }}">Lihat dinding ucapan</a></p>@endif
  </div>
</div>
@endsection
