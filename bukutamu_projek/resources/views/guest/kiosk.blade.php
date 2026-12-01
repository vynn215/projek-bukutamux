@extends('layouts.public')
@section('title', $event->name)
@section('body_class', 'select-none overflow-x-hidden')
@section('content')
<div class="max-w-3xl mx-auto p-4 sm:p-8">
  <div class="bg-white/95 rounded-3xl shadow-xl p-5 sm:p-8">
    <div class="text-center mb-4">
      <div id="kiosk-logo" class="inline-block">
        @if($brand['logo'])<img src="{{ $brand['logo'] }}" class="h-16 mx-auto mb-2" draggable="false">@else<div class="text-4xl">📒</div>@endif
      </div>
      <h1 class="text-3xl font-bold" style="color:var(--brand)">{{ $event->name }}</h1>
      <p class="text-slate-500">Selamat datang — silakan isi buku tamu atau scan QR undangan Anda</p>
    </div>
    <div class="grid grid-cols-2 gap-2 mb-5">
      <button type="button" onclick="document.getElementById('tab-form').classList.remove('hidden');document.getElementById('tab-scan').classList.add('hidden');stopScan()" class="btn">✍️ Isi Buku Tamu</button>
      <button type="button" onclick="document.getElementById('tab-scan').classList.remove('hidden');document.getElementById('tab-form').classList.add('hidden');startScan()" class="btn" style="background:#0f172a">📷 Scan QR Check-in / out</button>
    </div>
    <div id="tab-form">@include('guest._form')</div>
    <div id="tab-scan" class="hidden">
      <div class="flex justify-center gap-6 mb-3 text-lg">
        <label><input type="radio" name="scan_action" value="in" checked> Check-in</label>
        <label><input type="radio" name="scan_action" value="out"> Check-out</label>
      </div>
      <div id="qr-reader" data-url="{{ route('guest.scan', $event) }}" class="mx-auto max-w-sm"></div>
      <div id="scan-result" class="mt-4"></div>
    </div>
  </div>
</div>
@endsection
@push('head')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
@endpush
@push('scripts')
<script src="/js/scan.js"></script>
<script>
  // Kunci navigasi kiosk (best effort — lihat README untuk kunci tingkat perangkat)
  window.__exit = false;
  history.pushState(null, '', location.href);
  addEventListener('popstate', () => history.pushState(null, '', location.href));
  addEventListener('contextmenu', (e) => e.preventDefault());
  addEventListener('beforeunload', (e) => { if (!window.__exit) { e.preventDefault(); e.returnValue = ''; } });
  document.addEventListener('click', () => { if (!document.fullscreenElement) document.documentElement.requestFullscreen?.().catch(() => {}); }, { once: true });
  // Keluar: ketuk logo 5x lalu masukkan PIN
  let taps = 0, timer;
  document.getElementById('kiosk-logo').addEventListener('click', async () => {
    taps++; clearTimeout(timer); timer = setTimeout(() => taps = 0, 3000);
    if (taps < 5) return; taps = 0;
    const pin = prompt('PIN keluar kiosk:'); if (!pin) return;
    const r = await fetch('{{ route('kiosk.exit', $event) }}', { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json' }, body: JSON.stringify({ pin }) });
    if (r.ok) { window.__exit = true; document.exitFullscreen?.(); location.href = '{{ route('admin.dashboard') }}'; } else alert('PIN salah.');
  });
</script>
@endpush
