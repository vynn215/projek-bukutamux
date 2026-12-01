/* Form buku tamu: kamera selfie, tanda tangan, kirim + antrean offline (IndexedDB) */
(function () {
  const form = document.getElementById('guest-form');
  if (!form) return;
  const cfg = JSON.parse(document.getElementById('gb-config').textContent);
  const $ = (id) => document.getElementById(id);
  const uuid = () => (crypto.randomUUID ? crypto.randomUUID() : Date.now().toString(36) + Math.random().toString(36).slice(2, 12));

  // ---------- Tanda tangan digital
  const sig = $('sig');
  let drawn = false;
  if (sig) {
    const ctx = sig.getContext('2d');
    ctx.lineWidth = 2.6; ctx.lineCap = 'round'; ctx.strokeStyle = '#111827';
    let down = false;
    const pos = (e) => {
      const r = sig.getBoundingClientRect();
      return [(e.clientX - r.left) * sig.width / r.width, (e.clientY - r.top) * sig.height / r.height];
    };
    sig.addEventListener('pointerdown', (e) => { down = true; sig.setPointerCapture(e.pointerId); const [x, y] = pos(e); ctx.beginPath(); ctx.moveTo(x, y); });
    sig.addEventListener('pointermove', (e) => { if (!down) return; const [x, y] = pos(e); ctx.lineTo(x, y); ctx.stroke(); drawn = true; });
    ['pointerup', 'pointercancel'].forEach((ev) => sig.addEventListener(ev, () => { down = false; }));
    $('sig-clear')?.addEventListener('click', () => { ctx.clearRect(0, 0, sig.width, sig.height); drawn = false; });
  }

  // ---------- Kamera selfie (otomatis memotret saat kirim bila belum dipotret manual)
  const video = $('cam'), shot = $('shot');
  let stream = null, photo = null;
  async function startCam() {
    if (!video) return;
    try {
      stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: 640, height: 480 }, audio: false });
      video.srcObject = stream; await video.play();
      $('cam-error')?.classList.add('hidden');
    } catch (e) {
      $('cam-error')?.classList.remove('hidden');
    }
  }
  function snap() {
    if (!stream || !video.videoWidth) return null;
    const c = document.createElement('canvas');
    c.width = 480; c.height = Math.round(480 * video.videoHeight / video.videoWidth);
    c.getContext('2d').drawImage(video, 0, 0, c.width, c.height);
    return c.toDataURL('image/jpeg', 0.7);
  }
  $('cam-snap')?.addEventListener('click', () => {
    photo = snap();
    if (photo) { shot.src = photo; shot.classList.remove('hidden'); video.classList.add('hidden'); }
  });
  $('cam-retake')?.addEventListener('click', () => { photo = null; shot.classList.add('hidden'); video.classList.remove('hidden'); });
  startCam();

  // ---------- Antrean offline (IndexedDB)
  const dbp = () => new Promise((res, rej) => {
    const r = indexedDB.open('gb-queue', 1);
    r.onupgradeneeded = () => r.result.createObjectStore('q', { keyPath: 'client_uuid' });
    r.onsuccess = () => res(r.result); r.onerror = () => rej(r.error);
  });
  const store = async (mode, fn) => {
    const d = await dbp();
    return new Promise((res, rej) => {
      const t = d.transaction('q', mode); const req = fn(t.objectStore('q'));
      t.oncomplete = () => res(req && req.result); t.onerror = () => rej(t.error);
    });
  };
  const qAll = () => store('readonly', (s) => s.getAll());
  const qPut = (item) => store('readwrite', (s) => s.put(item));
  const qDel = (id) => store('readwrite', (s) => s.delete(id));

  async function paintQueue() {
    const n = (await qAll().catch(() => [])).length;
    const el = $('queue-badge');
    if (el) { el.textContent = n ? `${n} data menunggu sinkron` : ''; el.classList.toggle('hidden', !n); }
  }
  async function flush() {
    if (!navigator.onLine) return;
    const items = await qAll().catch(() => []);
    if (!items.length) return;
    try {
      const r = await fetch(cfg.syncUrl, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json' }, body: JSON.stringify({ items }) });
      if (r.ok) { const j = await r.json(); for (const id of j.synced) await qDel(id); }
    } catch (e) { /* coba lagi nanti */ }
    paintQueue();
  }
  addEventListener('online', flush);
  setInterval(flush, 30000);
  flush(); paintQueue();

  // ---------- Kirim
  function showErrors(list) {
    const box = $('errors'); box.innerHTML = '';
    list.forEach((m) => { const li = document.createElement('li'); li.textContent = m; box.appendChild(li); });
    box.classList.remove('hidden'); box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
  function showDone(res, offline) {
    form.classList.add('hidden');
    $('done').classList.remove('hidden');
    $('done-name').textContent = res && res.name ? res.name : '';
    $('done-offline').classList.toggle('hidden', !offline);
    if (stream) stream.getTracks().forEach((t) => t.stop());
    if (res && cfg.autoPrint && res.badge_url) {
      const f = document.createElement('iframe'); f.className = 'hidden'; f.src = res.badge_url + '?print=1'; document.body.appendChild(f);
    }
    if (cfg.kiosk) setTimeout(() => location.reload(), 8000);
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    $('errors').classList.add('hidden');
    const btn = $('submit-btn'); btn.disabled = true;

    if (!photo && stream) photo = snap(); // selfie otomatis

    const item = { custom: {} };
    new FormData(form).forEach((v, k) => {
      const m = k.match(/^custom\[(.+)\]$/);
      if (m) item.custom[m[1]] = v; else item[k] = v;
    });
    item.event = cfg.slug;
    item.client_uuid = uuid();
    item.captured_at = new Date().toISOString();
    item.source = navigator.onLine ? 'online' : 'offline';
    item.selfie = photo;
    item.signature = drawn ? sig.toDataURL('image/png') : null;

    if (navigator.onLine) {
      try {
        const r = await fetch(cfg.syncUrl, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json' }, body: JSON.stringify({ items: [item] }) });
        if (r.ok) {
          const res = (await r.json()).results[0];
          if (res.status === 'error') { showErrors(res.errors); btn.disabled = false; return; }
          if (!cfg.kiosk && res.thanks_url) { location.href = res.thanks_url; return; }
          showDone(res, false); return;
        }
      } catch (err) { /* jatuh ke antrean offline */ }
    }
    item.source = 'offline';
    await qPut(item); paintQueue();
    showDone(null, true);
  });
})();
