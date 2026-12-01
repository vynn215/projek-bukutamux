<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard') — {{ $brand['name'] }}</title>
  <link rel="manifest" href="/manifest.webmanifest">
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
  <style>
    :root { --brand: {{ $brand['color'] }}; }
    .btn { background: var(--brand); color: #fff; border-radius: .6rem; padding: .5rem 1rem; font-weight: 600; font-size: .9rem; display: inline-block; }
    .btn-o { border: 1px solid #cbd5e1; background: #fff; color: #334155; border-radius: .6rem; padding: .45rem .9rem; font-size: .85rem; display: inline-block; }
    .inp { width: 100%; border: 1px solid #cbd5e1; border-radius: .6rem; padding: .5rem .75rem; background: #fff; font-size: .9rem; }
    .lbl { display: block; font-size: .8rem; font-weight: 600; margin-bottom: .2rem; color: #475569; }
    .card { background: #fff; border-radius: 1rem; box-shadow: 0 1px 3px rgb(0 0 0 / .08); padding: 1.25rem; }
    th { text-align: left; font-size: .75rem; text-transform: uppercase; color: #64748b; padding: .6rem .75rem; }
    td { padding: .6rem .75rem; border-top: 1px solid #f1f5f9; font-size: .88rem; vertical-align: top; }
  </style>
  @stack('head')
</head>
<body class="bg-slate-100 text-slate-800">
<div class="flex min-h-screen">
  <aside class="w-56 shrink-0 bg-slate-900 text-slate-200 p-4 hidden md:block">
    <div class="flex items-center gap-2 mb-6">
      @if($brand['logo'])<img src="{{ $brand['logo'] }}" class="h-8 w-8 rounded object-cover">@endif
      <span class="font-bold text-white">{{ $brand['name'] }}</span>
    </div>
    @php $adm = auth()->user()->isAdmin(); @endphp
    <nav class="space-y-1 text-sm">
      @foreach([
        ['admin.dashboard','Dashboard',true],['admin.guests.index','Data Tamu',true],['admin.guests.create','Tambah Tamu',true],
        ['admin.scan','Scan QR',true],['admin.invitations.index','Undangan & Blast',$adm],['admin.events.index','Acara',$adm],
        ['admin.users.index','Pengguna',$adm],['admin.settings.edit','Pengaturan & Tema',$adm],
      ] as [$route,$label,$show])
        @if($show)<a href="{{ route($route) }}" class="block rounded-lg px-3 py-2 hover:bg-slate-800 {{ request()->routeIs($route) ? 'bg-slate-800 text-white' : '' }}">{{ $label }}</a>@endif
      @endforeach
    </nav>
    <form method="post" action="{{ route('logout') }}" class="mt-8 text-sm">@csrf
      <div class="mb-2 text-xs text-slate-400">{{ auth()->user()->name }} · {{ $adm ? 'Super Admin' : 'Resepsionis' }}</div>
      <button class="text-slate-300 hover:text-white">Keluar</button>
    </form>
  </aside>
  <main class="flex-1 p-4 md:p-8 min-w-0">
    <div class="md:hidden mb-4 flex flex-wrap gap-2 text-sm">
      <a class="btn-o" href="{{ route('admin.dashboard') }}">Dashboard</a><a class="btn-o" href="{{ route('admin.guests.index') }}">Tamu</a>
      <a class="btn-o" href="{{ route('admin.scan') }}">Scan</a>
      @if(auth()->user()->isAdmin())<a class="btn-o" href="{{ route('admin.events.index') }}">Acara</a><a class="btn-o" href="{{ route('admin.settings.edit') }}">Pengaturan</a>@endif
    </div>
    @if(session('ok'))<div class="mb-4 rounded-lg bg-green-100 text-green-800 px-4 py-2 text-sm">{{ session('ok') }}</div>@endif
    @if($errors->any())<div class="mb-4 rounded-lg bg-red-100 text-red-800 px-4 py-2 text-sm"><ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    @yield('content')
  </main>
</div>
@stack('scripts')
</body>
</html>
