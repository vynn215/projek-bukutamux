@extends('layouts.app')
@section('title', 'Scan QR')
@section('content')
<h1 class="text-2xl font-bold mb-4">Scan QR Check-in / Check-out</h1>
<div class="card max-w-md">
  <div class="flex gap-6 mb-3"><label><input type="radio" name="scan_action" value="in" checked> Check-in</label><label><input type="radio" name="scan_action" value="out"> Check-out</label></div>
  <div id="qr-reader" data-url="{{ route('admin.scan.post') }}" data-auto="1"></div>
  <div id="scan-result"></div>
</div>
@endsection
@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script src="/js/scan.js"></script>
@endpush
