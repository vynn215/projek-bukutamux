@extends('layouts.app')
@section('title', 'Undangan')
@section('content')
<h1 class="text-2xl font-bold mb-4">Manajemen Undangan & Blast</h1>
@if(!$event)<p>Buat acara terlebih dahulu.</p>@else
<form method="get" class="mb-4"><select name="event_id" class="inp max-w-xs" onchange="this.form.submit()">@foreach($events as $e)<option value="{{ $e->id }}" @selected($e->id==$event->id)>{{ $e->name }}</option>@endforeach</select></form>

<div class="grid lg:grid-cols-2 gap-4 mb-6">
  <form method="post" action="{{ route('admin.invitations.store') }}" class="card grid grid-cols-2 gap-2">@csrf
    <input type="hidden" name="event_id" value="{{ $event->id }}">
    <h2 class="col-span-2 font-semibold">Tambah tamu undangan</h2>
    <input class="inp" name="name" placeholder="Nama *" required><select class="inp" name="category"><option value="regular">Reguler</option><option value="vip">VIP</option></select>
    <input class="inp" name="phone" placeholder="WhatsApp (08…)"><input class="inp" type="email" name="email" placeholder="Email">
    <input class="inp col-span-2" name="institution" placeholder="Instansi"><button class="btn col-span-2">Tambah</button>
  </form>
  <form method="post" action="{{ route('admin.invitations.import') }}" enctype="multipart/form-data" class="card space-y-2">@csrf
    <input type="hidden" name="event_id" value="{{ $event->id }}">
    <h2 class="font-semibold">Impor Excel / CSV</h2>
    <p class="text-xs text-slate-500">Baris pertama (header): <code>nama, telepon, email, instansi, kategori</code></p>
    <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="text-sm"><button class="btn">Impor</button>
  </form>
</div>

<form method="post" action="{{ route('admin.invitations.send') }}" class="card" x-data="{ all:false }">@csrf
  <div class="flex flex-wrap items-center gap-3 mb-3">
    <h2 class="font-semibold mr-auto">Daftar undangan ({{ $guests->count() }})</h2>
    <select name="channel" class="inp w-auto"><option value="wa">WhatsApp</option><option value="email">Email</option><option value="both">WhatsApp + Email</option></select>
    <button class="btn" onclick="return confirm('Kirim undangan ke tamu terpilih?')">Kirim undangan terpilih</button>
  </div>
  <div class="overflow-x-auto"><table class="w-full min-w-[700px]"><thead><tr><th><input type="checkbox" @change="document.querySelectorAll('.ck').forEach(c=>c.checked=$event.target.checked)"></th><th>Nama</th><th>Kontak</th><th>Kategori</th><th>RSVP</th><th>Terkirim</th><th>Link</th></tr></thead><tbody>
  @foreach($guests as $g)<tr>
    <td><input type="checkbox" class="ck" name="ids[]" value="{{ $g->id }}"></td>
    <td>{{ $g->name }}<div class="text-xs text-slate-500">{{ $g->institution }}</div></td>
    <td class="text-xs">{{ $g->phone }}<br>{{ $g->email }}</td>
    <td>{{ $g->category==='vip' ? '⭐ VIP' : 'Reguler' }}</td>
    <td class="text-xs">{{ $g->rsvp ? $g->rsvp.' ('.$g->pax.')' : '—' }}</td>
    <td class="text-xs">{{ $g->invited_at?->format('d/m H:i') ?? '—' }}</td>
    <td class="text-xs"><a class="underline" target="_blank" href="{{ route('guest.invitation',$g->code) }}">Buka</a>
      @if($g->phone)· <a class="underline" target="_blank" href="https://wa.me/{{ app(\App\Services\Notifier::class)->phone($g->phone) }}?text={{ urlencode(\App\Jobs\SendInvitation::render($g->setRelation('event',$event))) }}">wa.me</a>@endif</td>
  </tr>@endforeach</tbody></table></div>
</form>
@endif
@endsection
