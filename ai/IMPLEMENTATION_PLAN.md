# IMPLEMENTATION_PLAN.md — Rencana Kerja E-Commerce Fashion & Konveksi

> Dokumen turunan dari `DESIGN.md` (visual/UI/UX) dan `PROJECT_FLOW.md` (bisnis & alur).
> Rencana ini **disesuaikan dengan hasil audit repository aktual** pada
> `/home/yusup/Project/touch`, bukan sekadar asumsi dari dokumen.
>
> **Status:** Sedang dieksekusi — UI storefront sudah dibangun (lihat Progres di bawah).
> **Visual source of truth:** `DESIGN.md`
> **Business-flow source of truth:** `PROJECT_FLOW.md`

## Progres Implementasi (per 30 November 2026)

**Sudah dikerjakan:**
- Design token `DESIGN.md` diterapkan ke `@theme` di `resources/css/app.css` (Tailwind v4 CSS-first).
- Font diganti ke Manrope (via layout), plugin font bunny dihapus dari `vite.config.js`.
- Layout utama diperbarui (meta, skip-link, `@vite`, `@yield('content')`).
- 17 komponen reusable dibuat di `resources/views/components/`.
- Halaman dibuat: `pages/home.blade.php`, `pages/products/index.blade.php`, `pages/products/show.blade.php`.
- `StorefrontController` + 3 route bernama (`home`, `products.index`, `products.show`).
- 16 placeholder SVG lokal di `public/images/` (tanpa aset pihak ketiga).
- Perbaikan Phase 0: `DB_CONNECTION` typo di `.env`/`.env.example` → `pgsql`.
- Verifikasi: 23 view ter-compile, 3 halaman berhasil di-render (home 136 KB, katalog 27 KB, detail 26 KB).

**Backend & data (tambahan):**
- 6 migrasi baru: `categories`, `products`, `landing_page_sections`, `social_media`, `testimonials`, `sessions`.
- 5 model Eloquent + relasi `Product → Category`.
- 5 seeder idempoten (`updateOrCreate`) + `DatabaseSeeder` yang memanggil semuanya.
- `StorefrontController` sepenuhnya membaca dari database (fallback hanya jika seeder belum jalan).
- Homepage About & rating testimoni kini dari database.
- Verifikasi: seluruh file PHP lolos `php -l`, 23 Blade ter-compile, 11 class model/seeder/controller termuat, route terverifikasi.

**Modul administrator (tambahan):**
- Role & otorisasi: kolom `role`/`is_active` pada users, middleware `admin`/`member`, Gate, redirect per-role via `/home`, form login/register Fortify, seeder akun admin (`admin@touch.test` / `admin12345`).
- Layout admin responsif dengan sidebar, breadcrumb, flash message, dan topbar.
- Modul: dashboard, produk, kategori, stok + audit `stock_movements`, landing page CMS, media sosial, moderasi testimoni, pengguna/role, pengaturan site, serta halaman jujur "belum tersedia" untuk pesanan & pembayaran.
- 3 komponen Livewire: `ProductTable`, `TestimonialTable`, `UserTable` (search, filter, pagination, aksi inline).
- Verifikasi: PHP lint lolos, 46 Blade ter-compile, semua class admin termuat, 40+ route admin terverifikasi, `role` tetap tidak mass-assignable.

