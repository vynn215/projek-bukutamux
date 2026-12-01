@extends('layouts.app')
@section('title', 'Pengaturan')
@section('content')
<h1 class="text-2xl font-bold mb-4">Pengaturan, Tema & Integrasi</h1>
<form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="max-w-3xl space-y-4">@csrf
  <div class="card grid sm:grid-cols-2 gap-3">
    <h2 class="sm:col-span-2 font-semibold">Branding</h2>
    <div><label class="lbl">Nama brand</label><input class="inp" name="brand_name" value="{{ $s['brand_name'] ?? '' }}" placeholder="Buku Tamu"></div>
    <div><label class="lbl">Warna utama</label><input class="inp h-10" type="color" name="primary_color" value="{{ $s['primary_color'] ?? '#4f46e5' }}"></div>
    <div><label class="lbl">Logo</label><input type="file" name="logo" accept="image/*" class="text-sm"></div>
    <div><label class="lbl">Gambar latar (form tamu & kiosk)</label><input type="file" name="background" accept="image/*" class="text-sm"></div>
  </div>
  <div class="card grid sm:grid-cols-2 gap-3">
    <h2 class="sm:col-span-2 font-semibold">Notifikasi & Kiosk</h2>
    <div><label class="lbl">Token WhatsApp (Fonnte)</label><input class="inp" name="fonnte_token" value="{{ $s['fonnte_token'] ?? '' }}"></div>
    <div><label class="lbl">Slack Incoming Webhook URL</label><input class="inp" name="slack_webhook" value="{{ $s['slack_webhook'] ?? '' }}"></div>
    <div><label class="lbl">PIN keluar mode kiosk (4–8 angka)</label><input class="inp" name="kiosk_pin" value="{{ $s['kiosk_pin'] ?? '1234' }}"></div>
  </div>
  <div class="card space-y-3">
    <div><label class="lbl">Teks NDA / tata tertib default</label><textarea class="inp" rows="4" name="default_nda">{{ $s['default_nda'] ?? '' }}</textarea></div>
    <div><label class="lbl">Template pesan undangan — variabel: {nama} {acara} {tanggal} {link}</label><textarea class="inp" rows="6" name="invitation_template">{{ $s['invitation_template'] ?? $defaultTemplate }}</textarea></div>
  </div>
  <button class="btn">Simpan pengaturan</button>
</form>
@endsection
