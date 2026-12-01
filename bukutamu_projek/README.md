# Buku Tamu Digital (Laravel 11/12)

Overlay kode untuk proyek Laravel baru: multi-acara/lokasi, form tamu + selfie + tanda tangan, QR check-in/out,
ucapan/RSVP/live wall, dashboard admin, ekspor, statistik, badge, blast undangan, notifikasi tuan rumah,
NDA, role, mode kiosk, branding + custom fields, PWA offline.

## Instalasi

```bash
composer create-project laravel/laravel buku-tamu
cd buku-tamu

# 1. Salin isi folder ini ke dalam proyek (timpa bila ditanya):
#    app/  bootstrap/app.php  database/  public/  resources/  routes/web.php

# 2. Paket tambahan
composer require maatwebsite/excel barryvdh/laravel-dompdf simplesoftwareio/simple-qrcode

# 3. Database (.env: DB_*, MAIL_*), lalu
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Login awal (GANTI SEGERA): `admin@example.com` / `password` (Super Admin),
`resepsionis@example.com` / `password` (Resepsionis).

Queue untuk blast undangan: set `QUEUE_CONNECTION=database` lalu jalankan `php artisan queue:work`
(atau `QUEUE_CONNECTION=sync` saat development agar terkirim langsung).

Catatan: PHP & Composer tidak tersedia di lingkungan pembuatan kode ini, jadi kode belum dijalankan.
Setelah instalasi, jalankan `php artisan route:list` dan uji alurnya; bila ada error kecil, kirimkan pesannya.

## URL penting

| Fungsi | URL |
|---|---|
| Form tamu | `/e/{slug}` (contoh `/e/lobi-kantor`) |
| Mode kiosk | `/kiosk/{slug}` (ketuk logo 5x → PIN untuk keluar) |
| Undangan + QR + RSVP | `/i/{kode}` (dikirim via WhatsApp/Email) |
| Live wall ucapan | `/wall/{slug}` (tampilkan di layar acara) |
| Dashboard | `/admin` |

## Peta fitur → kode

- Registrasi cepat, selfie otomatis, e-signature, NDA, custom fields → `resources/views/guest/_form.blade.php`, `public/js/guestbook.js`
- QR check-in/out → `public/js/scan.js`, `PublicController::scan`, `GuestController::scan`
- Ucapan/RSVP/live wall → `PublicController::{invitation,rsvp,wall,wallFeed}`
- CRUD tamu, filter, real-time (auto-refresh 15 dtk) → `GuestController`, `admin/guests/*`
- Ekspor xlsx/CSV/PDF → `GuestController::export`, `app/Exports/GuestsExport.php`
- Statistik (harian, bulanan, jam tersibuk, kategori tujuan) → `DashboardController`
- Badge tamu (90x60 mm) → `admin/badge.blade.php`
- Undangan VIP/reguler, impor Excel, blast WA/Email → `InvitationController`, `Jobs/SendInvitation.php`
- Notifikasi tuan rumah (WA/Email/Slack) → `Services/Notifier.php`
- Waktu masuk/keluar + durasi → model `Guest` (`checkIn`, `checkOut`, `duration`)
- Role Super Admin vs Resepsionis (hanya data hari ini) → `EnsureRole`, `Guest::scopeVisibleTo`, `routes/web.php`
- Tema & branding → `SettingController`, `AppServiceProvider`
- PWA offline + sinkronisasi → `public/sw.js`, `manifest.webmanifest`, antrean IndexedDB di `guestbook.js`, endpoint `/api/sync` (idempoten via `client_uuid`)

## Hal yang perlu diketahui

1. **WhatsApp**: memakai gateway Fonnte (isi token di Pengaturan). Provider lain: ubah `Notifier::whatsapp()`.
   Mengirim WhatsApp lewat gateway tidak resmi dapat melanggar ketentuan WhatsApp; untuk produksi pertimbangkan WhatsApp Cloud API resmi.
2. **Kiosk**: browser tidak bisa mengunci perangkat sepenuhnya. Kode ini mengunci back/klik kanan/fullscreen.
   Untuk kunci sungguhan gunakan Chrome `--kiosk` (di Windows/Linux), Guided Access (iPad), atau Fully Kiosk Browser (Android).
   Cetak badge otomatis tanpa dialog butuh Chrome dengan flag `--kiosk-printing`.
3. **Offline/PWA**: halaman form harus pernah dibuka sekali saat online agar tersimpan di cache. Kamera & PWA butuh HTTPS (kecuali localhost).
   Tailwind/Alpine/Chart.js dimuat dari CDN agar mudah; untuk produksi sebaiknya di-bundle lewat Vite agar tetap berfungsi offline sepenuhnya.
4. **Privasi**: selfie, tanda tangan, dan nomor telepon adalah data pribadi. Tampilkan tujuan pengumpulan data pada form,
   batasi akses storage, dan tentukan masa retensi data (sesuai UU PDP).
5. Foto disimpan di `storage/app/public` (publik via `storage:link`); nama file acak, tapi bila perlu privasi lebih ketat pindahkan ke disk privat.
