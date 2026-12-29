# Panduan Pengembangan & Tahap Pengerjaan: The Moon Hostel (Nusa Penida)

Dokumen ini menjadi panduan operasional utama bagi developer dan AI agent dalam membangun website **The Moon Hostel (Nusa Penida)** berbasis **Laravel 13**, **Tailwind CSS v4**, **Vite**, dan **Alpine.js** sesuai `PRD.md` dan `design.md`.

---

## 1. Gambaran Proyek & Aturan Kritis (*Non-Negotiable*)

* **Jenis Website:** *One-Page Informational & Referral Website* dengan nuansa **Warm, Elegant, & Simple**.
* **Corong Konversi Tunggal (*Single Conversion Funnel*):**
  * **DILARANG** membuat formulir *direct booking*, *calendar picker*, sistem pembayaran, atau daftar tipe kamar.
  * Seluruh tombol Primary CTA (`Pesan Sekarang` / `Book Now`) di **Navbar** dan **Hero** wajib melakukan *smooth scroll* langsung menuju *section* **`#reservasi`** (tanpa *modal/popup*).
  * *Section* **`#reservasi`** menampilkan 3 kartu putih sejajar menuju: **WhatsApp Direct**, **Booking.com**, dan **Hostelworld**.
* **Hierarki Sumber Kebenaran (*Single Source of Truth*):**
  1. **Figma** (`https://www.figma.com/design/GRaQcOIuyHSCZ0SF5p77q7/The-Moon-Hostel?node-id=56-456&t=VmpwoK2AYvdshhMO-1` pada page FIX via Figma MCP) — acuan utama presisi visual (warna, ukuran font, *padding*, *margin*, *border-radius*, proporsi *grid*).
  2. **`design.md`** — acuan sistem warna 60-30-10, tipografi kelipatan 4/8, *8-point spacing*, ritme latar selang-seling, dan aturan kontras.
  3. **`PRD.md`** — acuan arsitektur Laravel 13, perilaku animasi, lokalisasi `ID | EN`, SEO/GEO, dan tahapan pengerjaan.
* **Aturan Ketat Kontras & Warna:**
  * Seluruh tombol aksi utama **wajib** memakai `#733E24` (teks `#FFFFFF`, hover `#5A2F1B`).
  * **DILARANG** menaruh tombol `#733E24` langsung menempel di atas latar `#245F73` (rasio kontras ~1.2:1, gagal WCAG). Jika butuh tombol di dalam *section* biru, wajib dibungkus kartu terang (`#FFFFFF` atau `#F2F0EF`).
  * **DILARANG** menggunakan `#BBBDBC` untuk teks di atas `#F2F0EF` (kontras < 2:1); gunakan hanya untuk *border* tipis atau *divider* (opasitas 40%–60%).
  * Di atas latar `#245F73`, teks utama wajib `#F2F0EF` atau `#FFFFFF`, dan teks sekunder wajib `rgba(242, 240, 239, 0.85)`.
* **Aturan Eksekusi Bertahap:**
  * Kerjakan **satu tahap secara tuntas** sebelum melanjutkan ke tahap berikutnya.
  * Setiap *section* **wajib langsung dibuat responsif** (*Desktop 12 kolom*, *Tablet 8 kolom*, *Mobile 4 kolom*) dan dicocokkan dengan Figma pada tahap tersebut.
  * Setiap perubahan PHP wajib lolos `vendor/bin/pint --dirty --format agent` dan *feature test* Pest yang relevan.

---

## 2. Referensi Cepat Sistem Desain (*Design Tokens*)

### A. Palet Warna (Aturan 60-30-10)

| Token | Hex | Peran & Penggunaan |
| :--- | :--- | :--- |
| `--color-bg-primary` | `#F2F0EF` | 60% Netral dominan: Navbar, Hero, Rooftop, Reviews, FAQ |
| `--color-bg-warm-sand` | `#E8E3DC` | 60% Variasi latar selang-seling: About Us, Galeri, Lokasi, Reservasi |
| `--color-bg-card` | `#FFFFFF` | Latar kartu (*cards*) di atas latar terang |
| `--color-border-neutral` | `#BBBDBC` | Khusus *border*/*divider* (40%–60% opacity; alternatif hangat `#C8C3BC`) |
| `--color-text-primary` | `#242220` | *Heading* & teks utama di latar terang |
| `--color-text-secondary` | `#4A4642` | Sub-judul, deskripsi, *caption*, metadata (kontras ~7.5:1 di `#F2F0EF`) |
| `--color-brand-teal` | `#245F73` | 30% Sekunder: latar penuh **Facilities** (Blok #1) & **Footer** (Blok #2) |
| `--color-accent-earth` | `#733E24` | 10% Aksen: **satu-satunya** warna seluruh tombol CTA (teks `#FFFFFF`) |
| `--color-accent-earth-dark` | `#5A2F1B` | Kondisi *hover* seluruh tombol CTA |

### B. Tipografi (Kelipatan 4px / 8px — Fontshare Self-Hosted)

* **Display / Heading:** `Boska` (prioritas utama) atau `Cabinet Grotesk`.
* **Body / UI:** `Satoshi` atau `Plus Jakarta Sans`.
* **Skala Desktop Default (Opsi A — Moderat; catatan Opsi B untuk uji prototipe):**
  * **H1 (Hero):** `56px` / `3.5rem` (Opsi B: `64px`, Mobile: `36px`) — Weight `600–700`, LH `1.1`, LS `-0.02em`
  * **H2 (Section):** `40px` / `2.5rem` (Opsi B: `48px`, Mobile: `28px`) — Weight `600`, LH `1.15`, LS `-0.015em`
  * **H3 (Card):** `28px` / `1.75rem` (Opsi B: `32px`, Mobile: `24px`) — Weight `600`, LH `1.25`, LS `-0.01em`
  * **H4 (Sub):** `24px` / `1.5rem` — Weight `500`, LH `1.35`, LS `0em`
  * **Lead / Intro:** `20px` / `1.25rem` — Weight `400`, LH `1.5`
  * **Body:** `16px` / `1rem` (Opsi B: `20px`) — Weight `400`, LH `1.5`
  * **Small / UI:** `14px` / `0.875rem` (Opsi B: `16px`) — Weight `500`, LH `1.4`, LS `+0.01em`
  * **Eyebrow:** `12px` / `0.75rem` — Weight `600`, LH `1.2`, LS `+0.08em`, `uppercase`

### C. Grid, Spacing & Radius

* **Container:** `max-width: 1200px`, *centered*.
* **Grid Responsif:**
  * Desktop (`>= 1024px`): 12 kolom, *gutter* `24px`, *side margin* min `48px`.
  * Tablet (`768px–1023px`): 8 kolom, *gutter* `20px`, *side margin* `32px`.
  * Mobile (`< 768px`): 4 kolom, *gutter* `16px`, *side margin* `16px–20px`.
* **8-Point Spacing:** `8px` (ikon–teks), `16px` (*padding* tombol / antar paragraf), `24px` (*padding* kartu / *gutter*), `48px` (judul *section* ke konten), `80px–96px` (jarak antar *section* utama desktop).
* **Border Radius:** Kartu & Foto `12px–16px`; Tombol `8px`.
* **Elevasi & Touch Target:** Border `1px solid rgba(187, 189, 188, 0.5)`, shadow hover `0 8px 24px rgba(36, 34, 32, 0.06)`, target sentuh mobile minimal `44x44px`.

### D. Ritme Latar Halaman (Urutan 0–10)

| No | Section | Anchor | Latar | Di Navbar? |
| :--- | :--- | :--- | :--- | :--- |
| 0 | Sticky Navbar (`72px`) | — | `#F2F0EF` | — |
| 1 | Hero | `#home` | `#F2F0EF` | Ya (`Home` / `Beranda`) |
| 2 | About Us | `#about` | `#E8E3DC` | Ya (`About Us` / `Tentang Kami`) |
| 3 | Facilities *(Blok Biru #1)* | `#facilities` | `#245F73` | Ya (`Facilities` / `Fasilitas`) |
| 4 | Rooftop Area | `#rooftop` | `#F2F0EF` | Tidak |
| 5 | Galeri Foto | `#gallery` | `#E8E3DC` | Tidak (ada di Footer) |
| 6 | Review Pelanggan | `#reviews` | `#F2F0EF` | Tidak (ada di Footer) |
| 7 | Lokasi & Sekitar | `#location` | `#E8E3DC` | Tidak (ada di Footer) |
| 8 | FAQ & Aturan Hostel | `#faq` | `#F2F0EF` | Ya (`FAQ`) |
| 9 | Cara Pemesanan | `#reservasi` | `#E8E3DC` | Target semua CTA `Pesan Sekarang` |
| 10 | Footer *(Blok Biru #2)* | — | `#245F73` | — |

---

## 3. Spesifikasi UX, Animasi & *Micro-Interactions*

Seluruh animasi wajib menghormati `@media (prefers-reduced-motion: reduce)` (nonaktifkan transisi gerak/geser, sisakan perubahan status instan yang jelas).

1. **Tombol CTA (`x-button`):**
   * Default: `bg-[#733E24] text-white rounded-[8px]`.
   * Hover: `bg-[#5A2F1B]`, `duration-250 ease-out`, `-translate-y-[1px]`, `shadow-md`, ikon panah `→` bergeser kanan `4px` (`group-hover:translate-x-1`).
   * Active/Click: `scale-[0.98] translate-y-0 duration-100` (*tactile press*).
   * Focus: `focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#733E24] focus-visible:ring-offset-2`.
2. **Scroll-Reveal (`x-reveal` — Hasil Inspeksi Apple iPhone Indonesia):**
   * Kurva: `cubic-bezier(0.45, 0, 0.55, 1)` (*easeInOutQuad*, tanpa *bounce*), durasi `700ms` (gerak) dan `900ms` (opacity).
   * Gerakan: `opacity: 0 → 1` dan `translate3d(0, 30px, 0) → translate3d(0, 0, 0)`. Khusus foto besar (Hero & Rooftop), tambah `scale(1.03) → scale(1)` di dalam *wrapper* `overflow-hidden`.
   * *Staggered delay*: `150ms` antar item dalam *grid* (Hero, kartu fasilitas, galeri, reservasi).
   * Trigger: Memicu sekali saja (`once`) saat tepi atas elemen melewati `85vh` dari atas *viewport* (`rootMargin: '0px 0px -15% 0px'`).
3. **Galeri & Full-Screen Lightbox (`x-lightbox`):**
   * Hover thumbnail: gambar `scale(1.04)` selama `300ms cubic-bezier(0, 0, 0.5, 1)`, muncul *overlay* tipis `bg-black/15` + ikon expand minimalis.
   * Buka Lightbox: *backdrop* `bg-[#242220]/85 backdrop-blur-sm` (`300ms`), gambar `scale(0.92) opacity(0) → scale(1) opacity(1)` (`380ms cubic-bezier(0.22, 1, 0.36, 1)`), kunci scroll body (`overflow-hidden`).
   * Navigasi & Penutupan: tombol Prev/Next + panah *keyboard* (`ArrowLeft`/`ArrowRight`) + *swipe* mobile; tutup lewat **3 cara** (tombol `X`, klik area gelap di luar gambar, tekan `Esc`) dengan animasi mundur `scale(1) → scale(0.95)` + `opacity: 0` (`250ms ease-in`).
4. **Manual Review Slider (`x-review-slider` — Hasil Inspeksi Apple):**
   * **Tanpa *auto-slide*** dan tanpa library carousel berat (seperti Swiper).
   * Data: **6 ulasan** (*default*) hingga **9 ulasan** (kelipatan 3, distribusi merata dari Google, Booking.com, dan Hostelworld).
   * Layout *Peek*: Desktop 3 kartu utuh + *peek* kartu ke-4; Tablet 2 kartu + *peek* ke-3; Mobile 1 kartu (`~85%` *viewport*) + *peek* berikutnya.
   * Navigasi: CSS `scroll-snap-type: x mandatory`, *touch swipe*/*trackpad*, serta tombol lingkaran `Prev`/`Next` di pojok kanan atas *section*.
   * Transisi tombol: nonaktifkan sementara `scroll-snap-type` saat klik, *smooth scroll* per 1 kartu (`500ms`, *easeInOutQuad* `cubic-bezier(0.45, 0, 0.55, 1)`), lalu pulihkan `scroll-snap-type`; tombol `Prev`/`Next` memakai transisi `100ms linear` dan *disabled state* otomatis (`opacity: 0.42`, `pointer-events: none`, `disabled`) di ujung awal/akhir.
   * Kartu: `bg-white flex flex-col justify-between h-full`, hover elevasi bayangan halus + `scale(1.011)` + penegasan border (`300ms cubic-bezier(0, 0, 0.5, 1)`), mendukung navigasi *keyboard* (`Tab` & `Enter`).
