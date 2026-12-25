<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="public/images/brand/full-logo-white.svg">
    <source media="(prefers-color-scheme: light)" srcset="public/images/brand/full-logo-colored.svg">
    <img src="public/images/brand/full-logo-colored.svg" alt="Ragaku Studio Logo" width="280">
  </picture>
</p>

<h1 align="center">rakit-laravel</h1>

<p align="center">
  <strong>Dashboard starter kit berbasis Laravel 13 + Filament v5 dengan tampilan sebersih TailAdmin dan sistem warna & tipografi dari Design System RAKIT.</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/Filament-5.x-FDAE4B?style=flat-square" alt="Filament 5">
  <img src="https://img.shields.io/badge/Livewire-4.x-4E56A6?style=flat-square" alt="Livewire 4">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/Design_Tokens-RAKIT-13487F?style=flat-square" alt="RAKIT Design Tokens">
</p>

---

## Ringkasan

**`rakit-laravel`** (dulu diniatkan sebagai *Laravel 13 + Inertia + shadcn*) diputuskan untuk memakai **Laravel 13 + Filament v5 + Custom Theme berbasis token RAKIT** — supaya mendapatkan dua hal sekaligus:

- **Visual polish ala TailAdmin** — canvas terang lapang (`Mening #F4F6FB`), card putih bersih dengan border tipis, sidebar rapi & collapsible, tipografi modern (`Outfit` + `DM Sans`), dan dashboard widget yang enak dipandang.
- **Kecepatan & arsitektur Filament v5** — CRUD, form schema, table builder, filter, bulk action, notification, auth, dan policy sudah sepaket tanpa membangun ulang backend admin dari nol.

