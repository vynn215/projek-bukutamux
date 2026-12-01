@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
<h1 class="text-2xl font-bold mb-4">Manajemen Hak Akses</h1>
<div class="grid lg:grid-cols-2 gap-4">
  <form method="post" action="{{ route('admin.users.store') }}" class="card grid gap-2">@csrf
    <h2 class="font-semibold">Tambah pengguna</h2>
    <input class="inp" name="name" placeholder="Nama" required><input class="inp" type="email" name="email" placeholder="Email" required>
    <input class="inp" type="password" name="password" placeholder="Password (min 8)" required>
    <select class="inp" name="role"><option value="receptionist">Resepsionis (input & lihat data hari ini)</option><option value="super_admin">Super Admin (akses penuh)</option></select>
    <button class="btn">Tambah</button>
  </form>
  <div class="card overflow-x-auto"><table class="w-full"><thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th></th></tr></thead><tbody>
    @foreach($users as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->isAdmin() ? 'Super Admin' : 'Resepsionis' }}</td>
      <td>@if($u->id!==auth()->id())<form method="post" action="{{ route('admin.users.destroy',$u) }}" onsubmit="return confirm('Hapus pengguna?')">@csrf @method('DELETE')<button class="text-red-600 text-sm">Hapus</button></form>@endif</td></tr>@endforeach
  </tbody></table></div>
</div>
@endsection