5. **Accordion FAQ (`x-accordion` — Hasil Inspeksi Apple):**
   * Panel: transisi `grid-template-rows` dan `opacity` selama `400ms` (`cubic-bezier(0.42, 0, 0.58, 1)` / `ease-in-out`).
   * Ikon panah: transisi `320ms` (`cubic-bezier(0.2, 1, 0.68, 1)`).

---

## 4. Tahap-Tahap Pengerjaan (*Phased Execution Roadmap*)

> **Status Awal Workspace:** Laravel `^13.17`, PHP 8.5, Tailwind CSS `^4.0` (`@tailwindcss/vite`), Vite `^8.0`, Laravel Boost `^2.2`, Pest `^5.4`, dan Pint `^1.27` sudah terpasang. `alpinejs`, skill visual (*Impeccable* & *Taste Skill*), Figma MCP, *design tokens*, lokalisasi, dan seluruh komponen/section masih harus dikerjakan mulai Tahap 1.

---

### Tahap 1: Persiapan Fondasi, Tooling, Design Tokens & Multi-Bahasa

**Tujuan:** Memastikan seluruh dependensi, skill visual, koneksi Figma, *design tokens* Tailwind v4, sistem lokalisasi `ID | EN`, dan *base layout* Blade siap dipakai sebelum membangun komponen UI.

#### Langkah Detail:
1. **Lengkapi Stack Frontend & Skill Agent:**
   * Pasang `alpinejs` via npm (`npm install alpinejs`) dan inisialisasikan secara bersih di `resources/js/app.js` bersama helper `IntersectionObserver` untuk scroll-reveal dan *smooth scroll* (dengan dukungan `prefers-reduced-motion`).
   * Verifikasi Laravel Boost & skills proyek (`.agents/skills/` sudah memiliki `laravel-best-practices`, `tailwindcss-development`, `testing-best-practices`, `infer-conventions`).
   * Pasang dan verifikasi agent skills visual (**Impeccable** dari `https://impeccable.style` dan **Taste Skill** dari `https://github.com/Leonxlnx`) ke direktori skills workspace sesuai instruksi pengguna/PRD.
   * Verifikasi koneksi **Figma MCP Server** agar dapat membaca nilai eksak (*padding*, ukuran font, warna, *gap*, *border-radius*) dari tautan Figma proyek.
2. **Konfigurasi Font Lokal & Design Tokens Tailwind v4 (`resources/css/app.css`):**
   * Simpan file font lokal (`.woff2`) untuk **Boska** (Heading) dan **Satoshi** / **Plus Jakarta Sans** (Body) di `public/fonts/` (atau via Vite assets) lengkap dengan `@font-face` menggunakan `font-display: swap`.
   * Definisikan seluruh token di blok `@theme` pada `resources/css/app.css`:
     * Warna: `--color-bg-primary`, `--color-bg-warm-sand`, `--color-bg-card`, `--color-border-neutral`, `--color-text-primary`, `--color-text-secondary`, `--color-brand-teal`, `--color-accent-earth`, `--color-accent-earth-dark`.
     * Font family: `--font-display` (`Boska`) dan `--font-sans` (`Satoshi` / `Plus Jakarta Sans`).
     * Skala tipografi kelipatan 4/8, *container* `1200px`, *radius* (`8px`, `12px`, `16px`), serta *easing* kustom (`cubic-bezier(0.22, 1, 0.36, 1)` dan `cubic-bezier(0.16, 1, 0.3, 1)`).
   * Tambahkan *utility/base styles* untuk `html { scroll-behavior: smooth; }`, `scroll-margin-top: 72px` (kompensasi *sticky navbar*), serta aturan `@media (prefers-reduced-motion: reduce)`.
3. **Arsitektur Routing & Lokalisasi Multi-Bahasa (`ID | EN`):**
   * Buat middleware `app/Http/Middleware/SetLocale.php` (via `php artisan make:middleware SetLocale --no-interaction`) untuk memvalidasi parameter locale (`id` | `en`) dan menerapkan `App::setLocale($locale)`.
   * Konfigurasikan `routes/web.php`:
     * Rute root `/` mengarahkan (atau menyajikan default locale dengan *canonical* yang tepat, serta menghormati preferensi `localStorage` di sisi klien tanpa merusak SEO crawler).
     * Rute ber-prefix `/{locale}` (`whereIn('locale', ['id', 'en'])`) bernama `home` yang ditangani oleh `App\Http\Controllers\HomeController` (buat via `php artisan make:controller HomeController --invokable --no-interaction`).
   * Siapkan file kamus bahasa:
     * `lang/id.json` & `lang/en.json` — seluruh teks UI, navbar, hero, about, facilities, rooftop, location, FAQ, reservasi, footer, dan meta SEO/OG.
     * `lang/id/reviews.php` & `lang/en/reviews.php` — 6–9 ulasan tamu terkurasi (kelipatan 3, merata Google/Booking.com/Hostelworld), berisi `rating`, `platform`, `quote` (2–3 kalimat, ±140–220 karakter), `author`, dan `country`.
     * `lang/id/hostel.php` & `lang/en/hostel.php` (opsional/disarankan) — data terstruktur untuk daftar fasilitas, jarak tempuh lokasi, dan daftar FAQ agar *controller*, Blade, dan JSON-LD menggunakan **satu sumber data yang sama**.
   * Simpan konfigurasi statis hostel (koordinat `lat`/`lng`, link WhatsApp, Booking.com, Hostelworld, Instagram, Google Maps, rating agregat) di `config/hostel.php` agar tidak tersebar (*hardcoded*) di banyak file Blade.
