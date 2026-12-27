---
name: "Arunika Pascasarjana — Warm Contemporary University"
description: "Portal resmi pendidikan tinggi pascasarjana (Magister S2 & Doktor S3) dengan identitas hangat, berani, dinamis, dan institusional."
---

## Overview

**Arunika Pascasarjana** (*Ideas in Motion — Graduate Studies*) adalah portal akademik resmi untuk jenjang Magister (S2) dan Doktor (S3) serta sistem manajemen konten (CMS) internalnya. Sistem desain ini mengusung konsep **Warm Contemporary University**: berani, dinamis, hangat, profesional, dan berwibawa sebagai institusi pendidikan tinggi.

- **Target Pengguna:** Calon mahasiswa S2 & S3, mahasiswa aktif, dosen & peneliti, akademisi, masyarakat umum, serta administrator dan editor portal.
- **Aturan Ketat (Do's & Don'ts):**
  - **DILARANG BIRU:** Jangan pernah menggunakan warna biru atau gradien biru sebagai warna navigasi, hero, tombol utama, sidebar, atau identitas dominan.
  - **Anti-Generik:** Hindari tampilan menyerupai coffee shop, restoran, hotel, travel agency, atau template SaaS generik. Struktur harus langsung dikenali sebagai portal institusi pendidikan tinggi.
  - **Tipografi Tegas:** Gunakan sans-serif modern yang kuat dan berhierarki jelas; hindari serif tipis sebagai tipografi utama.
  - **Bahasa & Konten:** Gunakan Bahasa Indonesia sebagai bahasa utama (Bahasa Inggris hanya untuk tagline dan headline kampanye tertentu). Jangan mengarang data resmi (akreditasi, ranking, statistik, nama pimpinan, alamat, kontak); gunakan placeholder yang jelas.

## Colors

Palet warna berakar pada kehangatan tanah liat (Terracotta), gading hangat (Warm Ivory), dan cokelat tua institusional (Deep Brown), diperkaya aksen Golden Yellow dan Olive Green.

- **Warm Ivory (`#F7F0E5`) & White (`#FFFFFF`) (~35%):** Latar belakang utama dan permukaan konten yang bersih dan lapang.
- **Terracotta (`#C65D3A`) & Burnt Orange (`#E4773F`) (~25%):** Identitas utama institusi, area hero, highlight kampanye penerimaan, dan elemen grafis dinamis.
- **Deep Brown (`#392820`) & Dark Charcoal (`#292522`) (~20%):** Teks utama ber-kontras tinggi, top utility bar, sidebar admin, dan footer.
- **Golden Yellow (`#E9B949`) (~10%):** Aksen visual, penanda prioritas, dan sorotan program.
- **Olive Green (`#727B4B`) (~10%):** Warna pendukung, status akademik/publikasi, dan keseimbangan komposisi.

```yaml
colors:
  warm-ivory: "#F7F0E5"
  terracotta: "#C65D3A"
  burnt-orange: "#E4773F"
  deep-brown: "#392820"
  golden-yellow: "#E9B949"
  olive-green: "#727B4B"
  white: "#FFFFFF"
  soft-sand: "#E8DCCB"
  warm-gray: "#8B8178"
  dark-charcoal: "#292522"
  primary: "#9F4120"
  on-primary: "#FFFFFF"
  primary-container: "#FFDBD0"
  on-primary-container: "#3A0B00"
  secondary: "#5A6235"
  on-secondary: "#FFFFFF"
  secondary-container: "#DEE8AF"
  on-secondary-container: "#181E00"
  tertiary: "#795900"
  on-tertiary: "#FFFFFF"
  tertiary-container: "#FFDF9E"
  on-tertiary-container: "#261A00"
  surface: "#F7F0E5"
  on-surface: "#392820"
  surface-container: "#FFFFFF"
  surface-container-low: "#E8DCCB"
  surface-container-high: "#EFE5D6"
  on-surface-variant: "#56433A"
  outline: "#8B8178"
  outline-variant: "#D6C7B6"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  success: "#424A20"
  on-success: "#FFFFFF"
  warning: "#795900"
  on-warning: "#FFFFFF"
```

