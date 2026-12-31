# Ekspor Desain Google Stitch — Portal STBN

Dokumen ini merangkum hasil ekspor desain proyek **Portal Kampus Inkubator STBN** dari Google Stitch melalui MCP Stitch.

## Identitas Proyek Stitch
- **Nama Proyek:** Portal Kampus Inkubator STBN
- **ID Proyek:** `4251953020138783858`
- **Resource Name:** `projects/4251953020138783858`
- **Design System:** `STBN Portal - Design System` (`assets/canvas_node_node_17776814408671456999`)
- **Diperbarui:** `2026-12-30T16:30:51.764369Z`

## Daftar Layar & Status Ekspor

| Layar | Resource ID | Dimensi | Device | Status Ekspor | Berkas |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Portal STBN — Inkubator Bisnis Mahasiswa** | `node_7393994037183708298` | `1366 × 5666` | `DESKTOP` | Berhasil diunduh (`htmlCode`) | [portal-stbn-desktop.html](./portal-stbn-desktop.html) |
| **Portal STBN — Mobile (360px)** | `node_10061725991548125685` | `390 × 11913` | `MOBILE` | Berhasil diunduh (`htmlCode`) | [portal-stbn-mobile.html](./portal-stbn-mobile.html) |

> **Catatan Screenshot Layar:** Respons `list_screens` dan `get_screen` dari Stitch mengembalikan field `screenshot: {}` (kosong) pada kedua layar; gambar produk dan aset visual sudah tersedia di dalam berkas HTML hasil ekspor ([portal-stbn-desktop.html](./portal-stbn-desktop.html) dan [portal-stbn-mobile.html](./portal-stbn-mobile.html)) berupa gambar JPEG base64 tertanam dan URL gambar Stitch.

## Struktur Berkas di `design/`
- [DESIGN.md](./DESIGN.md) — Dokumentasi resmi sistem desain (`STBN Portal — Nusantara Academic & Startup Design System`) dari Stitch.
- [tokens.json](./tokens.json) — Token desain terstruktur (`colors`, `type`, `radius`, `spacing`, `surface`) dan identitas sistem desain dari `list_design_systems`.
- [project-metadata.json](./project-metadata.json) — Metadata proyek dan layar Stitch (bebas API key / kredensial).
- [portal-stbn-desktop.html](./portal-stbn-desktop.html) — Kode HTML5 + Tailwind CSS lengkap untuk desain layar desktop (`1366 px`).
- [portal-stbn-mobile.html](./portal-stbn-mobile.html) — Kode HTML5 + Tailwind CSS lengkap untuk desain layar mobile (`360 px` / frame canvas `390 × 11913`).
- `components/` — Sticker sheet HTML komponen sistem desain dari Stitch:
  - [badge.html](./components/badge.html)
  - [button.html](./components/button.html)
  - [card.html](./components/card.html)
  - [modal.html](./components/modal.html)
  - [tabs.html](./components/tabs.html)
  - [typography.html](./components/typography.html)

## Ringkasan Token Desain

### 1. Palet Warna (Dominan Hijau)
- **Primer / Deep Forest Green:** `#064E3B` (`on-forest-green`: `#FFFFFF`) — navbar, footer, logo, judul utama.
- **Aksi Utama / Emerald Green:** `#0D7A5F` (`on-emerald-green`: `#FFFFFF`) — tombol CTA (`Jelajahi Startup`, `Lihat Inkubator Bisnis`, `Lihat Detail`), tab aktif, ikon fitur.
- **Latar Tint / Soft Mint & Sage:** `#ECFDF5` (`soft-mint` / `emerald-tint`) & `#D1FAE5` (`sage-tint` / `primary-container`) — modul Inkubator Bisnis Mahasiswa, blok Visi & Misi, badge kategori.
- **Aksen Minimal / Warm Gold:** `#D4A037` (`on-warm-gold`: `#271900`) — badge tahap inkubasi `Pendanaan` dan `Ekspansi`.
- **Netral & Permukaan:** Surface `#F8FAFC`, Card `#FFFFFF`, Teks utama `#0F291E`, Teks sekunder `#334155`, Outline `#4B6358`, Outline Variant `#BCE3D2`.

### 2. Tipografi
- **Display, Headline, Title, Label:** `Plus Jakarta Sans` (`display-lg`: 48px/56px, `display-lg-mobile`: 32px/40px, `headline-lg`: 34px/42px, `headline-lg-mobile`: 26px/34px, `headline-md`: 24px/32px, `title-lg`: 20px/28px, `title-md`: 16px/24px, `label-lg`: 14px/20px, `label-md`: 12px/16px, `label-sm`: 12px/16px).
- **Body:** `Inter` (`body-lg`: 17px/28px, `body-md`: 15px/24px, `body-sm`: 13px/20px).

### 3. Spacing, Radius & Motion
- **Spacing:** `gutter-xs` (`4px`), `gutter-sm` (`8px`), `gutter-md` (`16px`), `gutter-lg` (`24px`), `gutter-xl` (`32px`), `page-margin` (`24px`), `section` (`80px`).
- **Border Radius:** `sm` (`6px`), `DEFAULT` (`8px` — tombol & input), `md` (`12px` — kartu), `lg` (`16px`), `xl` (`24px`), `full` (`9999px` — badge & pill).
- **Motion:** `state-change` (`150ms ease-out`), `surface-enter` (`250ms cubic-bezier(0.2, 0, 0, 1)`), `surface-exit` (`150ms cubic-bezier(0.3, 0, 1, 1)`).