4. **Base Layout Blade (`resources/views/layouts/app.blade.php`):**
   * Struktur HTML5 semantik (`<html lang="{{ app()->getLocale() }}">`, `<head>`, `<body>` dengan latar default `#F2F0EF` dan teks `#242220`).
   * Siapkan *slot*/*stack* untuk: `<title>`, meta description, `canonical`, `hreflang` (`id`, `en`, `x-default`), Open Graph, Twitter Card, `<link rel="preload">` font `.woff2`, serta slot `@stack('structured-data')` untuk JSON-LD.
   * Integrasikan `@vite(['resources/css/app.css', 'resources/js/app.js'])` dan sinkronisasi *language switcher* dengan `localStorage`.

#### Checkpoint & Verifikasi Tahap 1:
* [x] `npm run build` berjalan sukses tanpa error dan CSS token terkompilasi.
* [x] Rute `/id` dan `/en` merespons HTTP `200`, locale berubah sesuai URL, dan rute tidak valid mengembalikan `404`.
* [x] Buat *feature test* `LocalizationRoutingTest` (`php artisan make:test --pest LocalizationRoutingTest --no-interaction`) dan jalankan `php artisan test --compact`.
* [x] Jalankan `php vendor\bin\pint --format agent` (catatan: `--dirty` butuh repositori Git aktif).

---

### Tahap 2: Penyiapan Aset Media & Komponen Blade Reusable

**Tujuan:** Mengoptimalkan seluruh aset foto ke `.webp` dan membangun seluruh komponen antarmuka *reusable* lengkap dengan *micro-interactions* dan aksesibilitas sebelum menyusun halaman utama.

#### Langkah Detail:
1. **Optimasi & Organisasi Aset Foto (`public/images/`):**
   * Konversi seluruh foto hostel asli ke format **`.webp`** dengan penamaan deskriptif dan terstruktur, misalnya:
     * `public/images/hero/hostel-hero.webp`
     * `public/images/about/common-area.webp`
     * `public/images/rooftop/rooftop-sunset.webp`
     * `public/images/gallery/gallery-01.webp` s.d. `gallery-06.webp`
   * Catat dimensi piksel asli (`width` dan `height`) tiap gambar agar semua tag `<img>` memiliki atribut dimensi eksplisit untuk mencegah *CLS*.
   * Siapkan logo SVG minimalis (`resources/views/components/logo.blade.php`) dan *favicon* / *OG image* (`public/images/og-cover.webp`).
2. **Bangun Komponen Blade Reusable (`resources/views/components/`):**
   * **`x-button` (`button.blade.php`):**
     * Mendukung render sebagai `<a>` (jika `href` diberikan) atau `<button>`.
     * Warna solid `#733E24`, teks `#FFFFFF`, hover `#5A2F1B` (`duration-250 ease-out`, `-translate-y-[1px]`, `shadow-md`), active `scale-[0.98] translate-y-0 duration-100`, focus ring rapi, opsi slot/prop ikon panah `→` yang bergeser `4px` saat hover, tinggi sentuh minimal `44px`.
   * **`x-reveal` (`reveal.blade.php`):**
     * *Wrapper* animasi scroll-reveal ala Apple menggunakan Alpine.js + `IntersectionObserver` (`threshold: 0.15`, *once*).
     * Props: `delay` (ms, untuk *stagger* `80–100ms`), `scale` (boolean, aktifkan `scale(1.03) → scale(1)` di dalam `overflow-hidden` untuk foto besar Hero/Rooftop), dan `tag` (`div`, `article`, dll.).
   * **`x-navbar` (`navbar.blade.php`):**
     * *Sticky* `h-[72px]`, latar `#F2F0EF`, garis bawah tipis `#BBBDBC/40`.
     * Kiri: Logo (klik *smooth scroll* ke `#home`).
     * Tengah (Desktop): 4 tautan navigasi terlokalisasi (`Home`/`Beranda`, `About Us`/`Tentang Kami`, `Facilities`/`Fasilitas`, `FAQ`).
     * Kanan: *Language switcher* `ID | EN` (simpan preferensi ke `localStorage` + navigasi ke rute bahasa tujuan) dan CTA `x-button` (`Pesan Sekarang` / `Book Now` → `#reservasi`).
     * Mobile: Logo + tombol CTA tetap tampil di *navbar*; tombol *hamburger* membuka *drawer* responsif (berisi menu navigasi + `ID | EN`), terkunci aksesibilitas (`aria-expanded`, tutup via `Esc` atau klik tautan).
   * **`x-lightbox` (`lightbox.blade.php`):**
     * Dikelola via Alpine.js (mendengarkan *custom event* seperti `open-lightbox`).
     * *Backdrop* `bg-[#242220]/85 backdrop-blur-sm` (`300ms`), transisi gambar `scale(0.92) → scale(1)` (`380ms cubic-bezier(0.22, 1, 0.36, 1)`), *body scroll lock*.
     * Navigasi Prev/Next (tombol + *keyboard* `ArrowLeft`/`ArrowRight` + *touch swipe* mobile) dan tombol tutup `X` di pojok kanan atas.
     * Penutupan lewat 3 cara: klik `X`, klik *backdrop* luar gambar, tekan `Esc` dengan animasi keluar `250ms ease-in`.
   * **`x-review-slider` (`review-slider.blade.php`):**
     * Header terintegrasi dengan tombol lingkaran `Prev`/`Next` (`←` `→`) yang otomatis *disabled* (`opacity-35`) saat di posisi awal/akhir.
     * Track horizontal berbasis CSS `scroll-snap-type: x mandatory` tanpa *auto-slide*; lebar kartu responsif (Desktop 3 + *peek*, Tablet 2 + *peek*, Mobile ~85% + *peek*).
     * Klik `Prev`/`Next` melakukan *smooth scroll* tepat 1 kartu (`500–600ms`, `cubic-bezier(0.16, 1, 0.3, 1)`).
   * **`x-accordion` (`accordion.blade.php`):**
     * Komponen *accordion* Alpine.js untuk FAQ dengan transisi buka-tutup halus, indikator ikon rotasi, dan atribut ARIA lengkap (`aria-expanded`, `aria-controls`).
   * **`x-section-header` (`section-header.blade.php` — opsional):**
     * Standarisasi *eyebrow* (`12px`, uppercase, tracking `+0.08em`), `<h2>` (`40px` desktop / `28px` mobile), dan sub-judul agar konsisten di semua *section*.

#### Checkpoint & Verifikasi Tahap 2:
* [x] Semua komponen dapat dirender tanpa error Blade/Alpine dan memenuhi ukuran *touch target* minimal `44x44px`.
* [ ] Uji fokus *keyboard* (`Tab`, `Enter`, `Esc`) pada `x-button`, `x-navbar`, `x-lightbox`, `x-review-slider`, dan `x-accordion`.
* [ ] Uji perilaku saat `prefers-reduced-motion: reduce` aktif di DevTools.

---

### Tahap 3: Pembangunan Section Batch 1 — Hero, About Us & Facilities (Langsung Responsif)

**Tujuan:** Membangun 3 *section* pembuka halaman utama (`resources/views/home.blade.php` + parsial di `resources/views/sections/`) dengan ritme latar `#F2F0EF → #E8E3DC → #245F73`.

#### Langkah Detail:
1. **Section 1 — Hero (`#home`, `sections/hero.blade.php`, Latar `#F2F0EF`):**
   * Layout 2 kolom (Desktop 12-col split sesuai Figma; bertumpuk rapi di Mobile).
   * Kiri: Satu-satunya **`<h1>`** pada halaman (copywriting natural ID/EN), teks *lead* ringkas (`20px`), dan **1 tombol CTA** `x-button` (`Pesan Sekarang →` / `Book Now →` menuju `#reservasi`).
   * **Pastikan tidak ada** *badge* biru padat, daftar centang berlebihan, atau bar *direct booking*.
   * Kanan: Foto hangat hostel `.webp` dalam *frame* `rounded-[12px]`–`rounded-[16px]` dengan `fetchpriority="high"`, `width` & `height` eksplisit, dan animasi `x-reveal` *subtle scale*.
2. **Section 2 — About Us (`#about`, `sections/about.blade.php`, Latar `#E8E3DC`):**
   * Layout 2 kolom: Narasi autentik 1–2 paragraf yang membangun kedekatan emosional + 1 foto asli suasana ruang bersama/staf (`loading="lazy"`, `width`/`height` eksplisit).
   * Jarak antar *section* desktop `80px–96px` (`py-20 lg:py-24`).
3. **Section 3 — Facilities (`#facilities`, `sections/facilities.blade.php`, Latar Penuh `#245F73` — Blok Biru #1):**
   * Menggantikan daftar tipe kamar; menonjolkan keunggulan fasilitas utama tamu.
   * Grid **3 kolom** di Desktop (`lg:grid-cols-3`), **2 kolom** di Tablet/Mobile (`grid-cols-2`), *gap* kelipatan 8px (`gap-4 md:gap-6`).
   * Styling kartu transparan halus: `bg-white/[0.08] border border-[#F2F0EF]/[0.18] rounded-[12px] p-6`, ikon garis tipis warna `#F2F0EF`, judul `#FFFFFF`, deskripsi `text-[#F2F0EF]/85`.
   * Wajib memuat 6 fasilitas inti (terlokalisasi `ID | EN`):
     1. Kamar Mandi Air Panas (*Hot Water Showers*)
     2. Kopi & Teh Gratis (*Free Coffee & Tea*)
     3. Loker Keamanan Pribadi (*Personal Security Lockers*)
     4. AC & Ruang Nyaman (*Air Conditioning & Comfort*)
     5. Wi-Fi Cepat (*Fast Wi-Fi*)
     6. Stopkontak & Lampu Baca (*Power Outlet & Reading Light*)
   * Gunakan `x-reveal` dengan *staggered delay* (`80ms–100ms` per kartu).
   * **Verifikasi keras:** Tidak ada tombol `#733E24` langsung menempel di atas latar `#245F73`.

#### Checkpoint & Verifikasi Tahap 3:
* [x] Cocokkan *spacing*, proporsi kolom, ukuran font, dan *border-radius* terhadap Figma (via Figma MCP) pada *viewport* Desktop (`1440px`/`1280px`), Tablet (`768px`), dan Mobile (`375px`).
* [x] Verifikasi hanya ada 1 `<h1>` di seluruh dokumen dan gambar Hero tidak memiliki `loading="lazy"`.
* [x] Uji kontras teks di atas `#245F73` (minimal 4.5:1) dan kelancaran scroll-reveal.

---

### Tahap 4: Pembangunan Section Batch 2 — Rooftop Area, Galeri Foto & Review Pelanggan (Langsung Responsif)

**Tujuan:** Membangun 3 *section* tengah yang memperkuat daya tarik visual dan *social proof* dengan ritme latar `#F2F0EF → #E8E3DC → #F2F0EF`.

#### Langkah Detail:
1. **Section 4 — Rooftop Area (`#rooftop`, `sections/rooftop.blade.php`, Latar `#F2F0EF`):**
   * Layout 2 kolom asimetris sesuai Figma: foto besar suasana *rooftop* (dilengkapi `x-reveal` *subtle scale* `scale(1.03) → scale(1)` dalam `overflow-hidden`) berdampingan dengan narasi singkat tentang bersantai sore/*sunset*, membaca buku, atau menikmati kopi/teh setelah menjelajah Nusa Penida.
2. **Section 5 — Galeri Foto (`#gallery`, `sections/gallery.blade.php`, Latar `#E8E3DC`):**
   * Tidak ditampilkan di Navbar (tetap memiliki `id="gallery"` untuk tautan Footer).
   * Bento Grid atau Masonry Grid rapi berisi 4–6 foto `.webp` terpilih (`rounded-[12px]`–`rounded-[16px]`, tanpa teks menumpuk, `loading="lazy"`, dimensi eksplisit).
   * Efek hover pada tiap thumbnail: gambar `scale(1.04)` (`duration-500`), *overlay* gelap super tipis `bg-black/15`, ikon expand minimalis.
   * Integrasikan tiap item dengan komponen `x-lightbox` (meneruskan indeks gambar, daftar gambar, serta `alt` terlokalisasi).
3. **Section 6 — Review Pelanggan (`#reviews`, `sections/reviews.blade.php`, Latar `#F2F0EF`):**
   * Tidak ditampilkan di Navbar (tetap memiliki `id="reviews"` untuk tautan Footer).
   * **Header Section:** Ringkasan skor gabungan (misal: `★ 4.8 / 5` dari ulasan Google, Booking.com & Hostelworld) sejajar dengan tombol panah lingkaran `Prev` / `Next`.
   * **Slider Manual (`x-review-slider`):** Render penuh oleh Blade dari `lang/{locale}/reviews.php` (6–9 kartu, kelipatan 3, distribusi merata 3 platform):
     * Atas kartu: bintang rating + *badge* sumber minimalis (`Google`, `Booking.com`, `Hostelworld`).
     * Tengah kartu: kutipan 2–3 kalimat (±140–220 karakter) dengan tinggi seragam (`flex flex-col justify-between h-full`).
     * Bawah kartu: nama tamu + asal negara (`Hannah K. • Germany`).
     * Hover kartu: elevasi shadow halus + penegasan border (`duration-300 ease-out`).
   * **Footer Section:** Tautan teks halus menuju halaman ulasan eksternal resmi (*"Lihat semua ulasan di Google, Booking.com & Hostelworld →"*).

#### Checkpoint & Verifikasi Tahap 4:
* [ ] Uji membuka & menutup *lightbox* via 3 cara (`X`, klik luar gambar, `Esc`), navigasi panah kiri/kanan, *swipe* mobile, serta *scroll lock* body.
* [ ] Uji *manual slider* ulasan: *peek* kartu terlihat di Desktop (3+1), Tablet (2+1), dan Mobile (1+1), `scroll-snap` mulus, tidak ada *auto-slide*, tombol `Prev`/`Next` otomatis *disabled* di ujung.
* [x] Uji toggle `ID | EN` memastikan seluruh ulasan tamu dan label platform berubah bahasa secara natural tanpa reload/fetch JS.

---

### Tahap 5: Pembangunan Section Batch 3 — Lokasi, FAQ, Cara Pemesanan & Footer (Langsung Responsif)

**Tujuan:** Menuntaskan alur informasi, corong konversi `#reservasi`, dan penutup simetris halaman dengan ritme latar `#E8E3DC → #F2F0EF → #E8E3DC → #245F73`.

#### Langkah Detail:
1. **Section 7 — Lokasi & Sekitar (`#location`, `sections/location.blade.php`, Latar `#E8E3DC`):**
   * Layout 2 kolom:
     * Kiri: Embed Google Maps dalam container `rounded-[12px]`–`rounded-[16px]`, `loading="lazy"`, `referrerpolicy="no-referrer-when-downgrade"`, dan `title` deskriptif untuk aksesibilitas.
     * Kanan: Alamat singkat Nusa Penida + daftar jarak tempuh ke titik penting (pelabuhan, kafe, minimarket, pantai) yang ditulis faktual dan natural.
2. **Section 8 — FAQ & Aturan Hostel (`#faq`, `sections/faq.blade.php`, Latar `#F2F0EF`):**
   * Layout 2 kolom: Kiri judul *section* + keterangan singkat; Kanan daftar `x-accordion`.
   * Wajib mencakup topik: jam *check-in/check-out*, penitipan tas, ketersediaan handuk/air panas/loker, aturan hostel (*quiet hours*, area merokok), dan cara pemesanan.
   * **Standar Copywriting GEO (*Answer-First*):** Jawaban lugas, faktual, langsung menjawab inti pertanyaan di kalimat pertama, dan menyebut entitas lokasi (*Nusa Penida, Bali*) secara natural.
3. **Section 9 — Cara Pemesanan (`#reservasi`, `sections/reservation.blade.php`, Latar `#E8E3DC`):**
   * Titik tujuan tunggal dari seluruh tombol `Pesan Sekarang` / `Book Now`.
   * Judul (*"Pilih Cara Pemesanan"* / *"Choose How to Book"*) + **3 kartu putih `#FFFFFF` sejajar** (`grid-cols-1 md:grid-cols-3 gap-6`, *staggered reveal*, `flex flex-col justify-between`):
     1. **WhatsApp Direct:** Deskripsi singkat + tombol `x-button` (`Chat via WhatsApp →`, buka tab baru `target="_blank" rel="noopener noreferrer"`).
     2. **Booking.com:** Deskripsi singkat + tombol `x-button` (`Pesan di Booking.com →`, `target="_blank" rel="noopener noreferrer"`).
     3. **Hostelworld:** Deskripsi singkat + tombol `x-button` (`Pesan di Hostelworld →`, `target="_blank" rel="noopener noreferrer"`).
   * Seluruh 3 tombol wajib memakai warna konsisten `#733E24` (teks `#FFFFFF`).
4. **Section 10 — Footer (`sections/footer.blade.php`, Latar Penuh `#245F73` — Blok Biru #2):**
   * Teks utama `#F2F0EF`, teks sekunder `text-[#F2F0EF]/85`, *divider* tipis `border-[#F2F0EF]/20`.
   * Memuat: Logo versi terang, alamat lengkap + tautan Google Maps, jam operasional resepsionis, media sosial (Instagram), *quick links* ke seluruh bagian halaman (**termasuk `#gallery` dan `#reviews`**), *language switcher* (`ID | EN`), dan *copyright*.
   * **Verifikasi keras:** Tidak ada tombol `#733E24` langsung menempel di atas latar `#245F73`.

#### Checkpoint & Verifikasi Tahap 5:
* [ ] Klik setiap tombol `Pesan Sekarang` / `Book Now` (Navbar desktop, Navbar mobile, dan Hero) → *smooth scroll* mendarat presisi di `#reservasi` tanpa terpotong *sticky navbar*.
* [x] Pastikan tidak ada 2 *section* bersebelahan yang memiliki warna latar sama dari atas hingga Footer.
* [x] Periksa semua tautan eksternal (`WhatsApp`, `Booking.com`, `Hostelworld`, `Instagram`, `Google Maps`) menggunakan `target="_blank" rel="noopener noreferrer"`.

---

### Tahap 6: Implementasi SEO, GEO (*Generative Engine Optimization*), Pengujian & Final QA

**Tujuan:** Memaksimalkan keterbacaan mesin pencari tradisional maupun AI Search (Google AI Overviews, ChatGPT Search, Perplexity), memverifikasi performa & aksesibilitas, serta melengkapi *automated tests*.

#### Langkah Detail:
1. **Technical SEO & Multi-Bahasa Metadata:**
   * Lengkapi *dynamic meta tags* per locale (`ID` & `EN`) di `layouts/app.blade.php`: `<title>`, `<meta name="description">`, `<link rel="canonical">`, `<link rel="alternate" hreflang="id" ...>`, `hreflang="en"`, `hreflang="x-default"`, Open Graph (`og:title`, `og:description`, `og:image`, `og:url`, `og:locale`), dan Twitter Card (`summary_large_image`).
   * Buat rute/generator `sitemap.xml` otomatis (mencakup `/id` dan `/en` lengkap dengan elemen `xhtml:link` `hreflang`).
   * Perbarui `public/robots.txt` agar bersih, mengizinkan *crawling* normal, dan mencantumkan direktif `Sitemap:`.
2. **GEO (*Generative Engine Optimization*):**
   * Bangun kelas/view *presenter* JSON-LD yang menyuntikkan `<script type="application/ld+json">` valid pada halaman (mengambil data dari `config/hostel.php` dan `lang/{locale}/`):
     * **`Hostel` / `LodgingBusiness`:** `name`, `description`, `url`, `image`, `address` (Nusa Penida, Bali), `geo` (`GeoCoordinates` latitude/longitude), `amenityFeature` (*Hot Water Shower*, *Free Towel*, *Rooftop Lounge*, *High-Speed Wi-Fi*, *Personal Locker*, *Air Conditioning*), `sameAs` (Instagram, Booking.com, Hostelworld, Google Maps).
     * **`AggregateRating` & `Review`:** Skor gabungan, jumlah ulasan, serta seluruh item ulasan terkurasi sesuai bahasa aktif.
     * **`FAQPage`:** Seluruh pasangan pertanyaan dan jawaban dari *section* FAQ secara otomatis tersinkronisasi.
   * Buat **`public/llms.txt`** dalam format Markdown terstruktur berisi: ringkasan profil hostel, lokasi Nusa Penida, daftar fasilitas utama, kebijakan singkat (*check-in/out*, *quiet hours*), dan 3 tautan reservasi resmi (WhatsApp, Booking.com, Hostelworld).
3. **Automated Feature Tests (Pest) & Formatting (Pint):**
   * Buat/lengkapi *feature tests* di `tests/Feature/` untuk memverifikasi:
     * Halaman `/id` dan `/en` memuat seluruh 10 *section* beserta anchor (`#home`, `#about`, `#facilities`, `#rooftop`, `#gallery`, `#reviews`, `#location`, `#faq`, `#reservasi`).
     * Hanya terdapat tepat satu `<h1>`, semua tag `hreflang` dan `canonical` benar.
     * Blok JSON-LD (`Hostel`, `AggregateRating`, `Review`, `FAQPage`) valid saat di-`json_decode()`.
     * Rute `/sitemap.xml` mengembalikan XML valid (HTTP `200`, `application/xml`), `robots.txt` dan `/llms.txt` dapat diakses.
     * Tidak ada teks/formulir *direct booking* dan semua ulasan terlokalisasi tampil sesuai locale.
   * Jalankan `php artisan test --compact` dan `vendor/bin/pint --dirty --format agent`.
4. **Build Produksi, Audit Lighthouse & Cross-Browser QA:**
   * Jalankan `npm run build` untuk memastikan aset produksi ter-minify dan manifest Vite valid.
   * Audit Google Lighthouse / PageSpeed Insights pada mode Mobile & Desktop dengan target minimal:
     * **Performance:** `>= 90` (cek LCP gambar Hero `.webp` + `fetchpriority="high"`, CLS `0`, font preload).
     * **Accessibility:** `>= 95` (kontras WCAG AA, ARIA, navigasi *keyboard*, *touch target* `>= 44x44px`).
     * **Best Practices:** `>= 95`.
     * **SEO:** `100`.
   * Validasi JSON-LD melalui Google Rich Results Test / Schema Validator tanpa *error*.
   * Uji lintas browser (Chrome, Safari, Firefox) dan perangkat asli (iOS & Android) untuk kelancaran *scroll-reveal*, *lightbox*, *swipe* ulasan, dan *smooth scroll*.

---

### Tahap 7: Peningkatan AI Visibility Batch 1 — Schema `LocalBusiness`, Kontak *Machine-Readable*, Halaman Legal & Discovery Files

**Tujuan:** Menutup temuan audit AI Visibility Hostinger (skor awal `66/100` pada `https://themoonhostelpenida.com/`) pada aspek data terstruktur, keterbacaan kontak, halaman legal ringan, serta standar `robots.txt` dan `llms.txt` **tanpa merusak tampilan visual, animasi, atau pengalaman *one-page* yang sudah jadi**.

> **Batasan Ketat Tahap 7 & 8:**
> * **DILARANG** merusak layout *one-page*, ritme warna 60-30-10, animasi, atau corong konversi `#reservasi`.
> * **DILARANG** membuat `/.well-known/mcp/server-card.json` fiktif kecuali diminta terpisah, karena website tidak menyediakan server MCP aktif.

#### Langkah Detail:
1. **Lengkapi Konfigurasi Kontak & JSON-LD Schema (`LocalBusiness` + Kontak):**
   * Tambahkan metadata kontak terpusat di `config/hostel.php`: `telephone` (format internasional, mis. `+62...`), `email` resmi hostel, dan `price_range` (mis. `$` atau rentang realistis) agar seluruh Blade, JSON-LD, dan output Markdown mengambil dari satu sumber kebenaran.
   * Perbarui `App\Support\HostelStructuredData::lodgingSchema()` (`app/Support/HostelStructuredData.php`):
     * Ubah `"@type"` menjadi `['Hostel', 'LodgingBusiness', 'LocalBusiness']`.
     * Pastikan seluruh field wajib tersedia dan terisi valid: `name`, `description`, `url`, `image`, `telephone`, `email`, `priceRange`, `address` (`PostalAddress`), `geo` (`GeoCoordinates`), `sameAs` (Booking.com, Hostelworld, Google Maps, Instagram), `aggregateRating`, dan `review`.
   * Pastikan rendering `<script type="application/ld+json">` di `resources/views/home.blade.php` tetap memakai `json_encode` dengan flag aman XSS (`JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE`).
2. **Tambahkan Tautan Kontak *Machine-Readable* (`tel:` & `mailto:`):**
   * Tambahkan tautan `<a href="tel:...">` dan `<a href="mailto:...">` yang jelas pada `resources/views/sections/footer.blade.php` (selain tombol WhatsApp di `#reservasi`) agar mudah diekstrak oleh *crawler* dan agen AI.
   * Pertahankan kontras WCAG di atas `#245F73` (`text-bg-primary/85 hover:text-white`), *focus-visible ring*, serta target sentuh minimal `44x44px`.
3. **Bangun Halaman Legal Ringan (`/terms` & `/privacy`) + Tautan Footer:**
   * Pertahankan halaman utama sebagai *one-page experience*; tambahkan 2 halaman statis ringan yang 100% selaras dengan `design.md` (memakai `layouts/app.blade.php`, `x-navbar`, dan `sections/footer.blade.php` yang konsisten, serta mendukung lokalisasi `ID | EN`):
     * **`/terms` (dan `/{locale}/terms`):** Syarat, Ketentuan, & Aturan Hostel (*check-in/out*, jam tenang, penitipan barang, kebijakan umum).
     * **`/privacy` (dan `/{locale}/privacy`):** Kebijakan Privasi singkat untuk website informasional tanpa penyimpanan data tamu (*no direct booking form / no guest database*, penjelasan penggunaan `localStorage` untuk preferensi bahasa dan tautan keluar ke WhatsApp/Booking.com/Hostelworld).
   * Buat controller khusus (mis. `App\Http\Controllers\LegalPageController` via `php artisan make:controller LegalPageController --no-interaction`), view Blade (`resources/views/pages/terms.blade.php`, `resources/views/pages/privacy.blade.php`), dan terjemahan `ID | EN` (`lang/id/legal.php`, `lang/en/legal.php` atau di `lang/{locale}.json`).
   * Pastikan `x-navbar` (`resources/views/components/navbar.blade.php`) dan `sections/footer.blade.php` menautkan anchor (`#home`, `#about`, `#facilities`, `#faq`, `#reservasi`, dll.) kembali ke `route('home', ['locale' => $locale])` saat sedang berada di `/terms` atau `/privacy`, dan *language switcher* berpindah ke halaman yang sama pada bahasa tujuan.
   * Pastikan di Footer tersedia tautan teks yang jelas ke:
     * `#about` (`About` / `Tentang Kami`),
     * `#reservasi` (`Contact` / `Kontak & Reservasi`),
     * `/terms` (`Terms & House Rules` / `Syarat & Aturan Hostel`),
     * `/privacy` (`Privacy Policy` / `Kebijakan Privasi`).
   * Perbarui `SitemapController` / `resources/views/sitemap.blade.php` agar menyertakan `/terms` dan `/privacy` (beserta alternatif `hreflang`).
4. **Perbarui `public/robots.txt` dengan Direktif `Content-Signal`:**
   * Tambahkan direktif `Content-Signal: search=yes, ai-input=yes, ai-train=no`.
   * Pastikan `User-agent: *`, `Allow: /`, `Disallow: /up`, dan `Sitemap: https://themoonhostelpenida.com/sitemap.xml` valid tanpa URL `localhost`.
5. **Rapikan `public/llms.txt` Sesuai Standar Resmi:**
   * Terapkan struktur baku `llms.txt`:
     * Baris 1: `# The Moon Hostel Nusa Penida`
     * Baris 2: `> Ringkasan singkat dan padat tentang hostel, lokasi di Batununggul Nusa Penida, fasilitas utama, dan cara reservasi.`
     * Bagian `##` dengan daftar tautan Markdown lengkap (`- [Judul](URL): deskripsi`) ke halaman utama (`https://themoonhostelpenida.com/`), bagian About (`#about`), Facilities (`#facilities`), Reviews (`#reviews`), FAQ (`#faq`), Reservasi (`#reservasi`), `/terms`, `/privacy`, serta tautan booking resmi (WhatsApp, Booking.com, Hostelworld, Google Maps, Instagram).

#### Checkpoint & Verifikasi Tahap 7:
* [x] JSON-LD pada `/` dan `/{locale}` memuat `"@type": ["Hostel", "LodgingBusiness", "LocalBusiness"]`, `telephone`, `email`, `priceRange`, `address`, `geo`, `sameAs`, `aggregateRating`, dan `review`, serta lolos `json_decode()`.
* [x] Footer menampilkan tautan `tel:`, `mailto:`, `#about`, `#reservasi` (Contact), `/terms`, dan `/privacy` tanpa melanggar kontras `#245F73` maupun *touch target* `44x44px`.
* [x] Rute `/terms`, `/privacy`, `/{locale}/terms`, dan `/{locale}/privacy` merespons HTTP `200`, responsif (Desktop/Tablet/Mobile), mendukung `ID | EN`, dan navigasi kembali ke section homepage berfungsi mulus *(struktur grid & HTTP 200 teruji Pest; cek visual browser opsional)*.
* [x] `public/robots.txt` memuat `Content-Signal: search=yes, ai-input=yes, ai-train=no` + `Sitemap:` valid; `public/llms.txt` mengikuti format baku `#` + `>` + daftar `- [Judul](URL): deskripsi`.
* [x] Jalankan `php artisan test --compact`, `vendor/bin/pint --dirty --format agent`, dan `npm run build` (jika ada perubahan Blade/CSS) *(70 test Pest / 710 assertions lulus, Pint bersih, dan `npm run build` sukses)*.

---

### Tahap 8: Peningkatan AI Visibility Batch 2 — Content Negotiation `Accept: text/markdown`, RFC 8288 `Link` Header & Verifikasi Menyeluruh

**Tujuan:** Memungkinkan agen AI dan *crawler* modern mengambil representasi Markdown bersih langsung dari homepage melalui *content negotiation* dan *discovery header* RFC 8288 tanpa mengganggu cache server (LiteSpeed/Hostinger) maupun pengalaman browser pengunjung biasa.

#### Langkah Detail:
1. **Implementasi Content Negotiation `Accept: text/markdown` pada Homepage:**
   * Buat kelas renderer khusus `App\Support\HostelMarkdownRenderer` (via `php artisan make:class Support/HostelMarkdownRenderer --no-interaction`) yang menyusun dokumen Markdown bersih, terstruktur, dan lengkap dari sumber data yang sama (`config/hostel.php`, `lang/{locale}.json`, `lang/{locale}/hostel.php`, `lang/{locale}/reviews.php`), mencakup:
     * Profil & tentang hostel,
     * Daftar fasilitas utama & rooftop,
     * Lokasi, alamat lengkap, koordinat & jarak titik penting,
     * Rating agregat & ulasan tamu terkurasi,
     * FAQ & aturan hostel,
     * Kontak *machine-readable* (`tel:`, `mailto:`, WhatsApp),
     * Tautan reservasi resmi (WhatsApp Direct, Booking.com, Hostelworld) dan halaman `/terms` & `/privacy`.
   * Di `App\Http\Controllers\HomeController` (untuk rute `/` dan `/{locale}`), implementasikan pengecekan header `Accept` yang akurat (mempertimbangkan urutan & *quality factor* `q`):
     * Kembalikan Markdown **hanya** jika request secara eksplisit meminta `text/markdown` dengan prioritas lebih tinggi daripada `text/html` (mis. `Accept: text/markdown` atau `Accept: text/markdown;q=1.0, text/html;q=0.8`).
     * **Pastikan tidak pernah terpicu** oleh browser standar yang mengirim `Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8`, `Accept: */*`, atau tanpa header `Accept`.
   * Set header wajib pada response Markdown:
     * `Content-Type: text/markdown; charset=utf-8`
     * `Vary: Accept`
   * Set header wajib pada response HTML normal di homepage (`/` dan `/{locale}`):
     * `Vary: Accept` (penting agar LiteSpeed/Hostinger cache memisahkan versi HTML dan Markdown).
2. **Tambahkan RFC 8288 `Link` Response Header pada Homepage:**
   * Tambahkan response header berikut pada halaman utama (via `HomeController` atau `App\Http\Middleware\SecurityHeaders` khusus rute `root` dan `home`):
     ```http
     Link: </llms.txt>; rel="describedby"; type="text/markdown", </>; rel="alternate"; type="text/markdown"
     ```
   * Pastikan header `Link` dan `Vary: Accept` tetap kompatibel dengan seluruh header keamanan eksisting di `SecurityHeaders.php`.
3. **Automated Feature Tests (Pest) & Formatting (Pint):**
   * Buat/lengkapi *feature tests* Pest (mis. `AiVisibilityTest` via `php artisan make:test --pest AiVisibilityTest --no-interaction`) untuk memverifikasi:
     * JSON-LD memiliki `"@type"` `["Hostel", "LodgingBusiness", "LocalBusiness"]`, `telephone`, `email`, `priceRange`, `sameAs`, `aggregateRating`, dan `review`.
     * Footer memuat `tel:`, `mailto:`, `#about`, `#reservasi`, `/terms`, dan `/privacy`.
     * Rute `/terms`, `/privacy`, `/id/terms`, `/en/terms`, `/id/privacy`, `/en/privacy` mengembalikan HTTP `200` dengan konten terlokalisasi.
     * `public/robots.txt` memuat `Content-Signal: search=yes, ai-input=yes, ai-train=no` dan `Sitemap:`.
     * `public/llms.txt` diawali `# The Moon Hostel Nusa Penida`, ringkasan `>`, serta tautan Markdown lengkap.
     * Homepage dengan `Accept: text/markdown` mengembalikan HTTP `200`, `Content-Type: text/markdown; charset=utf-8`, `Vary: Accept`, dan isi Markdown lengkap.
     * Homepage dengan `Accept: text/html,application/xhtml+xml,*/*;q=0.8` tetap mengembalikan HTML (`text/html`), menyertakan `Vary: Accept`, dan header `Link` RFC 8288.
     * Endpoint fiktif `/.well-known/mcp/server-card.json` tidak dibuat (mengembalikan `404`).
   * Jalankan `php artisan test --compact` dan `vendor/bin/pint --dirty --format agent`.
