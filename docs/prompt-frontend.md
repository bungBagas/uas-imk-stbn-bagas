# Prompt Frontend — Portal STBN (Tugas 7 & Tugas 8)

## Prompt Tahap 1 — Proyek HTML Statis (Tugas 7 · OpenCode)
Baca `docs/PRD.md`, `AGENTS.md` (**ikuti Fase 1 saja**), dan seluruh referensi desain di folder `design/`.

Bangun **proyek HTML statis** (bukan Laravel, tanpa Composer, tanpa file `.blade.php`) untuk halaman publik portal **Sekolah Tinggi Bisnis Nusantara (STBN)** dengan modul khusus **Inkubator Bisnis Mahasiswa dan Produk (`startups`)**.

Ketentuan wajib:
1. Gunakan **HTML5 semantik**, **Tailwind CSS**, dan **Alpine.js** saja.
2. Ikuti palet warna **dominan hijau** di `AGENTS.md` (`#064E3B`, `#0D7A5F`/`#059669`, `#ECFDF5`/`#D1FAE5`, teks `#0F291E`/`#334155`, aksen minimal `#D4A037`).
3. Pastikan seluruh 8 bagian dasar portal hadir: Navbar, Hero, Sambutan Pimpinan, Visi & Misi, Program Studi, Fasilitas, Berita & Pengumuman, dan Footer.
4. Bangun modul **Inkubator Bisnis Mahasiswa dan Produk** interaktif dengan Alpine.js:
   - Muat **6 data startup dummy** dalam satu array JS yang rapi: *SasiranganKu* (Fesyen & Kriya · Validasi), *KopiLahan* (Kuliner · Ekspansi), *KasirUMKM* (Teknologi · Pendanaan), *BenihKaltim* (Agri-Bisnis · Ideasi), *PanganLokal* (Kuliner · Validasi), *EcoPack Banjar* (Jasa · Pendanaan).
   - Fitur pencarian langsung (nama startup/produk).
   - Filter kategori dan filter tahap inkubasi yang berjalan bersamaan, plus *empty state* yang ramah jika hasil kosong.
   - Modal detail startup responsif berisi deskripsi lengkap, tim pendiri, prodi, tahun angkatan, dan tautan demo.
5. Responsif rapi pada **360 px** (menu hamburger, grid 1 kolom, tanpa *horizontal overflow*) dan **1366 px** (grid 3 kolom). Tinggi tombol minimal `44px`, radius kartu `12px`, radius tombol `8px`.
6. Beri komentar singkat berbahasa Indonesia pada bagian logika pencarian, filter, dan modal Alpine.js agar mudah dijelaskan saat demo. Jangan menambahkan API key atau kredensial apa pun.

---

## Prompt Tahap 2 — Konversi ke Blade / Laravel 13 (Tugas 8)
*Jalankan prompt ini HANYA setelah proyek HTML Tahap 1 selesai diuji dan di-commit ke Git.*

Baca kembali `docs/PRD.md`, `AGENTS.md` (**sekarang ikuti Fase 2**), serta hasil proyek HTML pada Tahap 1.

Konversikan halaman publik Portal STBN dari HTML Tahap 1 ke dalam **Laravel 13** dengan **Blade** template, **Tailwind CSS**, dan **Alpine.js**:
1. Pecah antarmuka menjadi layout dan komponen Blade yang rapi (contoh: `layouts/app.blade.php`, `components/navbar.blade.php`, `components/startup-card.blade.php`, `components/startup-modal.blade.php`, `components/footer.blade.php`).
2. Pertahankan tampilan visual dominan hijau, seluruh fitur pencarian/filter/modal Alpine.js, dan responsivitas pada **360 px** serta **1366 px** persis seperti hasil Tahap 1.
3. Simpan data `startups` melalui controller/array terstruktur (atau model & seeder jika database sudah siap) tanpa memasukkan file `.env` atau kredensial ke Git.
4. Uji ulang di browser pada lebar `360 px` dan `1366 px`, dan laporkan daftar file yang dibuat atau diubah.