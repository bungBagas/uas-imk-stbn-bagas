# PRD — Portal Institusi Sekolah Tinggi Bisnis Nusantara (STBN)

- **Nama Mahasiswa:** Muhamad Bagas Satria Putra
- **NIM / Kelas:** C030325019 / TI 3A (Semester III, Teknik Informatika POLIBAN)
- **Mata Kuliah:** WEB (Praktik IMK)
- **Dosen:** Arifin Noor Asyikin, S.T., M.T.
- **Project:** No. 5 — Sekolah Tinggi Bisnis
- **Modul Khusus:** Inkubator Bisnis Mahasiswa dan Produk (`startups`)
- **Tanggal:** 29 Desember 2026

## 1. Latar Belakang & Tujuan
Sekolah Tinggi Bisnis Nusantara (STBN) membutuhkan portal web institusi resmi yang mudah diakses melalui perangkat mobile maupun desktop. Selain menyajikan informasi akademik dan profil kampus, portal ini menonjolkan **Inkubator Bisnis Mahasiswa dan Produk** untuk memamerkan startup binaan mahasiswa kepada masyarakat, calon mahasiswa, dan calon mitra industri.

## 2. Target Pengguna & Hak Akses
| Peran | Akses & Kemampuan |
| :--- | :--- |
| **Publik / Pengunjung** (calon mahasiswa, orang tua, mitra) | Melihat seluruh halaman informasi portal, membaca berita & pengumuman, menjelajahi katalog startup inkubator, mencari & memfilter startup berdasarkan kategori/tahap inkubasi, serta melihat detail produk startup tanpa login. |
| **Admin Kampus** | Login ke dashboard admin untuk melakukan CRUD (Create, Read, Update, Delete) konten berita, pengumuman, program studi, fasilitas, serta mengelola data startup inkubator bisnis mahasiswa (`startups`). |

## 3. Ruang Lingkup Fitur

### A. Fitur Publik Dasar (Wajib)
1. **Navbar & Hero Section:** Navigasi responsif dengan tombol menu mobile, judul utama institusi, ringkasan nilai kampus, dan CTA menuju katalog Inkubator Bisnis serta info pendaftaran.
2. **Sambutan Pimpinan:** Foto/ilustrasi pimpinan, nama Ketua STBN (Dr. Hendra Wijaya, M.M.), dan pesan sambutan singkat.
3. **Visi & Misi:** Ringkasan visi institusi dan poin misi utama secara terstruktur.
4. **Program Studi:** Daftar program studi bisnis (S1 Manajemen Bisnis, S1 Akuntansi Terapan, D3 Bisnis Digital) beserta akreditasi dan prospek karier singkat.
5. **Fasilitas Kampus:** Informasi ruang kuliah, lab bisnis digital, *coworking space* inkubator, galeri produk mahasiswa, dan perpustakaan.
6. **Berita Kampus:** Daftar artikel/berita terbaru dengan thumbnail, tanggal terbit, dan ringkasan isi.
7. **Pengumuman:** Informasi penting terjadwal dengan label tanggal/kategori.
8. **Footer:** Alamat kampus (Jl. Ahmad Yani KM 33, Banjarbaru), kontak resmi, tautan navigasi cepat, dan hak cipta.

### B. Modul Khusus: Inkubator Bisnis Mahasiswa & Produk (`startups`)
- **Halaman/Bagian Publik:**
  - Katalog kartu startup binaan mahasiswa (nama startup, nama produk, logo/foto, kategori, tahap inkubasi, ringkasan produk).
  - Fitur **pencarian teks** (nama startup/produk) dan **filter** berdasarkan `kategori` (Kuliner, Fesyen & Kriya, Teknologi, Agri-Bisnis, Jasa) serta `tahap_inkubasi` (Ideasi, Validasi, Pendanaan, Ekspansi).
  - **Modal / halaman detail startup** menampilkan deskripsi lengkap, tim pendiri, tahun angkatan, keunggulan produk, dan tautan demo/katalog.
- **Fitur Admin (CRUD):**
  - Tambah, ubah, hapus, dan atur status publikasi (`draft` / `published`) data `startups`.

### C. Batasan di Luar Ruang Lingkup (*Out of Scope*)
- Tidak mencakup sistem pembayaran/transaksi e-commerce langsung di dalam portal.
- Tidak mencakup pendaftaran akun mahasiswa publik atau sistem akademik/KRS.

## 4. Arsitektur & Teknologi
- **Frontend:** Blade, Tailwind CSS, Alpine.js (responsif **360 px** dan **1366 px**).
- **Backend / Stack Target:** Laravel 13, MySQL (lokal di port 3307), PostgreSQL (Supabase) untuk deployment online di Vercel.
- **Alat Bantu Wajib:** Google Stitch (desain UI), Antigravity IDE + MCP Stitch (ekspor desain), OpenCode (prototipe HTML & iterasi kode).

## 5. Skema Data Utama (`startups`)
Desain kolom dibuat netral agar kompatibel antara MySQL dan PostgreSQL:

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | BIGINT / Auto Increment (PK) | Identitas unik startup |
| `nama_startup` | VARCHAR(120) | Nama usaha/tim mahasiswa |
| `slug` | VARCHAR(140) UNIQUE | Pengenal URL ramah pembaca |
| `nama_produk` | VARCHAR(150) | Nama produk/layanan unggulan |
| `tim_pendiri` | VARCHAR(255) | Nama ketua dan anggota tim |
| `prodi` | VARCHAR(100) | Program studi asal tim |
| `kategori` | VARCHAR(60) | Kuliner, Fesyen & Kriya, Teknologi, Agri-Bisnis, Jasa |
| `tahap_inkubasi` | VARCHAR(40) | Ideasi, Validasi, Pendanaan, Ekspansi |
| `tahun_angkatan` | SMALLINT | Tahun masuk inkubator (mis. 2025, 2026) |
| `deskripsi` | TEXT | Penjelasan masalah, solusi, dan nilai jual |
| `gambar_url` | VARCHAR(255) NULL | Path atau URL gambar produk |
| `tautan_demo` | VARCHAR(255) NULL | Tautan demo/Instagram/katalog eksternal |
| `status_publikasi` | VARCHAR(20) | `published` atau `draft` |
| `created_at` / `updated_at` | TIMESTAMP | Waktu pembuatan dan pembaruan |

Tabel pendukung portal: `news`, `announcements`, `study_programs`, `facilities`, dan `users` (untuk autentikasi admin).

## 6. Kriteria Selesai (*Acceptance Criteria*)
1. Seluruh 8 fitur dasar portal (hero, sambutan, berita, pengumuman, visi-misi, prodi, fasilitas, footer) tampil utuh dan rapi.
2. Modul khusus **Inkubator Bisnis Mahasiswa & Produk** (`startups`) memuat minimal 6 data dummy realistis, dengan pencarian, filter kategori/tahap inkubasi, dan detail produk berfungsi tanpa error.
3. Tampilan rapi tanpa *horizontal overflow* atau teks terpotong pada lebar **360 px** (mobile) dan **1366 px** (desktop), dibuktikan tangkapan layar.
4. Dokumentasi lengkap tersimpan di `docs/` (PRD, AGENTS, prompt desain, prompt frontend, log revisi Stitch, API key disamarkan, hasil MCP, `opencode --version`) dan desain terekspor di `design/`.
5. Tidak ada file `.env`, API key Stitch, token, atau password yang ikut terunggah ke repositori GitHub.