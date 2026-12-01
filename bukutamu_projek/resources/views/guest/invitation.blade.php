@extends('layouts.public')
@section('title', 'Undangan '.$guest->event->name)
@section('content')
<div class="max-w-md mx-auto p-4 sm:p-8">
  <div class="bg-white/95 rounded-2xl shadow p-6 text-center">
    @if($brand['logo'])<img src="{{ $brand['logo'] }}" class="h-14 mx-auto mb-2">@endif
    <p class="text-sm text-slate-500">Anda diundang ke</p>
    <h1 class="text-2xl font-bold" style="color:var(--brand)">{{ $guest->event->name }}</h1>
    <p class="text-slate-600 text-sm mt-1">{{ $guest->event->starts_at?->translatedFormat('l, d F Y · H:i') }}<br>{{ $guest->event->location }}</p>
    <p class="mt-4 font-semibold text-lg">{{ $guest->name }} @if($guest->category==='vip')<span class="ml-1 text-xs bg-amber-200 text-amber-800 rounded px-2 py-0.5 align-middle">VIP</span>@endif</p>

    <div class="my-4 flex justify-center">{!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->generate($guest->code) !!}</div>
    <p class="text-xs text-slate-500">Tunjukkan QR Code ini kepada petugas untuk check-in / check-out cepat.<br>Kode: <b>{{ $guest->code }}</b></p>

    @if(session('ok'))<div class="mt-4 rounded-lg bg-green-100 text-green-800 px-3 py-2 text-sm">{{ session('ok') }}</div>@endif

    @if($guest->event->show_wishes)
    <form method="post" action="{{ route('guest.rsvp', $guest) }}" class="mt-6 text-left space-y-3 border-t pt-4">
      @csrf
      <p class="font-semibold">Konfirmasi kehadiran</p>
      <div class="flex flex-wrap gap-4 text-sm">
        @foreach(['yes'=>'Hadir','maybe'=>'Masih ragu','no'=>'Tidak bisa hadir'] as $v=>$l)
          <label><input type="radio" name="rsvp" value="{{ $v }}" @checked(old('rsvp', $guest->rsvp ?? 'yes')===$v)> {{ $l }}</label>
        @endforeach
      </div>
      <div class="w-32"><label class="lbl">Jumlah tamu</label><input class="inp" type="number" name="pax" min="1" max="20" value="{{ $guest->pax ?: 1 }}"></div>
      <div><label class="lbl">Ucapan & doa</label><textarea class="inp" name="message" rows="3" maxlength="1000">{{ old('message', $guest->message) }}</textarea></div>
      <button class="btn w-full">Kirim</button>
      <p class="text-center text-sm"><a class="underline" href="{{ route('wall', $guest->event) }}">Lihat dinding ucapan</a></p>
    </form>
    @endif
  </div>
</div>
@endsection
