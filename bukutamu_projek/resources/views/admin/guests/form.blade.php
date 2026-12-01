@extends('layouts.app')
@section('title', $guest->exists ? 'Edit Tamu' : 'Tambah Tamu')
@section('content')
@php $adm = auth()->user()->isAdmin(); @endphp
<h1 class="text-2xl font-bold mb-4">{{ $guest->exists ? 'Edit tamu' : 'Tambah tamu (walk-in)' }}</h1>
<form method="post" action="{{ $guest->exists ? route('admin.guests.update',$guest) : route('admin.guests.store') }}" class="card max-w-3xl grid gap-3 sm:grid-cols-2">
  @csrf @if($guest->exists) @method('PUT') @endif
  <div><label class="lbl">Acara *</label><select name="event_id" class="inp">@foreach($events as $e)<option value="{{ $e->id }}" @selected(old('event_id',$guest->event_id)==$e->id)>{{ $e->name }}</option>@endforeach</select></div>
  <div><label class="lbl">Kategori</label><select name="category" class="inp"><option value="regular" @selected(old('category',$guest->category)=='regular')>Reguler</option><option value="vip" @selected(old('category',$guest->category)=='vip')>VIP</option></select></div>
  <div class="sm:col-span-2"><label class="lbl">Nama *</label><input class="inp" name="name" value="{{ old('name',$guest->name) }}" required></div>
  <div><label class="lbl">Telepon</label><input class="inp" name="phone" value="{{ old('phone',$guest->phone) }}"></div>
  <div><label class="lbl">Email</label><input class="inp" type="email" name="email" value="{{ old('email',$guest->email) }}"></div>
  <div><label class="lbl">Instansi</label><input class="inp" name="institution" value="{{ old('institution',$guest->institution) }}"></div>
  <div><label class="lbl">Alamat</label><input class="inp" name="address" value="{{ old('address',$guest->address) }}"></div>
  <div class="sm:col-span-2"><label class="lbl">Keperluan</label><input class="inp" name="purpose" value="{{ old('purpose',$guest->purpose) }}"></div>
  <div><label class="lbl">Tuan rumah</label><input class="inp" name="host_name" value="{{ old('host_name',$guest->host_name) }}"></div>
  <div><label class="lbl">WhatsApp tuan rumah</label><input class="inp" name="host_phone" value="{{ old('host_phone',$guest->host_phone) }}"></div>
  <div class="sm:col-span-2"><label class="lbl">Email tuan rumah</label><input class="inp" type="email" name="host_email" value="{{ old('host_email',$guest->host_email) }}"></div>
  @if($guest->exists)
    <div><label class="lbl">Status</label><select name="status" class="inp">@foreach(['invited'=>'Diundang','checked_in'=>'Di dalam','checked_out'=>'Sudah keluar'] as $v=>$l)<option value="{{ $v }}" @selected(old('status',$guest->status)==$v)>{{ $l }}</option>@endforeach</select></div>
    <div class="sm:col-span-2"><label class="lbl">Ucapan</label><textarea class="inp" name="message" rows="2">{{ old('message',$guest->message) }}</textarea></div>
    <div class="sm:col-span-2 flex gap-6">
      @if($guest->selfie_url)<div><div class="lbl">Selfie</div><img src="{{ $guest->selfie_url }}" class="h-32 rounded-lg"></div>@endif
      @if($guest->signature_url)<div><div class="lbl">Tanda tangan</div><img src="{{ $guest->signature_url }}" class="h-32 rounded-lg border bg-white"></div>@endif
    </div>
    @if($guest->custom)<div class="sm:col-span-2 text-sm"><div class="lbl">Isian tambahan</div>@foreach($guest->custom as $k=>$v)<div><b>{{ $k }}:</b> {{ $v }}</div>@endforeach</div>@endif
    @if($guest->nda_accepted_at)<p class="sm:col-span-2 text-xs text-slate-500">NDA disetujui {{ $guest->nda_accepted_at->format('d/m/Y H:i') }}</p>@endif
  @else
    <label class="sm:col-span-2 flex items-center gap-2 text-sm"><input type="checkbox" name="checkin" value="1" checked> Langsung check-in & beri tahu tuan rumah</label>
  @endif
  <div class="sm:col-span-2 flex gap-2"><button class="btn">Simpan</button><a class="btn-o" href="{{ route('admin.guests.index') }}">Batal</a></div>
</form>
@endsection