4. **Verifikasi `curl` Lokal & Pelaporan Hasil:**
   * Jalankan verifikasi `curl` terhadap server lokal dan laporkan daftar file yang diubah/ditambahkan beserta hasil cek untuk:
     * `curl -I http://localhost:8000/` (cek header `Link` dan `Vary: Accept`),
     * `curl -H "Accept: text/markdown" http://localhost:8000/` (cek `Content-Type: text/markdown; charset=utf-8` & output Markdown),
     * `curl -i http://localhost:8000/llms.txt`,
     * `curl -i http://localhost:8000/robots.txt`,
     * `curl -I http://localhost:8000/terms` dan `curl -I http://localhost:8000/privacy`.

#### Checkpoint & Verifikasi Tahap 8:
* [x] Browser normal (`Accept: text/html,application/xhtml+xml,*/*`) selalu menerima HTML utuh + `Vary: Accept` + header `Link` RFC 8288 tanpa regresi visual/animasi.
* [x] Request `Accept: text/markdown` pada `/` dan `/{locale}` mengembalikan Markdown terstruktur dengan `Content-Type: text/markdown; charset=utf-8` dan `Vary: Accept`.
* [x] Tidak ada file `/.well-known/mcp/server-card.json` fiktif di proyek.
* [x] Seluruh test Pest hijau (`php artisan test --compact`: 79 passed, 803 assertions), Pint bersih, dan seluruh perintah `curl` lokal lulus verifikasi.