**Belum / blocker environment:**
- Node.js tidak terpasang di host. Sudah ditambahkan service `assets` (`node:22-alpine`, profil `build`) di `docker-compose.yml` untuk menghasilkan `public/build/manifest.json` lewat `docker compose --profile build run --rm assets`. Build belum bisa dijalankan agent karena daemon Docker tidak dapat diakses.
- Laravel Boost belum terpasang (ekstensi PHP `dom`/`xml` absent, `composer.lock` tidak writable, sudo butuh password).
- Fortify: view login/register sudah dibuat di path yang dibinding; redirect per-role via `/home`; 2FA/passkeys masih aktif (menunggu keputusan). File `config/fortify.php`, `FortifyServiceProvider.php`, dan `CreateNewUser.php` dimiliki uid 82 sehingga tidak diubah langsung — role member dijamin oleh default kolom database.
- Register + order wajib login (diterapkan): `email-verification` diaktifkan lewat `AppServiceProvider` (config read-only), `User` implements `MustVerifyEmail`, view verifikasi + kirim ulang, Gmail SMTP template dengan fallback `log` saat kredensial kosong, unique email sudah ada di migrasi users.
- Order: tabel `carts`, `cart_items`, `orders`, `order_items`; area `/member` dengan middleware `auth` + `verified`; cart, checkout, riwayat & detail order; tombol beli menampilkan CTA login/verifikasi untuk user yang belum memenuhi syarat.
- Pembayaran manual (Phase 5, 1 Desember 2026): tabel `payments`, `payment_proofs`, `order_status_histories`; form upload bukti di detail order member; private storage `storage/app/private/payment-proofs`; pratinjau terotorisasi; antrean pembayaran admin dengan approve/reject + alasan + audit `verified_by`/`verified_at`; status order `WAITING_VERIFICATION`/`PAID`/`REJECTED_PAYMENT`.
- Manajemen pesanan admin (1 Desember 2026): daftar dengan pagination 20/alaman + pencarian + filter status, halaman detail, aksi Kirim (input no resi) `PAID → SHIPPED`, dan "Selesaikan pesanan" `SHIPPED → COMPLETED` oleh admin maupun member pemilik; kolom `tracking_number`/`shipped_at`/`completed_at`.
- Belum: pengurangan/reservasi stok sengaja belum diterapkan (TBD #4); notifikasi pembayaran/pengiriman belum aktif (TBD #11); dashboard pendapatan & laporan periode masih Phase 6.
- Email: karena kredensial Gmail belum diisi, mailer otomatis `log` (tautan verifikasi di `storage/logs/laravel.log`). Ditambah perintah `php artisan mail:check {email?}` untuk uji SMTP dan panel status email di halaman pengaturan admin.
- Data produk/konten kini ada di seeder (masih data contoh development, bukan konten produksi final).
- `php artisan migrate --seed` belum bisa dijalankan di host ini: PHP 8.5 hanya punya PDO tanpa driver `pdo_pgsql`/`pdo_sqlite`, dan daemon Docker tidak dapat diakses. Jalankan di dalam container Docker yang sudah memasang `pdo_pgsql`.

------------------------------------------------------------------------

## 0. Hasil Audit Repository (Fakta Aktual)

| Item | Kondisi Aktual | Implikasi |
|------|----------------|-----------|
| Root project | `/home/yusup/Project/touch/touch-apparel` | Semua perubahan Laravel dilakukan di folder ini |
| Laravel | `^13.17` | Versi baru: pakai atribut `#[Fillable]`, bukan `$fillable` |
| PHP | `^8.3` | Sesuai |
| Livewire | `^4.4` | Pakai sintaks Livewire 4 |
| Fortify | `^1.44` | Sudah terpasang & sebagian dikonfigurasi |
| Tailwind CSS | `^4.0.0` via `@tailwindcss/vite` | **CSS-first `@theme`**, JANGAN buat `tailwind.config.js` |
| Vite | `^8.0.0` | Build asset via `npm run build` |
| Docker | `docker-compose.yml` + `docker/php/Dockerfile` + `docker/nginx/nginx.conf` | Nginx port **1111**, PHP-FPM `app:9000`, document root `public` |
| Database | PostgreSQL 16 (`postgres:16-alpine`), volume `touch-apparel-pgdata` | TBD #1 sudah diputuskan secara infra → tetap lanjut dengan PostgreSQL |
| `.env` | `DB_CONNECTION=pqsql` (**typo**) | Perlu diperbaiki ke `pgsql` agar artisan di luar container tidak gagal |
| Migrations | Baru default: users, cache, jobs, two-factor, passkeys | Belum ada tabel produk/order/stok/content |
| Views | `welcome.blade.php`, `layouts/app.blade.php`, `components/auth/login.blade.php` | Storefront belum ada |
| Fortify views | `Fortify::loginView()` → `view('auth.login')`, tapi file ada di `components/auth/login.blade.php` | **Path tidak cocok** → login akan error |
| Fortify features | registration, reset passwords, update profile/password, **two-factor**, **passkeys** | 2FA & passkeys di luar scope `PROJECT_FLOW.md` §8.3 → perlu diputuskan |
| Font default | `Instrument Sans` di `resources/css/app.css` | Harus diganti ke font & token `DESIGN.md` |
| Role & Policy | Belum ada | Wajib dibuat di Phase 1 |
| Queue worker | Belum ada service di Compose (`QUEUE_CONNECTION=database`) | Tambahkan hanya jika notifikasi async disetujui |

### Temuan yang harus dikoreksi lebih awal
1. Perbaiki typo `DB_CONNECTION=pqsql` → `pgsql` di `.env` dan `.env.example`.
2. Samakan `Fortify::loginView()` dengan lokasi file view yang benar.
3. Putuskan apakah **two-factor authentication** dan **passkeys** tetap aktif (scope awal tidak menyebutkannya).
4. Ganti `@theme` default Tailwind dengan design token dari `DESIGN.md` §3.
5. Pastikan field `role` **tidak** masuk mass-assignment; assign role di `CreateNewUser`.

------------------------------------------------------------------------

## 1. Sumber Kebenaran & Prinsip Kerja

- `DESIGN.md` → warna, typography, spacing, radius, komposisi, responsive, komponen, aksesibilitas.
- `PROJECT_FLOW.md` → role, alur bisnis, status order/pembayaran, phase, acceptance criteria.
- `IMPLEMENTATION_PLAN.md` (ini) → urutan eksekusi & target file konkret.

Aturan yang dipegang:
- Jangan ganti stack tanpa instruksi; pertahankan Docker + Nginx.
- Gunakan Fortify untuk auth; jangan buat login paralel.
- Jangan mengarang tabel, kolom, route, controller, atau business rule yang belum diperiksa.
- Jangan percaya harga, total, role, ownership, atau status dari browser.
- Database transaction wajib untuk checkout, verifikasi pembayaran, dan perubahan stok.
- Data dummy hanya sebagai placeholder development, tidak permanen di komponen produksi.
- Selesaikan dan uji satu fase sebelum lanjut ke fase berikutnya.

------------------------------------------------------------------------

## 2. Penyesuaian Teknologi (Keputusan Infra yang Sudah Ada)

| Keputusan | Status | Tindakan |
|-----------|--------|----------|
| Database PostgreSQL | Sudah dipilih oleh Docker Compose | Tandai TBD #1 sebagai **teresolusi infra**; konfirmasi tertulis ke user |
| Tailwind v4 CSS-first | Sudah terpasang | Implementasi token di `resources/css/app.css` via `@theme`; tidak buat config v3 |
| Email verification Fortify | Saatnya nonaktif (sesuai rekomendasi scope) | Pastikan `Features::emailVerification()` tetap comment |
| Two-factor & passkeys | Aktif saat ini, di luar scope | Tanyakan ke user; rekomendasi: nonaktifkan untuk Phase 1, aktifkan kemudian jika diminta |
| Session & cache driver | `database` | Butuh tabel `sessions` (default migrasi Laravel 13 tidak membuatnya) → tambahkan migrasi `create_sessions_table` |
| Queue worker | Belum ada | Tambah service `queue` di Compose hanya jika notifikasi async disetujui |

------------------------------------------------------------------------

## 3. Tahap Implementasi (Fase 0 — 8)

Setiap fase memiliki output yang harus terverifikasi sebelum fase berikutnya dimulai.

### Phase 0 — Project Foundation & Perbaikan Awal
**Tujuan:** aplikasi bersih, konsisten, dan bisa diakses via Nginx.

- [ ] Verifikasi versi: Laravel 13.17, PHP 8.3, Livewire 4.4, Fortify 1.44, Tailwind 4.x, PostgreSQL 16.
- [ ] Perbaiki `DB_CONNECTION=pqsql` → `pgsql` di `.env` dan `.env.example`.
- [ ] Tambahkan migrasi `create_sessions_table` (karena `SESSION_DRIVER=database`).
- [ ] Perbaiki mapping view Fortify (`auth.login` vs `components.auth.login`).
- [ ] Putuskan scope Fortify (2FA/passkeys) dan sesuaikan `config/fortify.php`.
- [ ] Ganti `@theme` di `resources/css/app.css` dengan design token `DESIGN.md` (lihat §4).
- [ ] Pastikan `docker compose up -d` → `http://localhost:1111` menampilkan halaman.
- [ ] Pastikan permission `storage/` dan `bootstrap/cache/` benar.
- [ ] Pastikan `npm run build` sukses.
- [ ] Simpan/perbarui `DESIGN.md`, `PROJECT_FLOW.md`, dan rencana ini di `ai/`.

**Output:** Laravel 13 berjalan stabil di Docker + Nginx dengan token desimal desain aktif.

---

### Phase 1 — Authentication & Authorization (Fortify)
**Tujuan:** tiga role dengan akses benar di backend, bukan sekadar sembunyi menu.

- [ ] Rapikan Fortify features sesuai keputusan Phase 0.
- [ ] Buat migrasi `roles` + kolom `role` / `is_active` pada `users` (tanpa mass assignment).
- [ ] Buat model `Role` dan relasi `User::role()` bila tabel roles dipakai.
- [ ] Update `CreateNewUser` action: paksa `role = MEMBER`, validasi email unik, hash password via cast.
- [ ] Buat halaman login & register sesuai `DESIGN.md` (dark panel, accent kuning, rounded-full button, focus ring).
- [ ] Redirect setelah login berdasarkan role dari server: admin → `/admin/dashboard`, member → `/member`.
- [ ] Middleware: `admin`, `member`; gate/policy di `AppServiceProvider` atau `AuthServiceProvider`.
- [ ] Uji akses langsung URL: guest tidak bisa `/member`, member tidak bisa `/admin`, user nonaktif ditolak.
- [ ] Logout mengakhiri session dengan benar; password reset sesuai scope.

**Output:** Guest, Member, Administrator memiliki akses sesuai role matrix.

---

### Phase 2 — Public Storefront (fokus visual `DESIGN.md`)
**Tujuan:** landing page dark luxury editorial dengan 10 section, data dari backend.

Urutan section (gabungan `PROJECT_FLOW.md` §6.1 + `DESIGN.md` §4):

1. **Header / Navigation** — logo kiri, kategori tengah, Login + icon kanan; drawer mobile; `aria-label` pada icon.
2. **Brand Banner / Hero** — desktop 2 kolom (panel off-white kiri + foto fashion kanan), mobile 1 kolom; headline hitam dengan highlight kuning; search bar; CTA overlay tidak menutup wajah.
3. **About** — judul, deskripsi, gambar, status tampil/sembunyi.
4. **Our Products** — maksimal 10 produk pilihan; tombol "Show All" → `/products`.
5. **Top 10 Best Sellers** — dari order terverifikasi (lihat TBD #8).
6. **Editorial / Brand Story** — hanya jika konten tersedia & disetujui (TBD konfirmasi).
7. **Our Social Media** — grid/carousel portrait, link valid, icon play hanya untuk video.
8. **Testimonials** — hanya `approved` + aktif.
9. **CEO Friendly Message** — hanya jika data disediakan & disetujui.
10. **Footer** — 4 kolom + newsletter (validasi, feedback; tanpa klaim sukses jika backend belum ada).

Target file baru:
- `resources/views/layouts/app.blade.php` (diperbarui: font, metadata, `@vite`, slot)
- `resources/views/pages/home.blade.php`
- `resources/views/pages/products/index.blade.php`, `show.blade.php`
- `resources/views/components/*.blade.php` (16 komponen, lihat §5)
- `app/Http/Controllers/HomeController.php`, `ProductController.php`
- `routes/web.php` (`/`, `/products`, `/products/{slug}`, `/about`, `/testimonials`)

Katalog `/products`: search + filter kategori + pagination (filter tidak hilang saat pindah halaman), skeleton loading, empty state + reset filter, error state + retry.

**Output:** Public website responsive & menampilkan data backend.

---

### Phase 3 — Product & Stock Management (Admin)
**Tujuan:** admin mengelola katalog & stok dengan audit.

- [ ] Migrasi & model: `categories`, `products`, `product_images`, `product_variants` (jika disetujui), `stock_movements`.
- [ ] CRUD kategori & produk; slug unik; harga; status aktif/nonaktif.
- [ ] Upload gambar produk ke `storage/app/public/products` via Laravel Storage.
- [ ] Kelola varian ukuran/warna/SKU (TBD #3) — tunda jika belum diputuskan.
- [ ] Stok + stock movement (jenis, jumlah, sebelum/sesudah, alasan, user, timestamp).
- [ ] Pilih produk homepage (maksimal 10) — manual/otomatis (TBD #9).
- [ ] Snapshot nama/SKU/harga disiapkan untuk order item (dipakai Phase 4).
- [ ] Halaman admin dengan design language yang sama, tapi fokus keterbacaan & efisiensi.

**Output:** Administrator dapat mengelola katalog dan stok.

---

### Phase 4 — Member Shopping
**Tujuan:** member dapat membuat order dengan perhitungan backend.

- [ ] Migrasi & model: `carts`, `cart_items`, `orders`, `order_items`.
- [ ] Profile member (akses akun sendiri saja).
- [ ] Cart: add/update/remove; validasi stok & status produk di server.
- [ ] Checkout: data pelanggan, alamat, metode pengiriman (TBD #6/#7), ringkasan.
- [ ] Hitung ulang harga & total di backend; jangan terima total dari browser.
- [ ] Database transaction saat buat order + order item + snapshot harga.
- [ ] Generate order number; tampilkan instruksi pembayaran.
- [ ] Order history & order detail (hanya milik sendiri — ownership check).

**Output:** Member dapat menyelesaikan checkout dan melihat ordernya.

---

### Phase 5 — Manual Payment (Transfer Bank) — SELESAI (1 Desember 2026)
**Tujuan:** siklus upload bukti → verifikasi admin berjalan aman.

- [x] Migrasi & model: `payments`, `payment_proofs`, `order_status_histories`. Tabel `site_settings` (rekening tujuan) sudah ada dari fase sebelumnya.
- [x] Informasi rekening tujuan dari `site_settings` (bukan hardcode) — sudah dipakai di checkout & detail order.
- [x] Upload bukti transfer: validasi `mimes:jpg,jpeg,png,webp,pdf` + `max:5120` + ownership + status order; simpan ke `storage/app/private/payment-proofs` via disk `local`.
- [x] Tidak ada URL publik permanen; preview lewat endpoint `/member/orders/{order}/payment-proof` dan `/admin/payments/{payment}/proof` dengan `Cache-Control: private, no-store`.
- [x] Status: `UNPAID` → `PROOF_UPLOADED` → `VERIFIED`/`REJECTED`; order: `PENDING_PAYMENT`/`REJECTED_PAYMENT` → `WAITING_VERIFICATION` → `PAID`/`REJECTED_PAYMENT`.
- [x] Payment queue admin (filter status + pagination); approve/reject dengan alasan wajib; catat `verified_by` + `verified_at`.
- [x] Cegah verifikasi ganda (guard `PROOF_UPLOADED`); versi bukti tersimpan di `payment_proofs`; riwayat status di `order_status_histories`.
- [ ] Tambah service `queue` di Compose hanya jika notifikasi async disetujui (TBD #11) — belum, notifikasi masih TBD.

**Keputusan implementasi:** format JPG/PNG/WebP/PDF, maks. 5 MB, satu `payments` per order dengan banyak `payment_proofs` (versi terakhir aktif), upload ulang hanya saat `PENDING_PAYMENT`/`REJECTED_PAYMENT`, stok belum disentuh (TBD #4). Detail ditulis di `PROJECT_FLOW.md` §10.3.

**Output:** Pembayaran manual terverifikasi dengan audit trail.

---

### Phase 6 — Order Fulfillment & Revenue
**Tujuan:** admin memantau order & pendapatan nyata.

- [x] Daftar pesanan admin dengan pagination 20/alaman, pencarian, dan filter status (1 Desember 2026).
- [x] Detail pesanan admin dengan aksi per status: `PENDING_PAYMENT` → lihat pesanan; `WAITING_VERIFICATION` → periksa pembayaran; `PAID` → Kirim + nomor resi → `SHIPPED`; `SHIPPED` → Selesaikan pesanan → `COMPLETED`. Member pemilik juga bisa menyelesaikan saat `SHIPPED`.
- [x] Kolom `orders.tracking_number`, `shipped_at`, `completed_at` + status `SHIPPED` (keputusan TBD #10.5 di `PROJECT_FLOW.md` §10.5).
- [x] `order_status_histories` pada upload bukti, verifikasi, pengiriman, dan penyelesaian.
- [ ] Dashboard: total order, waiting payment, waiting verification, processing, completed, shipped.
- [ ] Verified Revenue ditampilkan terpisah dari Total Order Value (TBD #13).
- [ ] Filter periode: hari ini, 7 hari, bulan ini, rentang tanggal (TBD basis tanggal).
- [ ] Top selling products & stok menipis.
- [ ] Semua angka dihitung dari backend, bukan statis.

**Output:** Administrator mengelola order & memantau pendapatan terverifikasi.

---

### Phase 7 — Landing Page CMS & Testimonials
**Tujuan:** konten homepage dikelola admin tanpa edit source code.

- [ ] Tabel content block: judul, konten, media, display order, active/published, created_by, updated_by, timestamp.
- [ ] Admin: banner, about, featured products, best sellers config, social media, CEO message, editorial.
- [ ] Testimonial moderation: pending → approved/rejected; hanya approved yang tampil.
- [ ] Submit testimoni member hanya jika fitur diaktifkan (TBD #14).
- [ ] Preview sebelum publish.
- [ ] Homepage mengambil semua konten dari layer aplikasi, bukan hardcoded.

**Output:** Konten landing page sepenuhnya dikelola dari admin.

---

### Phase 8 — Quality Assurance & Production
- [ ] Test auth & authorization (termasuk akses URL terlarang).
- [ ] Test checkout & perhitungan harga (tidak percaya browser).
- [ ] Test konkurensi/stok (transaction + row locking, stok tidak negatif).
- [ ] Test upload & akses private file bukti transfer.
- [ ] Test verifikasi pembayaran & audit.
- [ ] Test dashboard revenue.
- [ ] Test responsive mobile/tablet/desktop + tanpa horizontal overflow.
- [ ] Test backup database & storage; Docker restart persistence.
- [ ] Test production build (`npm run build`, `APP_DEBUG=false`).
- [ ] Review security & error logging (tanpa stack trace di production).

**Output:** Aplikasi siap produksi setelah 19 acceptance criteria terpenuhi.

------------------------------------------------------------------------

## 4. Penerapan Design Tokens ke Tailwind v4

File: `touch-apparel/resources/css/app.css`

```css
@import 'tailwindcss';

@source '../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php';
@source '../../storage/framework/views/*.php';

@theme {
    --color-page: #101010;
    --color-surface: #1b1b1b;
    --color-surface-raised: #292929;
    --color-surface-muted: #383838;
    --color-ink: #f7f7f7;
    --color-muted: #a3a3a3;
    --color-line: #3a3a3a;
    --color-accent: #f5e000;
    --color-accent-hover: #dcc900;
    --color-panel: #f5f5f2;
    --color-panel-ink: #101010;
    --color-success: #65a879;
    --color-danger: #d96a6a;

    --font-sans: 'Manrope', 'Inter', ui-sans-serif, system-ui, sans-serif;

    --radius-card: 1.25rem;
    --radius-panel: 1.75rem;
}
```

Catatan:
- Gunakan utilitas `bg-page`, `bg-surface`, `text-ink`, `text-muted`, `border-line`,
  `bg-accent`, `hover:bg-accent-hover`, `bg-panel`, `text-panel-ink`, dll.
- Jangan mencampur konfigurasi v3 (`tailwind.config.js`) dengan v4 `@theme`.
- Transisi interaksi 150–250 ms; hormati `prefers-reduced-motion`.

------------------------------------------------------------------------

## 5. Komponen UI yang Akan Dibuat (16 komponen)

Dari `DESIGN.md` §6, ditempatkan di `resources/views/components/`:

| Komponen | Tanggung jawab | Fase |
|----------|----------------|------|
| `site-header` | Logo, nav kategori, login, mobile drawer | 2 |
| `hero-section` | Headline, highlight, search, hero image | 2 |
| `campaign-card` | Featured collection | 2 |
| `category-ticker` | Strip kategori + bintang kuning, reduced-motion | 2 |
| `section-heading` | Judul + subtitle | 2 |
| `product-filter` | Filter pill + drawer | 2 |
| `product-grid` | Grid responsif 1/2/3 kolom | 2 |
| `product-card` | Gambar 4:3/1:1, badge, rating, harga, aksi | 2 |
| `editorial-section` | Brand story + 2 card nilai | 2/7 |
| `promo-banner` | Banner uppercase + CTA | 2/7 |
| `brand-logo-strip` | Logo partner (hanya yang berizin) | 2/7 |
| `social-gallery` | Galeri portrait + link valid | 2/7 |
| `newsletter-form` | Input email + validasi + feedback | 2 |
| `site-footer` | 4 kolom + copyright + social | 2 |
| `icon-button` | Icon button dengan `aria-label` | 1/2 |
| `badge` | New/Sale/status | 2 |

Ketentuan: terima data via props, hindari duplikasi markup, tidak ada tombol dekoratif tanpa aksi.

------------------------------------------------------------------------

## 6. State Interaksi & Aksesibilitas

State yang wajib ada:
- **Button:** default, hover, focus-visible, active, disabled, loading.
- **Product card:** default, hover halus, loading image, unavailable (dari backend).
- **Search:** kosong, terisi, loading, hasil, tidak ada hasil, error.
- **Filter:** default, active, drawer terbuka, diterapkan, reset.
- **Form:** default, validation error, submitting, success, server error.

Aksesibilitas:
- Semantic HTML (`header`, `nav`, `main`, `section`, `article`, `footer`).
- Label pada semua input; `aria-label` pada icon button.
- Alt text deskriptif; dekoratif `alt=""`.
- Navigasi keyboard; focus ring terlihat; status tidak hanya by warna.
- Modal/drawer: focus trap + bisa ditutup dengan `Escape`.

Responsive: mobile-first; hero & editorial 1 kolom → 2 kolom di `lg`; katalog 1–2 → 2 di `md` → 3 di `lg`; `2xl` batasi max-width.

------------------------------------------------------------------------

## 7. Status TBD dan Dampaknya

| No | Keputusan | Status saat ini | Menghalangi fase |
|----|-----------|-----------------|------------------|
| 1 | PostgreSQL vs MySQL | **Teresolusi infra: PostgreSQL** | 0 (perlu konfirmasi) |
| 2 | Retail saja vs custom konveksi | TBD | 3, 4 |
| 3 | Varian ukuran/warna/SKU | TBD | 3, 4, 5 |
| 4 | Stok dikurangi kapan | TBD (jangan dua mekanisme) | 4, 5 |
| 5 | Batas waktu & auto-cancel | TBD | 4, 5 |
| 6 | Kurir/pickup/both | TBD | 4 |
| 7 | Ongkir | TBD | 4 |
| 8 | Periode Top 10 Best Sellers | TBD (rekomendasi: unit terjual) | 2, 6 |
| 9 | Produk homepage manual/otomatis | TBD | 2, 3 |
| 10 | Verifikasi email Fortify | **DIPUTUSKAN: wajib via Gmail, 1 email = 1 akun** (30 Nov 2026, `PROJECT_FLOW.md` §8.4/§8.5 dan §20) | 1 |
| 11 | Channel notifikasi | TBD | 5 (queue service) |
| 12 | Refund & pembatalan | TBD | 5, 6 |
| 13 | Definisi net revenue | TBD | 6 |
| 14 | Member submit testimoni | TBD | 7 |
| — | 2FA & passkeys Fortify | Aktif, di luar scope | 1 (perlu keputusan) |
| — | Editorial/CEO section wajib? | TBD | 2, 7 |

Sesuai `PROJECT_FLOW.md` §21.14: saya akan **menanyakan satu keputusan paling penting** yang menghalangi fase berikutnya, bukan semua sekaligus.

------------------------------------------------------------------------

## 8. Definition of Done (Ringkasan)

**UI (`DESIGN.md` §15):** token warna benar, hierarki typography jelas, spacing konsisten, header desktop+mobile berfungsi, hero tepat, grid sesuai breakpoint, rasio/focal point gambar benar, filter/search/CTA berfungsi, state loading/empty/error/success ada, footer & link usable, tanpa horizontal overflow, tanpa error console, aksesibilitas dasar tercek, tampil di mobile/tablet/desktop.

**Bisnis (`PROJECT_FLOW.md` §19):** 19 acceptance criteria — dari guest bisa lihat landing page hingga layout berfungsi di tiga breakpoint dan bukti transfer tidak bisa diakses publik.

------------------------------------------------------------------------

## 9. Aturan Eksekusi & Format Laporan

Sebelum tiap perubahan:
1. Baca `DESIGN.md` & `PROJECT_FLOW.md`.
2. Periksa struktur & versi actual project.
3. Jangan ubah/hapus fitur yang sudah jalan tanpa memahami dampaknya.
4. Jika ada konflik dengan implementasi lama, jelaskan dulu sebelum perubahan besar.

Setelah tiap pekerjaan, laporkan:
- **File yang dibuat/diubah**
- **Alur yang sudah berjalan**
- **Test yang dilakukan**
- **Hal yang masih butuh integrasi / keputusan**

------------------------------------------------------------------------

## 10. Langkah Pertama yang Akan Saya Lakukan

1. Perbaiki typo `DB_CONNECTION` di `.env` / `.env.example` dan tambah migrasi `sessions`.
2. Samakan view login Fortify dengan file yang benar; putuskan scope 2FA/passkeys.
3. Terapkan design token `DESIGN.md` ke `@theme` di `resources/css/app.css`.
4. Verifikasi Docker + Nginx + `npm run build` masih sukses.
5. Mulai Phase 1: role, policy, redirect berbasis role, dan halaman login/register sesuai desain.

**Sebelum melangkah ke Phase 1, saya perlu satu konfirmasi:**
> Apakah fitur **two-factor authentication** dan **passkeys** yang saat ini aktif di Fortify ingin dipertahankan, atau dinonaktifkan sesuai scope awal `PROJECT_FLOW.md` (login, register, logout, password reset saja)?
