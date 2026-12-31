# Prompt Desain Google Stitch — Portal STBN

## Prompt Awal (Generate Desain Pertama)
Desain antarmuka web modern, profesional, dan tepercaya untuk portal perguruan tinggi **"Sekolah Tinggi Bisnis Nusantara (STBN)"** dengan fokus utama pada modul khusus **"Inkubator Bisnis Mahasiswa & Produk"**.

Gaya visual:
- Bersih, korporat-edukatif namun segar untuk generasi wirausaha muda.
- Palet warna: Deep Navy (#0F2744) untuk header/footer dan judul utama, Emerald Green (#0D7A5F) untuk tombol aksi & aksen inkubator, Warm Gold (#D4A037) untuk badge tahap inkubasi, latar putih/off-white (#F8FAFC).
- Tipografi: Plus Jakarta Sans atau Inter dengan hierarki judul dan isi yang tegas.
- Responsif untuk desktop (1366px) dan mobile (360px).

Susunan halaman beranda & bagian wajib (dari atas ke bawah):
1. **Navbar Sticky:** Logo "STBN" di kiri, menu ringkas (Beranda, Profil, Program Studi, Inkubator Bisnis, Berita, Fasilitas), serta tombol CTA "Jelajahi Startup".
2. **Hero Section:** Headline tegas "Mencetak Pemimpin Bisnis & Founder Muda Berdaya Saing", subheadline singkat, dua tombol ("Lihat Inkubator Bisnis" & "Program Studi"), dan visual kolase aktivitas mahasiswa bisnis / ruang coworking modern di kanan.
3. **Sambutan Pimpinan:** Foto/potret Ketua STBN (Dr. Hendra Wijaya, M.M.) dengan kutipan visi kepemimpinan kewirausahaan.
4. **Visi & Misi:** Dua kolom bersih — kartu Visi di kiri dan poin Misi bernomor di kanan.
5. **Modul Unggulan — Inkubator Bisnis Mahasiswa & Produk:** Bagian utama yang paling menonjol dengan **latar tint halus** agar langsung terbedakan sebagai fitur unggulan portal STBN. Lengkap dengan search bar, tab filter kategori (Semua, Kuliner, Teknologi, Fesyen & Kriya, Agri-Bisnis, Jasa), filter tahap inkubasi (Ideasi, Validasi, Pendanaan, Ekspansi), dan grid 3 kolom kartu startup (*SasiranganKu*, *KopiLahan*, *KasirUMKM*, *BenihKaltim*, *PanganLokal*, *EcoPack Banjar*). Atur setiap kartu agar rapi:
   - Badge tahap inkubasi selalu sejajar di pojok atas gambar.
   - Pisahkan **nama produk** dengan jelas dari **nama startup** (lengkap dengan badge kategori dan tim pendiri).
   - Seragamkan tinggi tombol **"Lihat Detail"** agar selalu rata di bagian bawah setiap kartu.
6. **Program Studi:** 3 kartu bersih (S1 Manajemen Bisnis, S1 Akuntansi Terapan, D3 Bisnis Digital) berisi akreditasi, durasi studi, dan keunggulan.
7. **Fasilitas Kampus:** Grid 4 kartu visual (Coworking Space Inkubator, Lab Bisnis Digital, Galeri Produk Mahasiswa, Perpustakaan Bisnis).
8. **Berita & Pengumuman:** Layout 2 kolom (kiri: 3 kartu Berita terbaru dengan gambar; kanan: daftar Pengumuman bertanggal dengan badge kategori).
9. **Footer:** Logo STBN, alamat Jl. Ahmad Yani KM 33 Banjarbaru, email/telepon kampus, tautan cepat, dan tautan sosial media.
10. **Modal / Halaman Detail Startup:** Tampilan detail saat tombol "Lihat Detail" diklik, memuat foto besar produk, deskripsi solusi, nama tim pendiri & prodi, kategori, tahap inkubasi, tahun angkatan, dan tombol tautan demo.

---

## Prompt Revisi 1 (Ubah Seluruh Tampilan ke Warna Dominan Hijau)
Ubah skema warna **seluruh tampilan portal STBN** (termasuk navbar, hero, semua section, kartu, modal detail startup, dan footer) agar menggunakan **warna dominan hijau** yang profesional, segar, dan harmonis, menggantikan dominasi warna Deep Navy:
1. **Warna Primer Hijau Tua (`#064E3B` / Deep Forest Green):** Gunakan untuk latar footer, aksen utama/overlay hero, judul utama, serta logo/identitas utama menggantikan warna biru/navy.
2. **Warna Utama Hijau Emerald (`#0D7A5F` / `#059669`):** Terapkan pada tombol CTA utama (seperti "Jelajahi Startup", "Lihat Inkubator Bisnis", "Lihat Detail"), tab filter kategori aktif, ikon fitur, dan garis aksen aktif.
3. **Latar & Tint Hijau Lembut (`#ECFDF5` dan `#D1FAE5` / Soft Mint & Sage):** Gunakan sebagai latar halus pada section unggulan **Inkubator Bisnis Mahasiswa & Produk**, blok Visi & Misi, latar badge kategori, hover state, dan pembatas kartu agar seluruh halaman tetap terasa bersih, lega, dan selaras bernuansa hijau.
4. **Warna Netral & Aksen Pendukung:** Pertahankan putih (`#FFFFFF`) untuk permukaan kartu dan abu-hijau gelap (`#0F291E` / `#334155`) untuk teks isi agar kontras keterbacaan tetap tinggi. Kurangi penggunaan Warm Gold (`#D4A037`) agar hanya menjadi aksen sangat kecil pada badge tahap tertentu sehingga hijau tetap mendominasi seluruh antarmuka.
5. Terapkan perubahan warna ini secara konsisten pula pada **Modal / Halaman Detail Startup** serta semua input pencarian dan dropdown filter.

---

## Prompt Revisi 2 (Tambah Layar Desain Mobile 360px di Sebelah Desktop & Konsistensi)
**Jangan menghapus, mengecilkan, atau menimpa desain desktop yang sudah ada.** Buat **satu layar (screen/frame) desain baru yang terpisah** khusus untuk tampilan **mobile lebar 360 px** dan letakkan tepat **di sebelah desain desktop**, dengan mempertahankan seluruh isi konten, urutan section, identitas **Sekolah Tinggi Bisnis Nusantara (STBN)**, serta palet warna **dominan hijau** dari Revisi 1 (`#064E3B`, `#0D7A5F`/`#059669`, `#ECFDF5`/`#D1FAE5`, teks `#0F291E`/`#334155`, dan aksen minimal `#D4A037`).

Ketentuan untuk **layar mobile baru (360 px)** sekaligus penyelarasan konsistensi komponen dengan layar desktop:
1. **Navigasi & Filter Inkubator Bisnis:** Pada layar mobile, ubah navbar menjadi tombol hamburger yang rapi, serta atur agar search bar, filter kategori, dan filter tahap inkubasi pada bagian **Inkubator Bisnis Mahasiswa & Produk** dapat digeser horizontal (*horizontal scroll*) atau menumpuk rapi tanpa memotong teks.
2. **Tata Letak Grid & Area Sentuh:** Susun grid kartu startup, program studi, fasilitas, berita, pengumuman, hingga footer menjadi **1 kolom penuh** pada layar `360 px` dengan padding samping nyaman (tanpa *horizontal overflow*), dan tinggi minimal semua tombol **44 px**.
3. **Kontras & Konsistensi Visual:** Perkuat kontras teks di atas tombol hijau Emerald dan banner hero hijau tua, serta seragamkan radius sudut (**`12px`** untuk kartu, **`8px`** untuk tombol) di seluruh halaman agar tampilan desktop dan mobile tetap konsisten.