## Typography

Tipografi menggunakan strategi sans-serif modern yang tegas dan terstruktur: **Instrument Sans** untuk headline yang berwibawa dan geometris, **Alata** untuk body text yang bersih dan nyaman dibaca, serta **Spline Sans Mono** untuk metadata akademik, tanggal, dan angka tabular.

```yaml
typography:
  display-lg:
    fontFamily: "Instrument Sans"
    fontSize: 56px
    fontWeight: 700
    lineHeight: 62px
    letterSpacing: -1px
  display-lg-mobile:
    fontFamily: "Instrument Sans"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.5px
  display-md:
    fontFamily: "Instrument Sans"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 50px
    letterSpacing: -0.75px
  display-md-mobile:
    fontFamily: "Instrument Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Instrument Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.5px
  headline-lg-mobile:
    fontFamily: "Instrument Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 30px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Instrument Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-sm:
    fontFamily: "Instrument Sans"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Instrument Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 22px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Alata"
    fontSize: 17px
    fontWeight: 400
    lineHeight: 27px
    letterSpacing: 0px
  body-md:
    fontFamily: "Alata"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Alata"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.2px
  label-md:
    fontFamily: "Spline Sans Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.4px
  label-sm:
    fontFamily: "Spline Sans Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 14px
    letterSpacing: 0.5px
```

## Layout & Spacing

Portal publik menggunakan grid 12-kolom dengan lebar maksimum `1280px` (atau `1440px` full-bleed pada hero) dan gutter `24px` pada desktop, menyusut ke 8-kolom pada tablet (`768px`) dan 4-kolom pada mobile (`390px`). Dashboard admin menggunakan sidebar tetap di kiri (`260px` pada desktop, drawer lipat pada mobile/tablet) dan area konten utama yang terstruktur.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layering** dan **Crisp Editorial Borders** rather than heavy drop shadows:
- Latar halaman utama menggunakan `warm-ivory` (`#F7F0E5`), sementara kartu konten dan form menggunakan `white` (`#FFFFFF`) atau `soft-sand` (`#E8DCCB`) dengan border halus `outline-variant` (`#D6C7B6`).
- Blok penekanan (hero asimetris, blok pendaftaran, sidebar admin, footer) menggunakan permukaan solid `deep-brown` (`#392820`), `terracotta` (`#C65D3A`), atau `burnt-orange` (`#E4773F`) untuk menciptakan kontras arsitektural yang kuat.

## Shapes

Bahasa bentuk memadukan ketegasan arsitektural dengan kehangatan kontemporer: sudut membulat moderat (`8px` hingga `12px`) untuk kartu dan tombol, serta `4px` untuk input dan tabel admin agar tetap presisi.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Gerakan bersifat cepat, presisi, dan mendukung keterbacaan. Tidak ada animasi dekoratif yang berputar terus-menerus.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 240ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Nada Suara:** Akademik kontemporer, lugas, inspiratif, dan kredibel.
- **Kapitalisasi:** Headline kampanye utama dapat menggunakan huruf kapital penuh secara selektif (contoh: *MASA DEPAN DIMULAI DARI GAGASAN BESAR.*). Judul bagian, navigasi, dan tombol menggunakan Title Case atau Sentence Case yang konsisten.
- **Terminologi:** Gunakan istilah baku pendidikan tinggi Indonesia (*Magister (S2)*, *Doktor (S3)*, *Program Studi*, *Seminar Akademik*, *Pengumuman*, *Portal CMS*).
- **Label Aksi:** Gunakan kata kerja yang jelas (*Jelajahi Program Studi*, *Lihat Detail Program*, *Daftar Sekarang*, *Simpan Perubahan*).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
