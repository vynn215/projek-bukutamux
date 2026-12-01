/* Scan QR Code check-in / check-out (admin & kiosk) memakai html5-qrcode */
(function () {
  const el = document.getElementById('qr-reader');
  if (!el) return;
  const out = document.getElementById('scan-result');
  const csrf = document.querySelector('meta[name=csrf-token]').content;
  let busy = false;
  const scanner = new Html5Qrcode('qr-reader');
  const action = () => document.querySelector('input[name=scan_action]:checked').value;
  const parse = (t) => { const m = t.trim().match(/([A-Za-z0-9]{10})\/?$/); return (m ? m[1] : t).toUpperCase(); };

  function show(msg, ok) {
    out.textContent = msg;
    out.className = 'mt-4 rounded-xl p-4 text-lg font-medium ' + (ok ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800');
  }
  async function onScan(text) {
    if (busy) return; busy = true;
    try {
      const r = await fetch(el.dataset.url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf }, body: JSON.stringify({ code: parse(text), action: action() }) });
      const j = await r.json(); show(j.message || 'Gagal memproses.', j.ok);
    } catch (e) { show('Tidak ada koneksi internet. Coba lagi.', false); }
    setTimeout(() => { busy = false; }, 2500);
  }
  window.startScan = () => scanner.start({ facingMode: 'environment' }, { fps: 10, qrbox: 240 }, onScan).catch(() => show('Kamera tidak dapat diakses.', false));
  window.stopScan = () => { if (scanner.isScanning) scanner.stop(); };
  if (el.dataset.auto === '1') window.startScan();
})();
