<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', $brand['name'])</title>
  <link rel="manifest" href="/manifest.webmanifest">
  <meta name="theme-color" content="{{ $brand['color'] }}">
  <link rel="apple-touch-icon" href="/icons/icon-192.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root { --brand: {{ $brand['color'] }}; }
    @if($brand['bg']) body { background: url('{{ $brand['bg'] }}') center/cover fixed; } @endif
    .btn { background: var(--brand); color: #fff; border-radius: .75rem; padding: .75rem 1.25rem; font-weight: 600; }
    .btn:disabled { opacity: .6; }
    .btn-o { border: 1px solid #cbd5e1; background: #fff; color: #334155; border-radius: .6rem; padding: .4rem .8rem; font-size: .85rem; }
    .inp { width: 100%; border: 1px solid #cbd5e1; border-radius: .75rem; padding: .7rem .9rem; background: #fff; }
    .inp:focus { outline: 2px solid var(--brand); border-color: transparent; }
    .lbl { display: block; font-size: .85rem; font-weight: 600; margin-bottom: .25rem; color: #334155; }
    #sig { touch-action: none; }
  </style>
  @stack('head')
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 @yield('body_class')">
  @yield('content')
  <script>if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js');</script>
  @stack('scripts')
</body>
</html>
