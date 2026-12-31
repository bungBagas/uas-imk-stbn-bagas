# AGENTS.md — Aturan Pengembangan Portal STBN

## Identitas Proyek
- **Aplikasi:** Portal Institusi Sekolah Tinggi Bisnis Nusantara (STBN)
- **Modul Khusus:** Inkubator Bisnis Mahasiswa dan Produk (`startups`)
- **Acuan Utama:** `docs/PRD.md`, `docs/prompt-desain.md`, dan desain hasil ekspor di folder `design/`

## Aturan Fase Pengembangan (WAJIB DIPATUHI)
Pengembangan dilakukan secara bertahap. **Jangan melompat ke Fase 2 sebelum diminta secara eksplisit.**

### Fase 1 — Proyek HTML Statis (Tugas 7 · OpenCode)
- Bangun prototipe **HTML5 semantik murni**, **Tailwind CSS**, dan **Alpine.js** (tanpa framework backend).
- **DILARANG** menginisialisasi Laravel, Composer, `vendor/`, file `.blade.php`, migration, atau database pada fase ini.
- Pisahkan aset dengan rapi agar mudah dirawat (mis. `index.html` atau beberapa file HTML, `assets/` jika perlu).
- Pastikan seluruh data dummy `startups` diletakkan rapi di satu blok array/JSON JS (Alpine.js) supaya mudah dipindahkan ke database pada Fase 2.

### Fase 2 — Integrasi Laravel 13 & Blade (Tugas 8 & Lanjutan)
- Hanya dijalankan **setelah** Fase 1 selesai diuji di browser dan di-`commit` ke Git.
- Konversi HTML dari Fase 1 ke proyek **Laravel 13**, **Blade** (modular: `layout`, `navbar`, `hero`, `startup-card`, `startup-modal`, `footer`), **Tailwind CSS**, dan **Alpine.js**.
- Jaga kompatibilitas SQL antara **MySQL** (lokal port `3307`) dan **PostgreSQL** (Supabase): gunakan Eloquent / Query Builder / Schema Builder Laravel, hindari raw SQL spesifik satu engine.

## Standar UI/UX, Palet Warna & Responsivitas
- Wajib rapi pada **360 px** (mobile) dan **1366 px** (desktop) tanpa *horizontal scrollbar* atau teks terpotong.
- Pendekatan *mobile-first*: grid 1 kolom penuh di `360 px` dan 3 kolom di `1366 px`, navbar berubah menjadi menu hamburger rapi di mobile, serta search bar dan filter kategori dapat digeser horizontal atau menumpuk rapi.
- Ukuran teks isi nyaman dibaca (`14px–16px`), kontras tinggi di atas latar hijau tua maupun tombol Emerald, tinggi tombol minimal `44px`, dan radius sudut seragam (`12px` untuk kartu, `8px` untuk tombol).
- **Palet Warna Dominan Hijau** (konsisten pada navbar, hero, semua section, kartu, input pencarian, dropdown filter, modal detail startup, dan footer — hindari Deep Navy/biru):
  - **Primer Hijau Tua / Deep Forest Green (`#064E3B`):** latar footer, overlay/aksen hero, judul utama, dan identitas/logo STBN.
  - **Hijau Emerald (`#0D7A5F` / `#059669`):** tombol CTA utama ("Jelajahi Startup", "Lihat Inkubator Bisnis", "Lihat Detail"), tab filter kategori aktif, ikon fitur, dan garis aksen aktif.
  - **Latar & Tint Hijau Lembut / Soft Mint & Sage (`#ECFDF5` / `#D1FAE5`):** latar section unggulan **Inkubator Bisnis Mahasiswa & Produk**, blok Visi & Misi, latar badge kategori, hover state, dan pembatas kartu.
  - **Netral & Teks:** putih (`#FFFFFF`) untuk permukaan kartu dan abu-hijau gelap (`#0F291E` / `#334155`) untuk teks isi.
  - **Aksen Minimal:** Warm Gold (`#D4A037`) hanya secukupnya pada badge tahap inkubasi tertentu.
- **Tata Letak Kartu Startup (`startups`):** badge tahap inkubasi sejajar di pojok atas gambar, nama produk terpisah jelas dari nama startup beserta badge kategori dan tim pendiri, serta tinggi tombol "Lihat Detail" rata di bagian bawah setiap kartu.

## Keamanan & Etika Kerja Agen
- **Dilarang keras** menulis API key Stitch, kredensial database, token, atau password secara *hardcode* maupun mengunggah file `.env`.
- Jangan menyatakan fitur selesai sebelum diuji pada viewport `360 px` dan `1366 px` serta bebas error konsol browser.
- Setiap perubahan besar atau revisi desain wajib mengikuti `docs/PRD.md` dan dicatat ringkasannya ke log revisi.