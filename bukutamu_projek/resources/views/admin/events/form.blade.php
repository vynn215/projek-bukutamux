@extends('layouts.app')
@section('title', 'Acara')
@section('content')
<h1 class="text-2xl font-bold mb-4">{{ $event->exists ? 'Edit acara' : 'Acara baru' }}</h1>
<form method="post" action="{{ $event->exists ? route('admin.events.update',$event) : route('admin.events.store') }}" class="card max-w-3xl space-y-4"
      x-data="{ fields: {{ \Illuminate\Support\Js::from(old('fields', $event->custom_fields ?? [])) }} }">
  @csrf @if($event->exists) @method('PUT') @endif
  <div class="grid sm:grid-cols-2 gap-3">
    <div><label class="lbl">Nama *</label><input class="inp" name="name" value="{{ old('name',$event->name) }}" required></div>
    <div><label class="lbl">Slug URL</label><input class="inp" name="slug" value="{{ old('slug',$event->slug) }}" placeholder="otomatis"></div>
    <div><label class="lbl">Jenis</label><select class="inp" name="type"><option value="office" @selected(old('type',$event->type)=='office')>Kantor / instansi</option><option value="event" @selected(old('type',$event->type)=='event')>Acara / pernikahan</option></select></div>
    <div><label class="lbl">Waktu mulai</label><input class="inp" type="datetime-local" name="starts_at" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}"></div>
    <div class="sm:col-span-2"><label class="lbl">Lokasi</label><input class="inp" name="location" value="{{ old('location',$event->location) }}"></div>
  </div>
  <div class="grid sm:grid-cols-2 gap-2 text-sm">
    @foreach(['is_active'=>'Aktif (form bisa diakses)','show_wishes'=>'Ucapan, doa, RSVP & live wall','require_nda'=>'Wajib setuju NDA / tata tertib','require_selfie'=>'Wajib foto selfie','require_signature'=>'Wajib tanda tangan','ask_host'=>'Tanyakan tuan rumah yang dituju (notifikasi)','auto_print_badge'=>'Cetak badge otomatis setelah registrasi'] as $k=>$l)
      <label class="flex items-center gap-2"><input type="checkbox" name="{{ $k }}" value="1" @checked(old($k,$event->$k))> {{ $l }}</label>
    @endforeach
  </div>
  <div><label class="lbl">Teks NDA / tata tertib (kosong = pakai default di Pengaturan)</label><textarea class="inp" rows="5" name="nda_text">{{ old('nda_text',$event->nda_text) }}</textarea></div>

  <div>
    <div class="flex items-center justify-between"><label class="lbl">Kolom formulir tambahan (custom fields)</label><button type="button" class="btn-o" @click="fields.push({label:'',type:'text',required:false,options:''})">+ Kolom</button></div>
    <template x-for="(f,i) in fields" :key="i">
      <div class="mt-2 grid grid-cols-12 gap-2 items-center">
        <input class="inp col-span-4" :name="`fields[${i}][label]`" x-model="f.label" placeholder="Label">
        <select class="inp col-span-2" :name="`fields[${i}][type]`" x-model="f.type"><option value="text">Teks</option><option value="textarea">Paragraf</option><option value="number">Angka</option><option value="select">Pilihan</option></select>
        <input class="inp col-span-3" :name="`fields[${i}][options]`" x-model="f.options" placeholder="Opsi (pisah koma)" :disabled="f.type!=='select'">
        <label class="col-span-2 text-xs flex items-center gap-1"><input type="checkbox" value="1" :name="`fields[${i}][required]`" :checked="f.required"> Wajib</label>
        <button type="button" class="col-span-1 text-red-600" @click="fields.splice(i,1)">✕</button>
      </div>
    </template>
  </div>
  <div class="flex gap-2"><button class="btn">Simpan</button><a class="btn-o" href="{{ route('admin.events.index') }}">Batal</a></div>
</form>
@endsection
