---
name: "STBN Portal — Nusantara Academic & Startup Design System"
description: "Sistem desain korporat-edukatif yang bersih dan tepercaya untuk portal Sekolah Tinggi Bisnis Nusantara (STBN) dengan penekanan pada modul Inkubator Bisnis Mahasiswa."
---

## Overview

Sistem desain **STBN Portal** memadukan wibawa institusi pendidikan tinggi bisnis dengan energi segar ekosistem startup muda Indonesia. Antarmuka dirancang bersih, terstruktur, dan mudah dipindai oleh calon mahasiswa, dosen, mitra industri, serta investor yang meninjau produk inkubasi mahasiswa.

Pendekatan visual menggunakan gaya **Corporate / Modern** dengan dominasi warna hijau yang segar dan harmonis: **Deep Forest Green (`#064E3B`)** untuk otoritas institusi (navbar, footer, judul utama), **Emerald Green (`#0D7A5F`)** untuk tombol aksi dan elemen interaktif, **Soft Mint & Sage (`#ECFDF5` / `#D1FAE5`)** untuk latar modul unggulan dan blok Visi & Misi, serta **Warm Gold (`#D4A037`)** secara minimal hanya pada badge tahap inkubasi tertentu.

## Colors

Palet warna berpusat pada spektrum hijau profesional dengan kontras yang memenuhi standar aksesibilitas WCAG AA (minimal 4.5:1 untuk teks standar):

- **Deep Forest Green (`#064E3B`):** Warna primer institusi untuk navbar, footer, logo, dan judul utama.
- **Emerald Green (`#0D7A5F`):** Warna utama aksi untuk tombol CTA, tab aktif, ikon fitur, dan garis aksen aktif.
- **Soft Mint (`#ECFDF5`) & Sage (`#D1FAE5`):** Latar tint lembut untuk modul Inkubator Bisnis Mahasiswa, blok Visi & Misi, badge kategori, dan pembatas kartu.
- **Warm Gold (`#D4A037`):** Aksen minimal khusus untuk badge tahap inkubasi tertentu (Pendanaan & Ekspansi) dengan teks gelap (`#271900`).
- **Surface & Text:** Putih (`#FFFFFF`) untuk permukaan kartu dan abu-hijau gelap (`#0F291E` / `#334155`) untuk teks utama dan isi.

```yaml
colors:
  forest-green: "#064E3B"
  on-forest-green: "#FFFFFF"
  emerald-green: "#0D7A5F"
  on-emerald-green: "#FFFFFF"
  soft-mint: "#ECFDF5"
  on-soft-mint: "#064E3B"
  sage-tint: "#D1FAE5"
  on-sage-tint: "#064E3B"
  emerald-tint: "#ECFDF5"
  on-emerald-tint: "#064E3B"
  warm-gold: "#D4A037"
  on-warm-gold: "#271900"
  off-white: "#F8FAFC"
  light:
    primary: "#064E3B"
    on-primary: "#FFFFFF"
    primary-container: "#D1FAE5"
    on-primary-container: "#064E3B"
    secondary: "#0D7A5F"
    on-secondary: "#FFFFFF"
    secondary-container: "#ECFDF5"
    on-secondary-container: "#064E3B"
    tertiary: "#D4A037"
    on-tertiary: "#271900"
    tertiary-container: "#FEF3C7"
    on-tertiary-container: "#412D00"
    surface: "#F8FAFC"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#ECFDF5"
    surface-container: "#D1FAE5"
    surface-container-high: "#A7F3D0"
    on-surface: "#0F291E"
    on-surface-variant: "#334155"
    outline: "#4B6358"
    outline-variant: "#BCE3D2"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
```

## Typography

Hierarki tipografi menggunakan **Plus Jakarta Sans** untuk seluruh judul (display, headline, title) dan label interaktif agar berkarakter modern-profesional, dipadukan dengan **Inter** untuk teks isi agar keterbacaan paragraf panjang tetap optimal di layar desktop maupun seluler.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 48px
    fontWeight: 800
    lineHeight: 56px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 800
    lineHeight: 40px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 34px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.5px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.25px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 17px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.4px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** (maksimal `1240px` di tengah untuk viewport desktop `1366px`) dan **Fluid Grid** 1 kolom pada perangkat seluler (`360px`–`640px`). Ritme spasi berpegang pada kelipatan `4px` / `8px` dengan pemisahan tegas antara jarak internal komponen dan jarak antar-bagian halaman (`section: 80px`).

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 80px
  page-margin: 24px
```

## Elevation & Depth

Hierarki kedalaman mengutamakan **Tonal Layers** dan **Low-Contrast Outlines** (`outline-variant`) di atas latar `#F8FAFC`. Kartu menggunakan permukaan putih bersih (`surface-container-lowest`) dengan garis tepi tipis `1px` dan bayangan ambient sangat halus saat *hover* agar antarmuka terasa ringan, korporat, dan tidak berantakan.

## Shapes

Bahasa bentuk memadukan sudut tegas yang ramah untuk institusi pendidikan modern: radius sedang (`12px`–`16px`) untuk kartu startup, program studi, dan modal detail; radius kecil (`8px`) untuk tombol dan kolom pencarian; serta bentuk kapsul (`9999px`) untuk badge tahap inkubasi dan tab filter kategori.

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Transisi bersifat cepat dan fungsional. Perubahan status tombol dan tab berlangsung dalam `150ms` (`ease-out`), sedangkan pembukaan modal detail startup menggunakan kurva deselerasi `250ms`. Tidak ada animasi berulang atau dekoratif yang mengganggu fokus membaca.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tone of Voice:** Profesional, optimis, dan berorientasi solusi bisnis nyata (bahasa Indonesia baku namun komunikatif bagi generasi muda).
- **Capitalisation:** *Title Case* untuk nama program studi, nama startup, dan judul bagian; *Sentence case* untuk deskripsi produk dan kutipan.
- **Button Labels:** Menggunakan frasa kerja yang jelas seperti *"Jelajahi Startup"*, *"Lihat Inkubator Bisnis"*, *"Lihat Detail"*, dan *"Kunjungi Demo Produk"*.
- **Data Realism:** Seluruh nama pendiri, program studi, dan produk mencerminkan ekosistem bisnis Kalimantan Selatan & Nusantara.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Modal** → `@components/modal.html` — `modal-standard`, `modal-alert`, `modal-drawer`
- **Tabs** → `@components/tabs.html` — `tabs-horizontal`, `tabs-with-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
