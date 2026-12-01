@extends('layouts.public')
@section('title', 'Dinding Ucapan — '.$event->name)
@section('body_class', 'bg-slate-900')
@section('content')
<div class="min-h-screen p-6 text-white" style="background:linear-gradient(135deg,#0f172a,var(--brand))">
  <h1 class="text-center text-4xl font-bold mb-1">{{ $event->name }}</h1>
  <p class="text-center text-white/70 mb-6">Ucapan & doa dari para tamu</p>
  <div id="wall" class="columns-1 md:columns-2 xl:columns-3 gap-4"></div>
</div>
@endsection
@push('scripts')
<script>
  const wall = document.getElementById('wall'); const seen = new Set();
  const esc = (s) => s.replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  async function load() {
    try {
      const items = await (await fetch('{{ route('wall.feed', $event) }}')).json();
      items.slice().reverse().forEach((g) => {
        if (seen.has(g.id)) return; seen.add(g.id);
        const d = document.createElement('div');
        d.className = 'break-inside-avoid mb-4 rounded-2xl bg-white/10 backdrop-blur p-5 transition-all duration-700 opacity-0 translate-y-4';
        d.innerHTML = `<p class="text-lg leading-relaxed">“${esc(g.message)}”</p><p class="mt-3 text-sm text-white/70">— <b>${esc(g.name)}</b> · ${esc(g.time)}</p>`;
        wall.prepend(d); requestAnimationFrame(() => d.classList.remove('opacity-0', 'translate-y-4'));
      });
    } catch (e) {}
  }
  load(); setInterval(load, 6000);
</script>
@endpush
