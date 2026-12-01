@php
  $fields = $event->custom_fields ?? [];
  $cfg = ['slug'=>$event->slug,'syncUrl'=>route('api.sync'),'kiosk'=>$kiosk,'autoPrint'=>$event->auto_print_badge];
@endphp
<script type="application/json" id="gb-config">@json($cfg)</script>

<div id="done" class="hidden text-center py-10">
  <div class="text-6xl mb-3">✅</div>
  <h2 class="text-2xl font-bold">Terima kasih<span id="done-name" class="ml-1"></span>!</h2>
  <p class="text-slate-600 mt-2">Kehadiran Anda telah tercatat.</p>
  <p id="done-offline" class="hidden mt-3 rounded-lg bg-amber-100 text-amber-800 px-4 py-2 text-sm">Koneksi internet terputus — data tersimpan di perangkat dan akan disinkronkan otomatis saat kembali online.</p>
</div>

<form id="guest-form" class="space-y-4" novalidate>
  <ul id="errors" class="hidden rounded-xl bg-red-100 text-red-800 px-4 py-3 text-sm list-disc pl-8"></ul>
  <input type="hidden" name="invitation_code" value="{{ $invite->code ?? '' }}">

  <div><label class="lbl">Nama lengkap *</label><input class="inp" name="name" required value="{{ $invite->name ?? '' }}" autocomplete="name"></div>
  <div class="grid sm:grid-cols-2 gap-3">
    <div><label class="lbl">No. telepon / WhatsApp</label><input class="inp" name="phone" inputmode="tel" value="{{ $invite->phone ?? '' }}"></div>
    <div><label class="lbl">Email</label><input class="inp" type="email" name="email" value="{{ $invite->email ?? '' }}"></div>
  </div>
  <p class="text-xs text-slate-500 -mt-2">Isi salah satu: telepon atau email.</p>
  <div><label class="lbl">Asal instansi / perusahaan</label><input class="inp" name="institution" value="{{ $invite->institution ?? '' }}"></div>
  <div><label class="lbl">Alamat</label><input class="inp" name="address"></div>
  <div>
    <label class="lbl">Keperluan berkunjung</label>
    <input class="inp" name="purpose" list="purposes" placeholder="Pilih atau ketik">
    <datalist id="purposes"><option>Rapat</option><option>Wawancara</option><option>Konsultasi</option><option>Pengiriman barang</option><option>Kunjungan kerja</option><option>Lainnya</option></datalist>
  </div>

  @if($event->ask_host)
  <fieldset class="rounded-xl border border-slate-200 p-3 space-y-3">
    <legend class="px-1 text-sm font-semibold">Pihak yang dituju</legend>
    <div><label class="lbl">Nama karyawan / tuan rumah</label><input class="inp" name="host_name"></div>
    <div class="grid sm:grid-cols-2 gap-3">
      <div><label class="lbl">WhatsApp tuan rumah</label><input class="inp" name="host_phone" inputmode="tel"></div>
      <div><label class="lbl">Email tuan rumah</label><input class="inp" type="email" name="host_email"></div>
    </div>
    <p class="text-xs text-slate-500">Tuan rumah akan diberi tahu otomatis begitu Anda tiba.</p>
  </fieldset>
  @endif

  @foreach($fields as $f)
    <div>
      <label class="lbl">{{ $f['label'] }}{{ !empty($f['required']) ? ' *' : '' }}</label>
      @if($f['type']==='textarea')<textarea class="inp" rows="3" name="custom[{{ $f['key'] }}]"></textarea>
      @elseif($f['type']==='select')
        <select class="inp" name="custom[{{ $f['key'] }}]"><option value="">— pilih —</option>@foreach(array_filter(array_map('trim', explode(',', $f['options'] ?? ''))) as $o)<option>{{ $o }}</option>@endforeach</select>
      @else<input class="inp" type="{{ $f['type']==='number' ? 'number' : 'text' }}" name="custom[{{ $f['key'] }}]">@endif
    </div>
  @endforeach

  @if($event->show_wishes)
  <fieldset class="rounded-xl border border-slate-200 p-3 space-y-3">
    <legend class="px-1 text-sm font-semibold">Konfirmasi & ucapan</legend>
    <div class="flex flex-wrap gap-4 text-sm">
      <label><input type="radio" name="rsvp" value="yes" checked> Hadir</label>
      <label><input type="radio" name="rsvp" value="maybe"> Masih ragu</label>
      <label><input type="radio" name="rsvp" value="no"> Tidak bisa hadir</label>
    </div>
    <div class="w-32"><label class="lbl">Jumlah tamu</label><input class="inp" type="number" name="pax" min="1" max="20" value="1"></div>
    <div><label class="lbl">Ucapan & doa</label><textarea class="inp" rows="3" name="message" maxlength="1000" placeholder="Tulis ucapan dan doa untuk mempelai…"></textarea></div>
  </fieldset>
  @endif

  <div>
    <label class="lbl">Foto selfie {{ $event->require_selfie ? '*' : '(otomatis diambil saat kirim)' }}</label>
    <div class="relative rounded-xl overflow-hidden bg-black aspect-[4/3] max-w-sm">
      <video id="cam" class="w-full h-full object-cover -scale-x-100" playsinline muted></video>
      <img id="shot" class="hidden w-full h-full object-cover -scale-x-100" alt="Selfie">
      <p id="cam-error" class="hidden absolute inset-0 flex items-center justify-center text-center text-white text-sm p-4">Kamera tidak dapat diakses. Izinkan akses kamera pada browser.</p>
    </div>
    <div class="mt-2 flex gap-2"><button type="button" id="cam-snap" class="btn-o rounded-lg border px-3 py-1.5 text-sm">Ambil foto</button><button type="button" id="cam-retake" class="rounded-lg border px-3 py-1.5 text-sm">Ulangi</button></div>
  </div>

  <div>
    <label class="lbl">Tanda tangan {{ $event->require_signature ? '*' : '(opsional)' }}</label>
    <canvas id="sig" width="600" height="220" class="w-full max-w-xl rounded-xl border-2 border-dashed border-slate-300 bg-white"></canvas>
    <button type="button" id="sig-clear" class="mt-1 text-sm text-slate-600 underline">Hapus tanda tangan</button>
  </div>

  @if($event->require_nda)
  <div class="rounded-xl border border-amber-300 bg-amber-50 p-3">
    <p class="text-sm font-semibold mb-1">Tata tertib & kerahasiaan (NDA)</p>
    <div class="text-sm whitespace-pre-line max-h-40 overflow-y-auto">{{ $event->nda_content }}</div>
    <label class="mt-2 flex items-start gap-2 text-sm font-medium"><input type="checkbox" name="nda" value="1" class="mt-1"> Saya telah membaca dan menyetujui ketentuan di atas.</label>
  </div>
  @endif

  <button id="submit-btn" class="btn w-full text-lg">Kirim & Check-in</button>
  <p id="queue-badge" class="hidden text-center text-xs text-amber-700"></p>
</form>
<script src="/js/guestbook.js"></script>
