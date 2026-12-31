# Log Revisi Proyek Portal STBN

Catatan ringkas perubahan besar sesuai `AGENTS.md` dan `docs/PRD.md`.

## 2026-12-31 — Fase 2: Konversi Laravel 13 + Blade + Tailwind CSS v4 + Alpine.js

- Mengonversi prototipe statis `html-awal/index.html` ke proyek `laravel-stbn/` dengan 8 section portal dan modul unggulan Inkubator Bisnis Mahasiswa & Produk.
- Mempertahankan palet hijau (`#064E3B`, `#0D7A5F`/`#059669`, `#ECFDF5`/`#D1FAE5`, aksen minimal `#D4A037`), kartu radius 12px, tombol radius 8px dengan tinggi minimal 44px.
- Pencarian, filter kategori/tahap inkubasi, empty state, modal detail, dan menu hamburger memakai Alpine.js; aset dibangun via Vite.
- Diverifikasi di browser pada viewport 1366px dan 360px tanpa horizontal overflow maupun error konsol.

## 2026-12-31 — Fase 3: Database, Autentikasi Admin, dan CRUD Startup

- Menambahkan migration `startups`, model `App\Models\Startup`, `StartupSeeder` (6 data awal, `updateOrCreate` berdasarkan slug), dan `AdminUserSeeder` (kredensial dari variabel `.env`, tanpa password hardcode).
- Katalog publik `/` kini mengambil data langsung dari database dengan filter `status_publikasi = published`; data draft tidak dikirim ke halaman publik.
- Menambahkan autentikasi admin sederhana (`/admin/login`, `/admin/logout`) memakai session guard bawaan Laravel, `Auth::attempt()`, regenerasi session, dan pesan validasi berbahasa Indonesia.
- Menambahkan CRUD `/admin/startups` (index + pencarian, create, edit, hapus dengan dialog konfirmasi), slug unik otomatis, validasi server-side, dan fallback gambar rapi bila `gambar_url` kosong.
- Menambahkan tautan Admin kecil di footer portal publik serta feature test untuk katalog publik, autentikasi, dan CRUD admin.
- Diverifikasi dengan 19 feature test lulus, uji browser alur publik + admin pada 360px dan 1366px, tanpa horizontal overflow dan tanpa error konsol.
