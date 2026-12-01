@extends('layouts.public')
@section('title', 'Masuk')
@section('content')
<div class="min-h-screen flex items-center justify-center p-4">
  <form method="post" action="{{ route('login') }}" class="w-full max-w-sm bg-white rounded-2xl shadow p-6 space-y-4">
    @csrf
    <div class="text-center">
      @if($brand['logo'])<img src="{{ $brand['logo'] }}" class="h-14 mx-auto mb-2">@endif
      <h1 class="text-xl font-bold">{{ $brand['name'] }}</h1><p class="text-sm text-slate-500">Masuk ke dashboard</p>
    </div>
    @error('email')<div class="rounded bg-red-100 text-red-800 text-sm px-3 py-2">{{ $message }}</div>@enderror
    <div><label class="lbl">Email</label><input class="inp" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
    <div><label class="lbl">Password</label><input class="inp" type="password" name="password" required></div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Ingat saya</label>
    <button class="btn w-full">Masuk</button>
  </form>
</div>
@endsection