---

### Tahap 9: Peningkatan AI Visibility 86 → 90+ (Batch 1) — Halaman `/about` & `/contact`, Tautan Navbar/Footer, `sitemap.xml` & `llms.txt`

**Tujuan:** Mengangkat skor Hostinger AI Visibility dari **86/100** menjadi **90+/100** dengan menyediakan halaman entitas bisnis `/about` dan `/contact` (bilingual `ID | EN`) yang ditautkan dari Footer, memperkokoh tautan *anchor* Navbar lintas halaman, serta menyinkronkan `sitemap.xml` dan `public/llms.txt` **tanpa mengubah pengalaman utama *one-page* maupun animasi yang sudah live**.

> **Batasan Ketat Tahap 9 & 10:**
> * **Pengalaman Utama Tetap *One-Page*:** Navbar di Homepage tetap *smooth scroll* ke `#about`, `#facilities`, `#faq`, `#reservasi` tanpa *page reload*.
> * **Tanpa MCP Fiktif:** **DILARANG** membuat `/.well-known/mcp/server-card.json` palsu pada tahap ini; fokus pada `/about`, `/contact`, tautan lintas halaman, dan audit *render error* homepage.

#### Langkah Detail:
1. **Bangun Halaman Statis `/about` & `/contact` (Bilingual `ID | EN`):**
   * Daftarkan rute publik di `routes/web.php` (melewati middleware `throttle:public-web` & `locale`):
     * `/about` (`about.root`) dan `/{locale}/about` (`about`, `whereIn('locale', ['id', 'en'])`).
     * `/contact` (`contact.root`) dan `/{locale}/contact` (`contact`, `whereIn('locale', ['id', 'en'])`).
   * Buat controller khusus (mis. `App\Http\Controllers\InfoPageController` via `php artisan make:controller InfoPageController --no-interaction`) beserta kamus terjemahan (`lang/id/pages.php` & `lang/en/pages.php` atau integrasi ke kamus yang ada) dan view Blade (`resources/views/pages/about.blade.php` & `resources/views/pages/contact.blade.php`) yang mewarisi `layouts/app.blade.php` serta 100% mengikuti palet warna 60-30-10 & tipografi `design.md`:
     * **`/about`:** Cerita singkat dan karakter hangat **The Moon Hostel** di Nusa Penida, *highlight* keunggulan utama (kebersihan, kamar mandi air panas, handuk bersih gratis, loker, AC, Wi-Fi cepat, *rooftop lounge*), lokasi strategis di Batununggul, 1 tombol CTA `x-button` (`Pesan Sekarang` / `Book Now` → `/#reservasi` / `/{locale}#reservasi`), serta metadata SEO lengkap (`<title>`, `meta description`, `canonical`, `hreflang`).
     * **`/contact`:** Alamat lengkap & jam operasional resepsionis, tautan kontak *machine-readable* `tel:` dan `mailto:` yang jelas dan dapat diklik, 3 kartu jalur reservasi/komunikasi sejajar (**WhatsApp**, **Booking.com**, **Hostelworld**) dengan tombol `#733E24` dan `target="_blank" rel="noopener noreferrer"`, *embed* Google Maps (`loading="lazy"`), serta metadata SEO lengkap (`<title>`, `meta description`, `canonical`, `hreflang`).
   * Perbarui `resolveSafeLocaleUrl()` dan listener `popstate` di `resources/js/app.js` agar mendukung rute `/(id|en)/(about|contact|terms|privacy)` sehingga toggle bahasa `ID | EN` berfungsi mulus pada `/about` dan `/contact`.