> **Kenapa tidak menumpuk TailAdmin + shadcn + `rakit.css` mentah?**
> - TailAdmin adalah template frontend murni tanpa backend engine — memakainya berarti seluruh logic backend/table/filter harus ditulis ulang manual.
> - Menggabungkan Filament dan template dashboard lain dalam satu panel menyebabkan konflik CSS, dua lifecycle state, dan beban maintenance ganda.
> - Meng-import `rakit.css` utuh ke Filament/Tailwind berisiko menabrak Preflight karena selector global (`body`, `h1..h6`) dan kelas `.rk-*`. Solusinya adalah **bridge token saja** (*"Token itu universal, component itu enggak"* — Prinsip #4 RAKIT).

---

## Fitur

> Semua halaman memakai **data contoh** yang ditulis di kode. Belum ada yang tersimpan ke database, jadi reload mengembalikan kondisi awal.

| Grup menu | Halaman |
| :--- | :--- |
| **Dashboard** | Ecommerce, Analytics, Marketing, CRM, SaaS, Sales, Finance, HR |
| **CRM** | Inbox WhatsApp (balas & template cepat), Pipeline kanban (drag and drop) |
| **Indonesia** | Peta penjualan per provinsi, Invoice PPN (bisa dicetak), simulasi Pembayaran |
| **Forms** | Form Elements, Form Layout (section, tabs, wizard, repeater) |
| **Tables** | Basic Tables, Data Tables (cari, urutkan, filter, detail) |
| **Charts** | Line, Bar, Pie, Radar, Radial |
| **UI Elements** | 21 halaman, dari Alerts sampai Videos |

Selain itu:

- **Ganti tema sekali klik:** Biru RAKIT, Lime Ragaku, Emerald, Violet, Rose, atau warna klien bebas. Disimpan per browser (cookie `rk_theme`).
- **Dark mode**, pencarian halaman lewat `Ctrl+K` / `Cmd+K`, dan tampilan yang jalan di HP.
- **Grafik SVG + Alpine** tanpa library chart tambahan, dengan tooltip dan animasi (mati otomatis kalau sistem diset "reduce motion").

### Yang perlu diketahui sebelum dipakai ke klien

- **Inbox** belum tersambung ke WhatsApp; tidak ada pesan yang terkirim.
- **Pembayaran** hanya simulasi, belum terintegrasi Tripay. Nomor bayar dan biaya cuma contoh.
- **Invoice** bukan faktur pajak resmi. PPN dihitung 12% × DPP 11/12 (efektif 11%), barang mewah 12% penuh; verifikasi ke konsultan pajak sebelum dipakai menagih.
- **Peta provinsi** masih 33 provinsi, belum mengikuti pemekaran terbaru.
- **Rupiah** baru dipakai di halaman CRM, Indonesia, dan Tables; dashboard lain masih memakai dolar.

---

## Tech Stack

| Layer | Teknologi | Versi Terpasang |
| :--- | :--- | :--- |
| Runtime | PHP | `8.3+` (tested `8.3.6`) |
| Backend Framework | Laravel | `v13.x` (`laravel/framework v13.49.0`) |
| Admin Panel | Filament | `v5.x` (`filament/filament v5.12.7`) |
| Reactive Layer | Livewire | `v4.x` (`livewire/livewire v4.4.13`) |
| Styling | Tailwind CSS | `^4.0` (`@tailwindcss/vite`) |
| Build Tool | Vite | `^8.0` (`laravel-vite-plugin ^3.1`) |
| Database (default dev) | SQLite | Ready (`database/database.sqlite`) |
| Database (production) | MySQL / PostgreSQL | Configurable via `.env` |
| Font | Outfit + DM Sans | Terpasang di custom theme |

---

## Design System — Token RAKIT

Token visual diambil dari repo **`rakit`** (`PHILOSOPHY.md`, `PRINCIPLES.md`, `rakit.css`). Seluruh warna utama diturunkan ke palet **Nisesa**, **Mening**, dan **Subawa**:

| Peran | Nama Token | Hex | Filosofi & Penggunaan di Filament |
| :--- | :--- | :--- | :--- |
| **Primary** | Nisesa (`--rk-nisesa-800`) | `#13487F` | Biru kepemimpinan yang tenang & tegas — dipakai untuk primary CTA, active nav, focus ring, dan logo berwarna. |
| **Secondary / Canvas** | Mening (`--rk-mening-200`) | `#F4F6FB` | Awan tenang & lapang — canvas background dashboard agar card putih (`#FFFFFF`) menonjol tanpa shadow berat. |
| **Accent** | Subawa (`--rk-subawa-500`) | `#F3B41B` | Surya berwibawa (*"ajak, bukan paksa"*) — dipakai terukur untuk highlight, badge perhatian, dan indikator aktif. |
| **Surface / Card** | Mening 50 (`--rk-mening-50`) | `#FFFFFF` | Background card, sidebar, dan modal. |
| **Border** | Mening 300 (`--rk-mening-300`) | `#E9EDF5` | Garis pemisah tipis untuk card, tabel, dan header. |
| **Text Primary** | Mening 950 (`--rk-mening-950`) | `#2F353F` | Teks utama, judul, dan angka KPI. |
| **Text Muted** | Mening 700 / 800 | `#8F9DB3` / `#6F7D91` | Label sekunder dan helper text (pastikan kontras WCAG AA). |

**Tipografi:**
- **Heading / Display / KPI Numbers:** `Outfit`
- **Body / Table / Form Labels:** `DM Sans`

**Aturan Integrasi Token:**
- Jangan import `rakit.css` atau `tonggol.css` secara utuh ke project ini.
- Gunakan Filament custom theme (`viteTheme`) untuk memetakan token RAKIT ke CSS variables & hook `.fi-*` Filament.
- Pakai variabel `--primary-*` (atau utility `primary-*`) untuk warna utama, jangan hex biru langsung, supaya ikut ganti tema.

---

## Brand Assets & Super Graphics (Ragaku Studio)

Seluruh aset **Super Graphic Ragaku** format vektor (SVG, **76 file**, 19 motif × 4 varian warna) sudah diekstrak ke [`public/images/brand/`](public/images/brand/). Semua varian `*-colored.svg` memakai warna **Nisesa `#13487f`**.

<p align="center">
  <img src="public/images/brand/amanah-colored.svg" alt="Amanah" width="88">
  &nbsp;&nbsp;
  <img src="public/images/brand/intergritas-colored.svg" alt="Integritas" width="88">
  &nbsp;&nbsp;
  <img src="public/images/brand/professional-colored.svg" alt="Professional" width="88">
  &nbsp;&nbsp;
  <img src="public/images/brand/collaboration-colored.svg" alt="Collaboration" width="88">
  &nbsp;&nbsp;
  <img src="public/images/brand/meaningful-colored.svg" alt="Meaningful" width="88">
  &nbsp;&nbsp;
  <img src="public/images/brand/tumbuh-colored.svg" alt="Tumbuh" width="88">
</p>

| Kategori | Prefix File | Jumlah Motif | Varian Warna |
| :--- | :--- | :---: | :--- |
| **Logo Utama** | `full-logo-*` | 1 | `colored`, `black`, `gray`, `white` |
| **Logo Mark** | `logo-sm-*`, `logo-md-*`, `logo-lg-*`, `logo-xl-*` | 4 | `colored`, `black`, `gray`, `white` |
| **Nilai Inti** | `amanah-*`, `intergritas-*`, `professional-*`, `collaboration-*`, `meaningful-*`, `tumbuh-*` | 6 | `colored`, `black`, `gray`, `white` |
| **Corner Accents** | `tlc-accent-*`, `trc-accent-*`, `blc-accent-*`, `brc-accent-*` | 4 | `colored`, `black`, `gray`, `white` |
| **Frame & Pattern** | `fla-*`, `fra-*`, `tp-*`, `bp-*` | 4 | `colored`, `black`, `gray`, `white` |

> *Catatan penamaan:* File nilai integritas menggunakan ejaan asli dari arsip sumber (`intergritas-*.svg`).

Contoh pemakaian di Blade / PanelProvider Filament:
```php
->brandLogo(asset('images/brand/full-logo-colored.svg'))
->darkModeBrandLogo(asset('images/brand/full-logo-white.svg'))
->brandLogoHeight('2rem')
->favicon(asset('images/brand/logo-sm-colored.svg'))
```

---

## Struktur Direktori Utama

```text
rakit-laravel/
├── app/
│   ├── Filament/
│   │   ├── Pages/                 # Satu folder per grup menu (Dashboards, CrmSuite, Indonesia, Forms, Tables, Charts, Ui)
│   │   ├── Support/               # Theme, ChartPath, Rupiah, Ppn
│   │   └── Widgets/               # Widget dashboard Ecommerce
│   ├── Http/Middleware/ApplyTheme.php
│   └── Providers/Filament/AdminPanelProvider.php
├── config/admin.php               # Daftar email yang boleh masuk panel
├── public/images/                 # Brand SVG, peta dunia, peta Indonesia
├── resources/
│   ├── css/filament/admin/        # Theme Filament + token RAKIT
│   └── views/
│       ├── components/rk/         # Komponen Blade: card, stat, grafik, peta, dll.
│       └── filament/              # View halaman, widget, dan topbar
└── tests/
```

Contoh pemakaian komponen:

```blade
<x-rk.card title="Penjualan">
    <x-rk.area-chart :labels="['Jan', 'Feb', 'Mar']" :max="100" :series="[['name' => 'Order', 'values' => [40, 70, 55], 'class' => 'text-primary-500']]" />
</x-rk.card>
```

---

## Quick Start

```bash
# 1. Clone repository
git clone https://github.com/ragaku-studio/rakit-laravel.git
cd rakit-laravel

# 2. Install dependency PHP & JS
composer install
npm install

# 3. Siapkan environment & app key
cp .env.example .env
php artisan key:generate

# 4. Jalankan migration
php artisan migrate

# 5. Buat akun admin Filament
php artisan make:filament-user

# 6. Jalankan server dev (Laravel + Vite, di dua terminal)
php artisan serve
npm run dev
```

Akses panel admin di **`http://127.0.0.1:8000/admin`**.

### Akses Panel

Di environment `local`, semua user bisa masuk. Di luar itu, hanya email yang terdaftar di `ADMIN_EMAILS` (dipisah koma) pada `.env`; kalau kosong, tidak ada yang bisa masuk.

### Test

```bash
php artisan test
```

### Perintah Penting Produksi

```bash
npm run build
php artisan optimize
php artisan filament:optimize
```

> ⚠️ Jangan jalankan `php artisan filament:optimize` di environment lokal/dev karena resource/widget baru tidak akan terdeteksi otomatis.

---

## Standar Engineering (Filament v5)

Aturan main yang wajib dijaga di repository ini:

- **Slim Resource Pattern:** Pisahkan konfigurasi form & table ke class terpisah (`Schemas/*Schema.php` dan `Tables/*Table.php`).
- **Plural Domain Grouping:** Contoh `app/Filament/Resources/Shop/Products/ProductResource.php`.
- **Filament v5 API:**
  - Semua action di-import dari `Filament\Actions\*` (bukan `Filament\Tables\Actions\*`).
  - Table menggunakan `recordActions()`, `groupedBulkActions()`, dan `toolbarActions()`.
  - Action modal memakai `->schema()`, bukan `->form()`.
  - Icon menggunakan enum `Heroicon::Outlined*` untuk navigasi (hindari string icon).
  - Selalu set `$recordTitleAttribute` pada Resource untuk global search.
- **Authorization:** Implementasikan interface `FilamentUser` (`canAccessPanel()`) dan Model Policy sebelum deploy production.
- **Repo Hygiene:**
  - File `CLAUDE.md`, `CLAUDE-*.md`, `.claudeignore`, dan `SOP-CLAUDE-CODE.md` sudah di-ignore di `.gitignore` dan **dilarang** di-commit.
  - Gunakan **Conventional Commits** (`feat:`, `fix:`, `chore:`, `docs:`) yang murni deskripsi teknis.
  - Jangan publish Blade views Filament — gunakan CSS hooks dengan prefix `fi-`.

---

## Roadmap

- [x] **Step 1 — Fondasi:** Scaffold Laravel 13 + Filament v5, konfigurasi `.gitignore`, impor 76 SVG Super Graphic Ragaku, dan dokumentasi `README.md`.
- [x] **Step 2 — RAKIT Theme:** Generate Filament `viteTheme`, load font `Outfit` + `DM Sans`, dan *bridge* token Nisesa / Mening / Subawa ke panel theme.
- [x] **Step 3 — Dashboard ala TailAdmin:** Sidebar collapsible, topbar bersih, KPI Stats card custom, Chart widget, dan tabel aktivitas terbaru. Data masih **dummy**.
- [x] **Step 4 — Halaman Showcase:** 7 dashboard tambahan, Charts, UI Elements, Forms, Tables, dengan PHPUnit/Livewire test.
- [x] **Step 5 — Ciri Khas:** Ganti tema, halaman Indonesia, dan demo CRM.
- [ ] **Step 6 — Data Asli:** Sample domain Resource lengkap dengan Policy, dashboard dari database, filter tanggal, dan export.
- [ ] **Step 7 — Integrasi:** WhatsApp (WAHA) dan Tripay.

---

## Sumber Data Peta

- Peta dunia: [Natural Earth](https://www.naturalearthdata.com/) lewat [`world-atlas`](https://github.com/topojson/world-atlas) (ISC).
- Peta provinsi Indonesia: [Natural Earth](https://www.naturalearthdata.com/) admin-1 (domain publik).

---

## Lisensi & Identitas

Dikembangkan oleh **Ragaku Studio** (PT Ruang Kreasi Untuk Negeri) — Jakarta, Indonesia.