2. **Penyesuaian Tautan Navbar & Footer (Lintas Halaman Aman):**
   * **Navbar (`resources/views/components/navbar.blade.php` & `resources/js/app.js`):**
     * Gunakan *prefix* path pada tautan *anchor* Navbar (`/#about`, `/#facilities`, `/#faq`, `/#reservasi`, atau `/{locale}#...` sesuai locale aktif agar pilihan bahasa terjaga).
     * Perbarui handler klik tautan *anchor* di `resources/js/app.js` agar tautan same-page dengan *prefix* path (mis. `/#about` saat berada di `/`, atau `/id#about` saat berada di `/id`) tetap melakukan *smooth scroll* tanpa *reload*, sedangkan saat diklik dari `/about`, `/contact`, `/terms`, atau `/privacy` otomatis menavigasi ke *section* yang tepat di Homepage.
   * **Footer (`resources/views/sections/footer.blade.php`):**
     * Kelompokkan tautan informasional & legal secara eksplisit dan rapi di Footer:
       * **About Us** → `/about` (terlokalisasi)
       * **Contact** → `/contact` (terlokalisasi)
       * **Terms & House Rules** → `/terms` (terlokalisasi)
       * **Privacy Policy** → `/privacy` (terlokalisasi)
     * *(Opsional & natural)* Tambahkan tautan teks halus *"Selengkapnya tentang kami →"* / *"More about us →"* di bagian bawah `resources/views/sections/about.blade.php` menuju `/about`.
3. **Perbarui `sitemap.xml`, `public/llms.txt` & Markdown Renderer:**
   * Perbarui `resources/views/sitemap.blade.php` untuk mendaftarkan rute `about` dan `contact` (beserta `home`, `terms`, `privacy` dengan alternatif `hreflang` `id`, `en`, dan `x-default`).
   * Perbarui `public/llms.txt` (dan `App\Support\HostelMarkdownRenderer`) untuk menyertakan tautan Markdown `/about` dan `/contact`:
     * `- [About Us](https://themoonhostelpenida.com/about): Story, atmosphere, and core amenities of The Moon Hostel in Nusa Penida.`
     * `- [Contact](https://themoonhostelpenida.com/contact): Address, phone, email, map, and booking channels (WhatsApp, Booking.com, Hostelworld).`

#### Checkpoint & Verifikasi Tahap 9:
* [x] Rute `/about`, `/contact`, `/id/about`, `/en/about`, `/id/contact`, dan `/en/contact` merespons HTTP `200 OK` dengan metadata `canonical` & `hreflang` tepat, desain selaras `design.md`, dan toggle `ID | EN` bekerja mulus *(HTTP 200, metadata, & JS `app.js` teruji Pest + build Vite; uji klik interaktif di browser dilakukan/divalidasi di Tahap 10)*.
* [x] Klik menu Navbar di Homepage tetap *smooth scroll* tanpa *reload*, dan klik dari `/about`, `/contact`, `/terms`, atau `/privacy` mendarat tepat ke *section* di Homepage *(tautan prefix path & interceptor `app.js` terverifikasi)*.
* [x] Footer menampilkan link eksplisit ke `/about`, `/contact`, `/terms`, dan `/privacy`; halaman `/contact` memuat tautan `tel:` dan `mailto:` valid, 3 tombol CTA `#733E24`, serta *embed* Google Maps `loading="lazy"`.
* [x] `sitemap.xml` dan `public/llms.txt` sudah memuat URL `/about` dan `/contact`.

---

### Tahap 10: Peningkatan AI Visibility 86 → 90+ (Batch 2) — Audit Render Homepage, Pengujian Pest & Verifikasi Deploy Hostinger

**Tujuan:** Mengeliminasi penyebab pesan `(the rendered homepage returned an error)` pada *headless browser* Hostinger, memastikan seluruh automated test & kualitas kode lulus, serta memverifikasi endpoint sebelum dan sesudah *deploy* + *cache purge*.

#### Langkah Detail:
1. **Audit 3 Sumber Potensial `(the rendered homepage returned an error)`:**
   * **Negosiasi Header `Accept: text/markdown` (`HomeController.php`):** Verifikasi ulang bahwa Markdown hanya dikembalikan ketika `text/markdown` eksplisit memiliki prioritas lebih tinggi daripada `text/html` (tidak pernah terpicu `Accept: */*`, empty `Accept`, atau browser header standar), dan `Vary: Accept` selalu dikirim pada HTML maupun Markdown.
   * **Rate Limiting Publik (`AppServiceProvider.php`):** Tinjau konfigurasi `throttle:public-web` agar *scanner* AI yang mengakses `/`, `/about`, `/contact`, `/terms`, `/privacy`, `/llms.txt`, `/robots.txt`, dan `/sitemap.xml` beruntun dalam waktu singkat tidak terkena `429 Too Many Requests`.
   * **Runtime JavaScript, Redirect & CSP (`SecurityHeaders.php`, `layouts/app.blade.php`, `resources/js/app.js`):**
     * Uji halaman utama pada mode Incognito / headless browser untuk memastikan tidak ada *runtime JS error* maupun pelanggaran CSP pada Alpine.js, font *self-hosted*, aset Vite, atau *embed* Google Maps.
     * Audit juga perilaku skrip redirect `localStorage` pada rute `/` dan pastikan tidak memicu error navigasi/CSP pada *headless crawler*.
2. **Automated Feature Tests (Pest), Formatting (Pint) & Build Produksi:**
   * Perbarui/lengkapi test Pest (`AiVisibilityTest`, `SeoGeoTest`, `ComponentRenderingTest`, `SectionBatchThreeTest`, `SecurityHardeningTest`) mencakup `/about`, `/contact`, toggle `ID | EN`, tautan Navbar lintas halaman, Footer, `sitemap.xml`, `llms.txt`, dan *rate limit* / header keamanan.
   * Jalankan `npm run build`, `php vendor\bin\pint --format agent app config lang routes tests`, dan `php artisan test --compact`.
3. **Verifikasi `curl` Lokal & Checklist Pasca-Deploy Hostinger:**
   * Jalankan uji `curl` lokal (dan ulangi ke domain produksi setelah *deploy*):
     ```bash
     curl -I https://themoonhostelpenida.com/about
     curl -I https://themoonhostelpenida.com/contact
     curl -I https://themoonhostelpenida.com/
     curl -H "Accept: text/markdown" https://themoonhostelpenida.com/
     ```
   * Setelah *deploy* ke Hostinger: klik **Purge All / Flush Cache** di hPanel (LiteSpeed Cache), lalu jalankan ulang pemeriksaan **AI Visibility**.
4. **Catatan Opsional Pasca-Deploy (Hanya Bila Skor Masih `< 90` & Diminta Terpisah):**
   * Apabila setelah seluruh perbaikan di atas skor Hostinger masih di bawah **90/100** (mis. 88–89) khusus karena poin **MCP Server Card**, barulah pertimbangkan menambahkan 1 *read-only MCP endpoint* ringan (~50 baris controller tanpa database) beserta `/.well-known/mcp/server-card.json` yang valid jika diminta terpisah oleh pengguna.

#### Checkpoint & Verifikasi Tahap 10:
* [ ] Audit `Accept` negotiation, `throttle:public-web`, runtime JS, dan CSP bebas error pada mode Incognito / *headless browser*.
* [ ] `npm run build` sukses, Pint bersih, dan seluruh suite test Pest hijau (`php artisan test --compact`).
* [ ] Seluruh perintah `curl` lokal lulus untuk `/`, `/about`, `/contact`, `/terms`, `/privacy`, `/llms.txt`, dan `/robots.txt`.
* [ ] Pasca-deploy Hostinger: LiteSpeed Cache sudah di-*purge* dan skor AI Visibility diuji ulang mencapai target `>= 90/100`.

---

### Tahap 11: CI/CD Laravel ke Hostinger (Batch 1) — Persiapan Server Hostinger, SSH Key & GitHub Environment (`production`)

**Tujuan:** Menyiapkan prasyarat server Hostinger, akses SSH khusus CI/CD, dan GitHub Environment `production` beserta *Secrets*/*Variables* sebelum membuat workflow GitHub Actions, dengan arsitektur **2 job terpisah** (`test` pada `push`/`pull_request` ke `main` memakai *dev dependencies*; `deploy` hanya berjalan saat `push` ke `main` setelah `test` lulus memakai `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`, `rsync` via SSH, dan *refresh* cache Laravel).

```text
Push / PR ke main
    ↓
[Job 1: test] (permissions: contents: read, timeout: 15m)
    ├── composer install (dengan dev dependencies)
    ├── npm ci && npm run build
    └── php artisan test
    ↓ (hanya jika push ke main & test lulus)
[Job 2: deploy] (environment: production, timeout: 20m)
    ├── composer install --no-dev --optimize-autoloader
    ├── npm ci && npm run build
    ├── rsync via SSH ke Hostinger (aman, tanpa menimpa .env / .htaccess / storage)
    └── php artisan optimize:clear && php artisan optimize
```

#### Langkah Detail:
1. **Persiapan di hPanel Hostinger:**
   * **Aktifkan SSH Access:** Masuk ke **hPanel → Advanced → SSH Access** dan pastikan statusnya aktif.
   * **Nonaktifkan Auto-Deployment Git Hostinger:** Jangan menjalankan dua sistem deployment otomatis secara bersamaan agar file tidak saling menimpa.
   * **Catat Detail SSH & Path Folder:**
     * Host/IP SSH
     * Username SSH (misal: `u123456789`)
     * Port SSH (default Hostinger biasanya `65002`)
     * Path absolut folder proyek (cek via SSH dengan `pwd`), biasanya `/home/USERNAME/domains/themoonhostelpenida.com/public_html`
   * **Cek Versi PHP CLI di Server:** Login ke SSH lalu jalankan `php -v` untuk memastikan versinya sesuai Laravel yang dipakai (misalnya PHP 8.4; jika default `php` lebih lama, catat lokasi binary seperti `/usr/bin/php8.4`).
   * **Pastikan `.env` Produksi Sudah Ada di Server:** File `.env` **tidak boleh** di-commit ke GitHub. Buat dan kelola langsung di server dengan `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL=https://themoonhostelpenida.com`.
2. **Buat SSH Key Khusus CI/CD:**
   * Buat pasangan SSH key baru di komputer lokal (kosongkan *passphrase* agar dapat dipakai runner otomatis):
     ```bash
     ssh-keygen -t ed25519 -C "github-actions-themoonhostel" -f ~/.ssh/hostinger_ci
     ```
   * **Public Key (`~/.ssh/hostinger_ci.pub`):** Salin isinya dan tambahkan di **hPanel → SSH Access → Add SSH Key** (atau tempel ke `~/.ssh/authorized_keys` di server).
   * **Uji Koneksi dari Lokal:**
     ```bash
     ssh -i ~/.ssh/hostinger_ci -p 65002 USERNAME@HOSTINGER_HOST "which rsync && php -v"
     ```
     Pastikan koneksi berhasil tanpa password dan `rsync` tersedia.
   * **Private Key (`~/.ssh/hostinger_ci`):** Simpan untuk dimasukkan ke GitHub Secrets pada langkah berikutnya (**jangan pernah** commit file ini ke Git).
3. **Konfigurasi Environment, Secrets, dan Variables di GitHub:**
   * Buka repositori GitHub → **Settings → Environments → New environment** → beri nama **`production`** (opsional: aktifkan *Required reviewers* jika ingin persetujuan manual sebelum deploy).
   * Di dalam environment **`production`**, tambahkan:
     * **Environment Secrets (Data Sensitif):**
       * `HOSTINGER_SSH_KEY`: Isi lengkap private key `~/.ssh/hostinger_ci` (termasuk header & footer `BEGIN/END`).
     * **Environment Variables (Konfigurasi Non-Sensitif):**
       * `HOSTINGER_SSH_HOST`: IP atau Host SSH dari Hostinger.
       * `HOSTINGER_SSH_USER`: Username SSH Hostinger (misal: `u123456789`).
       * `HOSTINGER_SSH_PORT`: `65002`.
       * `HOSTINGER_DEPLOY_PATH`: `/home/u123456789/domains/themoonhostelpenida.com/public_html` *(tanpa `/` di akhir)*.
       * `HOSTINGER_PHP_BIN`: `php` *(atau `/usr/bin/php8.4` jika default CLI berbeda)*.

#### Checkpoint & Verifikasi Tahap 11:
* [x] SSH Access aktif di hPanel Hostinger dan Auto-Deployment Git bawaan Hostinger sudah dinonaktifkan.
* [x] File `.env` produksi sudah terpasang di server (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://themoonhostelpenida.com`).
* [x] Uji koneksi `ssh -i ~/.ssh/hostinger_ci -p 65002 USERNAME@HOSTINGER_HOST "which rsync && php -v"` berhasil tanpa password dan `rsync` tersedia.
* [x] Environment `production` di GitHub sudah memiliki secret `HOSTINGER_SSH_KEY` serta seluruh variables (`HOSTINGER_SSH_HOST`, `HOSTINGER_SSH_USER`, `HOSTINGER_SSH_PORT`, `HOSTINGER_DEPLOY_PATH`, `HOSTINGER_PHP_BIN`).

---

### Tahap 12: CI/CD Laravel ke Hostinger (Batch 2) — Audit `.gitignore`, Commit SHA Pinning & Pembuatan `.github/workflows/deploy.yml`

**Tujuan:** Memastikan file sensitif dan dependensi lokal tidak ter-commit ke Git, melakukan *Commit SHA pinning* pada seluruh third-party Actions, dan membuat `.github/workflows/deploy.yml` berstandar *Security First*.

#### Langkah Detail:
1. **Pastikan `.gitignore` Sudah Benar:**
   * Periksa `.gitignore` di root proyek agar file lokal, rahasia, dan hasil build tidak ikut ter-commit:
     ```gitignore
     /vendor/
     /node_modules/
     /public/build/
     /public/hot
     .env
     .env.*
     !.env.example
     /storage/*.key
     ```
2. **Pinning Commit SHA untuk Third-Party Actions:**
   * Ambil 40-char Commit SHA resmi terbaru dari masing-masing repositori resmi (`actions/checkout`, `shivammathur/setup-php`, `actions/setup-node`) dan sertakan komentar versi di sampingnya.
3. **Buat File Workflow `.github/workflows/deploy.yml`:**
   * Terapkan standar keamanan: `permissions: contents: read`, `concurrency` (`cancel-in-progress: false`), `timeout-minutes` (`15` untuk `test`, `20` untuk `deploy`), `set -euo pipefail`, dan seluruh `secrets.*`/`vars.*` diteruskan lewat blok `env:` (bukan disisipkan langsung di dalam `run:`).
   * Gunakan konfigurasi workflow berikut (ganti `<COMMIT_SHA_SETUP_PHP>` dan `<COMMIT_SHA_SETUP_NODE>` dengan 40-char SHA resmi terbaru):
     ```yaml
     name: CI/CD Laravel to Hostinger

     on:
       push:
         branches:
           - main
       pull_request:
         branches:
           - main

     permissions:
       contents: read

     # Mencegah dua proses deploy berjalan bersamaan dan memutus rsync di tengah jalan
     concurrency:
       group: ${{ github.workflow }}-${{ github.ref }}
       cancel-in-progress: false

     jobs:
       test:
         name: Run Tests & Build Check
         runs-on: ubuntu-24.04
         timeout-minutes: 15

         steps:
           - name: Checkout repository
             uses: actions/checkout@ff7abcd0c3c05ccf6adc123a8cd1fd4fb30fb493 # v5.0.0

           - name: Setup PHP
             # Ganti dengan 40-char Commit SHA resmi terbaru dari shivammathur/setup-php
             uses: shivammathur/setup-php@<COMMIT_SHA_SETUP_PHP> # v2
             with:
               php-version: '8.4'
               extensions: mbstring, xml, ctype, iconv, intl, fileinfo, bcmath
               coverage: none

           - name: Setup Node.js
             # Ganti dengan 40-char Commit SHA resmi terbaru dari actions/setup-node
             uses: actions/setup-node@<COMMIT_SHA_SETUP_NODE> # v4
             with:
               node-version: '22'
               cache: 'npm'

           - name: Prepare environment & install dependencies
             run: |
               set -euo pipefail
               cp .env.example .env
               composer install --prefer-dist --no-interaction --no-progress
               php artisan key:generate
               npm ci
               npm run build

           - name: Run Laravel tests
             run: php artisan test

       deploy:
         name: Build & Deploy to Hostinger
         runs-on: ubuntu-24.04
         needs: test
         if: github.event_name == 'push' && github.ref == 'refs/heads/main'
         environment: production
         timeout-minutes: 20

         steps:
           - name: Checkout repository
             uses: actions/checkout@ff7abcd0c3c05ccf6adc123a8cd1fd4fb30fb493 # v5.0.0

           - name: Setup PHP
             uses: shivammathur/setup-php@<COMMIT_SHA_SETUP_PHP> # v2
             with:
               php-version: '8.4'
               extensions: mbstring, xml, ctype, iconv, intl, fileinfo, bcmath
               coverage: none

           - name: Setup Node.js
             uses: actions/setup-node@<COMMIT_SHA_SETUP_NODE> # v4
             with:
               node-version: '22'
               cache: 'npm'

           - name: Build production dependencies & assets
             run: |
               set -euo pipefail
               echo "::group::Composer Install (Production)"
               composer install --no-dev --prefer-dist --no-interaction --no-progress --optimize-autoloader
               echo "::endgroup::"

               echo "::group::Vite Build (Production)"
               npm ci
               npm run build
               echo "::endgroup::"

           - name: Setup SSH key
             env:
               SSH_PRIVATE_KEY: ${{ secrets.HOSTINGER_SSH_KEY }}
               SSH_HOST: ${{ vars.HOSTINGER_SSH_HOST }}
               SSH_PORT: ${{ vars.HOSTINGER_SSH_PORT }}
             run: |
               set -euo pipefail
               mkdir -p ~/.ssh
               printf '%s\n' "$SSH_PRIVATE_KEY" > ~/.ssh/deploy_key
               chmod 600 ~/.ssh/deploy_key
               ssh-keyscan -p "$SSH_PORT" -H "$SSH_HOST" >> ~/.ssh/known_hosts

           - name: Sync files to Hostinger via rsync
             env:
               SSH_HOST: ${{ vars.HOSTINGER_SSH_HOST }}
               SSH_PORT: ${{ vars.HOSTINGER_SSH_PORT }}
               SSH_USER: ${{ vars.HOSTINGER_SSH_USER }}
               DEPLOY_PATH: ${{ vars.HOSTINGER_DEPLOY_PATH }}
             run: |
               set -euo pipefail
               rsync -avz --delete \
                 -e "ssh -i ~/.ssh/deploy_key -p $SSH_PORT" \
                 --exclude='/.git/' \
                 --exclude='/.github/' \
                 --exclude='/.env' \
                 --exclude='/.htaccess' \
                 --exclude='/node_modules/' \
                 --exclude='/tests/' \
                 --exclude='/storage/' \
                 --exclude='/bootstrap/cache/*.php' \
                 --exclude='/public/hot' \
                 ./ "${SSH_USER}@${SSH_HOST}:${DEPLOY_PATH}/"

           - name: Refresh Laravel caches on Hostinger
             env:
               SSH_HOST: ${{ vars.HOSTINGER_SSH_HOST }}
               SSH_PORT: ${{ vars.HOSTINGER_SSH_PORT }}
               SSH_USER: ${{ vars.HOSTINGER_SSH_USER }}
               DEPLOY_PATH: ${{ vars.HOSTINGER_DEPLOY_PATH }}
               PHP_BIN: ${{ vars.HOSTINGER_PHP_BIN }}
             run: |
               set -euo pipefail
               ssh -i ~/.ssh/deploy_key -p "$SSH_PORT" "${SSH_USER}@${SSH_HOST}" \
                 "cd '$DEPLOY_PATH' && $PHP_BIN artisan optimize:clear && $PHP_BIN artisan optimize"
               # Jika suatu saat memakai database, tambahkan: && $PHP_BIN artisan migrate --force

           - name: Write deployment summary
             run: |
               {
                 echo "### Deployment Successful"
                 echo "- **Target:** \`https://themoonhostelpenida.com\`"
                 echo "- **Commit:** \`${GITHUB_SHA}\`"
                 echo "- **Actor:** \`${GITHUB_ACTOR}\`"
               } >> "$GITHUB_STEP_SUMMARY"
     ```

#### Checkpoint & Verifikasi Tahap 12:
* [x] Semua third-party Actions sudah di-pin ke **40-char Commit SHA** + komentar versi.
* [x] `permissions: contents: read` sudah terpasang di `.github/workflows/deploy.yml`.
* [x] Tidak ada `${{ secrets.* }}` atau `${{ vars.* }}` yang disisipkan langsung di dalam `run:`.
* [x] File `.env`, `.htaccess`, dan folder `storage/` sudah masuk `--exclude` di `rsync`, serta `.gitignore` sudah lengkap.

---

### Tahap 13: CI/CD Laravel ke Hostinger (Batch 3) — Uji Pipeline Pertama, Verifikasi Produksi & Troubleshooting

**Tujuan:** Menjalankan pipeline CI/CD pertama ke Hostinger, memastikan seluruh job lulus, memverifikasi aplikasi di domain produksi, dan mendokumentasikan langkah troubleshooting cepat.

#### Langkah Detail:
1. **Commit dan Push Workflow ke `main`:**
   ```bash
   git add .github/workflows/deploy.yml .gitignore
   git commit -m "ci: add secure GitHub Actions deployment workflow to Hostinger"
   git push origin main
   ```
2. **Pantau di Tab Actions GitHub:**
   * Pastikan job `Run Tests & Build Check` hijau lebih dulu.
   * Pastikan job `Build & Deploy to Hostinger` selesai tanpa error dan menulis ringkasan ke `$GITHUB_STEP_SUMMARY`.
3. **Verifikasi Situs Produksi:**
   * Buka `https://themoonhostelpenida.com/en` dan `https://themoonhostelpenida.com/id` di mode Incognito.
   * Pastikan aset CSS/JS (`public/build`) termuat normal tanpa error 404.
   * Jika halaman HTML masih menampilkan versi lama karena cache server, klik **Flush Cache / Purge All** di hPanel Hostinger.
4. **Panduan Troubleshooting Singkat (Jika Diperlukan):**
   * **SSH gagal terhubung:** Cek ulang `HOSTINGER_SSH_HOST`, `HOSTINGER_SSH_PORT`, `HOSTINGER_SSH_USER`, dan pastikan public key ada di `~/.ssh/authorized_keys` server.
   * **Butuh log lebih detail saat gagal:** Klik **Re-run jobs** di UI GitHub Actions lalu centang **Enable debug logging** (tidak perlu menyetel variabel debug permanen).
   * **Error 500 setelah deploy:** Cek `.env` di server, permission folder `storage/` dan `bootstrap/cache/`, serta isi `storage/logs/laravel.log`.

#### Checkpoint & Verifikasi Tahap 13:
* [ ] Job `Run Tests & Build Check` dan `Build & Deploy to Hostinger` di tab GitHub Actions selesai hijau dan menampilkan ringkasan di *Summary*.
* [ ] Halaman `https://themoonhostelpenida.com/en` dan `https://themoonhostelpenida.com/id` termuat normal di mode Incognito tanpa error 404 pada aset `public/build`.
* [ ] Cache server Hostinger sudah di-*purge* bila diperlukan dan situs produksi berjalan stabil.

---

### Tahap 14: Copywriting Ulang Menyeluruh, Penguatan SEO On-Page & Brand Site Name (`ID | EN`)

**Tujuan:** Melakukan copywriting ulang untuk seluruh konten marketing situs (`Home`, `About`, `Contact`, metadata SEO, `llms.txt`, dan Markdown renderer) berbasis skill **`copywriting`** (`.agents/skills/copywriting/SKILL.md`) dan *Panduan Perbaikan Copywriting & SEO On-Page*, guna memperkuat relevansi lokal (`Nusa Penida, Bali`, `Batununggul`, `Pelabuhan Sampalan`, `Best Hostels in Nusa Penida`), menaikkan CTR Google Search, serta menampilkan nama brand **`The Moon Hostel Penida`** secara konsisten di hasil pencarian.

> **Batasan Ketat (*Guardrails*) Tahap 14:**
> * **DILARANG** memakai kata `cheap`, `budget`, `murah`, atau `beachfront` di seluruh copy, metadata, dan `llms.txt`.
> * **DILARANG** mencantumkan nama brand kompetitor, tanda seru berlebihan (`!`), atau jargon generik tanpa bukti.
> * **DILARANG** mengubah kutipan ulasan tamu asli (`lang/{locale}/reviews.php`) maupun konten legal formal (`lang/{locale}/legal.php`).
> * **Konsistensi Bahasa & Fakta:** Gunakan sapaan **`kamu`** secara konsisten di seluruh copy marketing Bahasa Indonesia (`lang/id.json`, `lang/id/hostel.php`, `lang/id/pages.php`); kunci lokasi pada `Nusa Penida, Bali`; jaga jarak lokal seragam (`Pelabuhan Sampalan` **5 menit**, `Pantai Sampalan` **4 menit**, `Kafe, restoran lokal, minimarket & ATM` **3 menit**); sertakan layanan **bantuan sewa skuter** di resepsionis tanpa mengarang fasilitas yang belum terverifikasi.

#### Langkah Detail:
1. **Audit Copywriting & Penilaian Kandidat Headline (`copywriting` Skill):**
   * Evaluasi seluruh *section* terhadap prinsip *Clarity over cleverness*, *Benefits over features*, *Specificity over vagueness*, dan *Customer language over company language* (berbasis *voice-of-customer* dari ulasan tamu asli).
   * Skor kandidat *headline* Hero berdasarkan 6 dimensi `headline_scorer.py` serta kesesuaian *grid* display `56px` dan kata kunci utama `Hostel in Nusa Penida` / `Hostel ... di Nusa Penida`.
2. **Pembaruan SEO Title & Meta Description (`ID | EN`, 50–60 & 145–155 karakter):**
   * Perbarui `seo.title` & `seo.description` untuk **Home** (`/id` & `/en`) di `lang/id.json` & `lang/en.json`.
   * Perbarui `seo_title` & `seo_description` untuk **About** (`/id/about`, `/en/about`) dan **Contact** (`/id/contact`, `/en/contact`) di `lang/id/pages.php` & `lang/en/pages.php`.
3. **Copywriting Ulang Seluruh Konten On-Page (`ID | EN`):**
   * **Hero (`#home`):** Perbarui *eyebrow* (`Batununggul, Nusa Penida • 5 Menit dari Pelabuhan Sampalan` / `5 Mins from Sampalan Harbor`), H1 (`Hostel Hangat & Tenang di Nusa Penida` / `A Warm, Calm Hostel in Nusa Penida`), dan *subheadline* dengan validasi *The Broke Backpacker* serta fasilitas inti.
   * **Editorial Mention Monokrom:** Tambahkan 1 baris teks tipis monokrom (tanpa *badge* mencolok, `target="_blank" rel="noopener noreferrer"`) ke artikel *The Broke Backpacker* di bagian bawah `#home` (serta di halaman `/about`) tanpa mengubah ritme latar 10 *section*.
   * **About Us (`#about` & `/about`):** Buka narasi dari pengalaman traveler (bukan nama brand), terapkan paragraf *Why Stay With Us* yang memuat pengakuan *The Broke Backpacker*, tambahkan info bantuan sewa skuter, dan sisipkan tautan internal kontekstual menuju `/id/contact` & `/en/contact`.
   * **Facilities (`#facilities`), Rooftop (`#rooftop`), Reviews (`#reviews`), Location (`#location`), FAQ (`#faq`), Reservation (`#reservasi`), Contact (`/contact`) & Footer:** Ubah seluruh deskripsi menjadi *benefit-led*, tampilkan `location.subtitle`, seragamkan jarak 5/4/3 menit, serta sisipkan tautan internal kontekstual di jawaban FAQ pemesanan menuju halaman Contact (aman XSS & tetap teks polos pada JSON-LD `FAQPage`).
4. **Penyempurnaan Brand & Site Name di Google (`og:site_name` & JSON-LD `WebSite`):**
   * Tambahkan `site_name` (`The Moon Hostel Penida`) dan `links.broke_backpacker` di `config/hostel.php`.
   * Perbarui `<meta property="og:site_name" content="The Moon Hostel Penida">` di `resources/views/layouts/app.blade.php`.
   * Tambahkan skema JSON-LD **`WebSite`** (`name: "The Moon Hostel Penida"`, `url: rtrim(url('/'), '/')`) di `App\Support\HostelStructuredData`, `HomeController`, dan `resources/views/home.blade.php`.
5. **Sinkronisasi `public/llms.txt` & `App\Support\HostelMarkdownRenderer`:**
   * Sinkronkan ringkasan, jarak lokasi (5/4/3 menit), *editorial mention* *The Broke Backpacker*, dan bantuan sewa skuter di `public/llms.txt` serta output `Accept: text/markdown`.
6. **Pembaruan Test Pest, Pint & Build Produksi:**
   * Perbarui dan perluas test di `tests/Feature/` (`LocalizationRoutingTest`, `SeoGeoTest`, `AiVisibilityTest`, `SecurityHardeningTest`) termasuk validasi `og:site_name`, JSON-LD `WebSite`, tautan *The Broke Backpacker*, tautan internal kontekstual ke Contact, serta uji *guardrails* bebas kata `cheap`/`budget`/`murah`/`beachfront`.
   * Jalankan `php vendor/bin/pint --dirty --format agent`, `npm run build`, dan `php artisan test --compact`.

#### Checkpoint & Verifikasi Tahap 14:
* [x] Seluruh *title* & *meta description* (Home, About, Contact — `ID | EN`) diperbarui sesuai target kata kunci lokal `Nusa Penida, Bali`.
* [x] Copywriting seluruh *section* & halaman marketing diperbarui berbasis prinsip skill `copywriting` (konsisten `kamu` di ID, *benefit-led*, jarak 5/4/3 menit seragam, bantuan sewa skuter, bebas `cheap`/`budget`/`murah`/`beachfront`).
* [x] Baris *editorial mention* monokrom *The Broke Backpacker* (`rel="noopener noreferrer"`) serta tautan internal kontekstual dari About & FAQ menuju Contact terpasang aman tanpa merusak ritme 10 *section* maupun JSON-LD polos.
* [x] `<meta property="og:site_name" content="The Moon Hostel Penida">` dan JSON-LD `WebSite` valid di halaman utama, serta `public/llms.txt` & Markdown renderer tersinkronisasi.
* [x] `php vendor/bin/pint --dirty --format agent`, `npm run build`, dan seluruh suite test Pest (`php artisan test --compact`: 120 passed, 1.805 assertions) lulus hijau.

---

## 5. Checklist Penerimaan Akhir (*Final Acceptance Criteria*)

- [ ] Tampilan 100% selaras dengan Figma (warna, *padding*, *margin*, tipografi kelipatan 4/8, *border-radius*, ritme latar selang-seling) *(sudah disesuaikan dengan penyesuaian konten/aset & lolos Chrome QA desktop/tablet/mobile; cek visual final terhadap frame Figma bila diperlukan)*.
- [x] Tidak ada form *direct booking* dan tidak ada daftar tipe kamar.
- [x] Semua tombol `Pesan Sekarang` / `Book Now` melakukan *smooth scroll* tepat menuju `#reservasi`.
- [x] Seluruh tombol CTA memakai `#733E24` (hover `#5A2F1B`), tidak pernah menempel langsung di atas `#245F73`, serta memiliki *hover*, *active/click*, dan *focus-visible state* yang nyaman.
- [x] Tidak ada `#BBBDBC` yang digunakan untuk teks; teks utama `#242220` & sekunder `#4A4642` lolos kontras minimal `4.5:1`.
- [x] Animasi *scroll-reveal* berjalan halus ala website Apple (`cubic-bezier(0.45, 0, 0.55, 1)`) dan menghormati `prefers-reduced-motion` *(CSS/JS & Pest verified; uji toggle DevTools manual belum dijalankan di Chrome)*.
- [ ] Galeri *lightbox* membesar halus saat diklik dan menutup mulus lewat `X`, klik luar gambar, atau tombol `Esc` *(`X`, `Esc`, dan `ArrowRight` teruji di Chrome; klik backdrop luar gambar & swipe sentuh mobile perlu uji manual)*.
- [x] *Section* ulasan menampilkan 6–9 ulasan terkurasi dengan *manual slider* (`scroll-snap`, *peek*, tombol `Prev`/`Next` dengan *disabled state*) tanpa *auto-slide*.
- [x] *Toggle* bahasa `ID | EN` menerjemahkan seluruh konten (termasuk ulasan & FAQ) secara natural dan menyimpan preferensi di `localStorage`.
- [x] Semua foto berformat `.webp` dengan `width`/`height` eksplisit; target sentuh mobile minimal `44x44px`.
- [ ] Schema Markup JSON-LD (`["Hostel", "LodgingBusiness", "LocalBusiness"]`, `telephone`, `email`, `priceRange`, `AggregateRating`, `Review`, `FAQPage`), `sitemap.xml`, `robots.txt` (dengan `Content-Signal`), dan `public/llms.txt` (standar baku) valid tanpa *error*.
- [x] Tautan kontak *machine-readable* (`tel:` & `mailto:`), halaman legal ringan `/terms` & `/privacy` (`ID | EN`), *content negotiation* `Accept: text/markdown` + `Vary: Accept`, serta RFC 8288 `Link` header pada homepage berfungsi dan lolos uji Pest serta `curl` lokal (tanpa membuat `/.well-known/mcp/server-card.json` fiktif).
- [ ] Halaman statis `/about` & `/contact` (`ID | EN`), tautan Navbar lintas halaman (`/#about`, `/#facilities`, `/#faq`, `/#reservasi`), link Footer (`/about`, `/contact`, `/terms`, `/privacy`), pembaruan `sitemap.xml` & `llms.txt`, serta audit *render error* homepage selesai dan target AI Visibility `>= 90/100` tercapai.
- [ ] Target Lighthouse tercapai (Performance `>= 90`, Accessibility `>= 95`, Best Practices `>= 95`, SEO `100`), seluruh test Pest hijau, dan Pint bersih *(seluruh 79 test Pest / 803 assertions lulus, Pint bersih, dan `npm run build` sukses; audit Lighthouse & uji lintas browser Safari/Firefox/perangkat fisik belum dijalankan)*.
- [ ] Pipeline CI/CD GitHub Actions → Hostinger (`.github/workflows/deploy.yml` dengan Commit SHA pinning, environment `production`, 2 job terpisah `test` & `deploy`, serta `rsync` aman) berjalan hijau dan terverifikasi di `https://themoonhostelpenida.com`.
- [x] Copywriting ulang seluruh konten (`ID | EN`), pembaruan SEO *title*/*meta description* lokal (`Nusa Penida, Bali`), *editorial mention* monokrom *The Broke Backpacker*, tautan internal kontekstual ke Contact, `<meta property="og:site_name">`, dan JSON-LD `WebSite` (Tahap 14) lulus seluruh test Pest, Pint, dan *build* Vite.

---

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
