# DESIGN.md --- Fashion E-Commerce Website

> Dokumen ini adalah pedoman visual dan UI/UX untuk membangun website
> fashion e-commerce berdasarkan screenshot referensi yang diberikan.\
> **Stack:** Laravel + Tailwind CSS.\
> **Arah desain:** Modern Fashion E-Commerce / Dark Luxury Editorial.

------------------------------------------------------------------------

## 1. Tujuan Dokumen

`DESIGN.md` menjadi single source of truth untuk implementasi tampilan
website. Developer dan AI coding assistant harus membaca dokumen ini
sebelum membuat atau mengubah UI agar seluruh halaman tetap konsisten.

Dokumen ini mengatur: - Identitas visual dan prinsip desain. - Warna,
typography, spacing, radius, dan komponen. - Struktur halaman
homepage. - Perilaku responsive. - State interaksi dan aksesibilitas. -
Konvensi implementasi Laravel dan Tailwind CSS.

Jika ada keputusan desain baru, perbarui dokumen ini agar implementasi
berikutnya tetap konsisten.

## 2. Referensi Visual dan Karakter Desain

Gunakan screenshot referensi sebagai acuan visual utama, bukan sebagai
aset yang harus disalin persis.

### Karakter visual

-   Dark canvas: halaman menggunakan latar hitam/near-black.
-   Editorial fashion: foto produk dan model menjadi elemen visual
    utama.
-   High contrast: teks putih di atas latar gelap, dengan panel terang
    pada hero.
-   Accent yellow: kuning terang digunakan secara selektif untuk tombol,
    highlight, ikon, dan indikator aktif.
-   Rounded geometry: panel, gambar, input, dan kartu memiliki sudut
    membulat.
-   Bold typography: heading besar, tebal, dan ringkas.
-   Dense but organized: konten cukup padat, tetapi setiap section
    memiliki pemisahan visual yang jelas.

### Prinsip yang harus dipertahankan

1.  Produk dan fotografi harus menjadi fokus utama.
2.  Jangan menggunakan terlalu banyak warna aksen.
3.  Hindari tampilan dashboard/admin untuk halaman storefront.
4.  Hindari shadow berlebihan; gunakan kontras permukaan dan border
    halus.
5.  Jangan membuat semua elemen berbentuk pill. Gunakan pill terutama
    untuk filter, badge, dan tombol kecil.
6.  Jangan mengubah layout menjadi template toko online generik yang
    penuh warna.

## 3. Design Tokens

Nilai berikut adalah baseline implementasi. Screenshot tidak menyediakan
nilai warna atau ukuran yang pasti, sehingga token ini merupakan
interpretasi desain dan boleh disesuaikan melalui evaluasi visual.

### 3.1 Color palette

  Token                    Nilai       Penggunaan
  ------------------------ ----------- ----------------------------
  `color-bg`               `#101010`   Background utama
  `color-surface`          `#1B1B1B`   Card dan panel
  `color-surface-raised`   `#292929`   Panel sekunder / hover
  `color-surface-muted`    `#383838`   Ticker dan panel informasi
  `color-text`             `#F7F7F7`   Teks utama
  `color-text-muted`       `#A3A3A3`   Deskripsi dan metadata
  `color-border`           `#3A3A3A`   Border halus
  `color-accent`           `#F5E000`   CTA dan highlight kuning
  `color-accent-hover`     `#DCC900`   Hover aksen
  `color-light-panel`      `#F5F5F2`   Panel hero terang
  `color-dark-text`        `#101010`   Teks pada panel terang
  `color-success`          `#65A879`   Status sukses
  `color-danger`           `#D96A6A`   Status error

Aturan: - Background utama harus tetap gelap. - Kuning adalah aksen,
bukan warna background untuk section besar. - Gunakan warna teks muted
untuk informasi sekunder, bukan untuk judul atau harga utama. - Pastikan
kontras teks dan background dapat dibaca.

### 3.2 Typography

Gunakan font sans-serif modern. Rekomendasi: `Manrope`, `Inter`, atau
font sans-serif lokal yang sudah tersedia. Pilih satu keluarga font
utama dan gunakan konsisten.

  Elemen                  Desktop     Mobile Weight
  -------------------- ---------- ---------- ----------
  Hero heading           48--64px   32--40px 800
  Section heading        32--40px   26--32px 800
  Card title             16--20px   14--16px 700
  Body                   14--16px       14px 400--500
  Caption / metadata     11--13px   11--12px 400--500
  Button                 12--14px   12--14px 600--700

Aturan typography: - Heading menggunakan line-height rapat
(`1.0–1.15`). - Body menggunakan line-height nyaman (`1.45–1.65`). -
Hindari terlalu banyak variasi font weight. - Teks uppercase hanya untuk
label atau heading tertentu. - Jangan memperkecil teks penting hanya
demi meniru screenshot.

### 3.3 Spacing

Gunakan skala spacing Tailwind secara konsisten.

  Kebutuhan                    Ukuran acuan
  ---------------------------- ------------------
  Jarak antar section          56--88px desktop
  Jarak antar section mobile   36--56px
  Padding container desktop    32--48px
  Padding container mobile     16--20px
  Gap grid produk              16--20px
  Padding card                 12--16px
  Gap elemen kecil             8--12px

### 3.4 Radius dan border

-   Panel besar: `rounded-2xl` sampai `rounded-3xl`.
-   Product card: `rounded-xl` atau `rounded-2xl`.
-   Gambar: mengikuti radius card.
-   Input pencarian: `rounded-full`.
-   Tombol utama: `rounded-full`.
-   Badge/filter: `rounded-full`.
-   Border: 1px dengan warna netral gelap dan kontras rendah.

### 3.5 Container

-   Gunakan satu container utama yang konsisten di seluruh halaman.
-   Desktop: lebar maksimum sekitar `1440px`.
-   Beri padding horizontal yang cukup.
-   Mobile: gunakan hampir seluruh lebar viewport dengan gutter 16px.
-   Hindari horizontal overflow, kecuali pada ticker atau carousel yang
    memang dirancang demikian.

## 4. Struktur Homepage

Urutan section homepage mengikuti referensi visual berikut.

### 4.1 Main shell

-   Background halaman: `color-bg`.
-   Konten utama berada dalam container terpusat.
-   Header, hero, katalog, editorial, social media, dan footer memiliki
    ritme spacing yang konsisten.
-   Pada desktop, shell dapat menggunakan panel besar dengan radius
    membulat.
-   Pada mobile, shell harus menyesuaikan viewport dan tidak memaksakan
    lebar desktop.

### 4.2 Header / Navigation

**Struktur:** - Logo/wordmark di sisi kiri. - Navigasi kategori di area
tengah. - Tombol Login dan tombol icon CTA di sisi kanan.

**Perilaku:** - Desktop menampilkan menu horizontal. - Mobile
menggunakan menu toggle/drawer. - Header harus tetap ringkas dan tidak
mengambil terlalu banyak tinggi layar. - Link aktif memiliki indikator
visual yang jelas. - Tombol icon wajib memiliki accessible label.

Kategori pada screenshot merupakan contoh konten visual. Nama kategori
final mengikuti data aplikasi.

### 4.3 Hero section

Desktop menggunakan komposisi dua kolom dengan proporsi tidak sama:

-   Kolom kiri lebih lebar, berisi panel terang dan campaign card.
-   Kolom kanan berisi foto fashion utama dengan ukuran besar.
-   Panel hero kiri memiliki background putih/off-white dengan dekorasi
    garis vertikal yang sangat halus.
-   Headline besar menggunakan teks hitam.
-   Satu kata atau frasa dapat diberi highlight kuning.
-   Search bar berada di bagian bawah headline.
-   Campaign card berada di bawah panel headline.

**Hero image:** - Gunakan foto fashion portrait berkualitas tinggi. -
`object-cover`, dengan focal point yang diatur agar subjek tetap
terlihat. - CTA seperti "Shop now" dapat ditampilkan sebagai overlay. -
Pastikan overlay tidak menutupi wajah atau bagian penting foto.

**Responsive:** - Tablet: pertahankan dua kolom jika ruang mencukupi,
dengan ukuran gambar dan teks lebih kecil. - Mobile: susun menjadi satu
kolom; panel headline, gambar utama, lalu campaign card. - Jangan
mengecilkan dua kolom desktop secara paksa pada layar kecil.

### 4.4 Campaign / Featured collection card

Card promosi menggunakan: - Surface abu-abu gelap. - Foto campaign di
sisi kiri pada desktop. - Judul, jumlah item, dan link di sisi kanan. -
Tombol icon berbentuk lingkaran. - Radius besar.

Pada mobile, gambar dapat diletakkan di atas atau dibuat sebagai
thumbnail di samping teks sesuai ruang yang tersedia.

### 4.5 Category ticker / marquee

-   Strip horizontal berwarna abu-abu.
-   Menampilkan nama kategori dengan pemisah berbentuk bintang kuning.
-   Teks berukuran besar dan memiliki jarak antar item.
-   Jika dibuat bergerak, animasi harus lambat, halus, dan tidak
    mengganggu.
-   Hormati `prefers-reduced-motion`.
-   Jangan membuat ticker menyebabkan halaman memiliki horizontal
    scrollbar.

Jika tidak ada kebutuhan animasi, tampilkan sebagai strip kategori
statis yang dapat di-scroll horizontal.

### 4.6 Product catalog

Section memiliki: - Judul terpusat: "Our Products" atau label sesuai
brand. - Filter kategori berbentuk pill. - Tombol Filter di sisi
kanan. - Grid produk tiga kolom pada desktop. - Tombol Load More di
bawah grid.

**Product card:** - Surface abu-abu gelap. - Gambar produk pada panel
terang. - Gambar menggunakan rasio konsisten (misalnya 4:3 atau 1:1,
dipilih konsisten). - Badge "New" di pojok gambar. - Nama produk. -
Rating dan jumlah review jika data tersedia. - Harga dengan penekanan
visual. - Tombol aksi berbentuk lingkaran di kanan.

**Perilaku katalog:** - Filter kategori mengubah daftar produk yang
ditampilkan. - Filter tambahan dapat dibuka melalui drawer/popover. -
Loading state menggunakan skeleton. - Empty state menampilkan pesan yang
jelas dan opsi reset filter. - Error state menyediakan aksi coba lagi. -
Load More menambahkan produk tanpa menghilangkan posisi scroll secara
tidak perlu. - Harga, rating, stok, dan badge harus berasal dari data
backend; jangan mengarang data.

**Responsive grid:** - Desktop: 3 kolom. - Tablet: 2 kolom. - Mobile: 2
kolom jika gambar dan teks masih terbaca; gunakan 1 kolom untuk viewport
sangat sempit atau card dengan informasi panjang.

### 4.7 Editorial / Brand story

Section editorial menggunakan layout dua bagian: - Foto fashion di satu
sisi. - Panel informasi di sisi lainnya. - Headline besar sebagai pesan
utama brand. - Dua card kecil untuk nilai/keunggulan brand, seperti
Mission dan Sustainability pada referensi.

Gunakan konten brand yang benar-benar tersedia. Jangan mengklaim nilai,
sertifikasi, atau komitmen sustainability yang belum ditetapkan oleh
pemilik bisnis.

### 4.8 Custom design / promotional banner

-   Heading uppercase dan terpusat.
-   Banner foto lebar dengan radius besar.
-   Dapat memiliki overlay CTA atau icon play jika mengarah ke video.
-   Gambar harus memiliki focal point yang sesuai.
-   Jika banner mengarah ke halaman custom order, CTA harus jelas dan
    dapat diakses.

### 4.9 Brand logo strip

-   Background terang.
-   Menampilkan logo brand/partner dalam satu baris pada desktop.
-   Logo menggunakan ukuran visual yang seimbang.
-   Pada mobile, gunakan horizontal scroll atau susunan grid.
-   Jangan memaksakan logo yang tidak memiliki izin atau tidak
    benar-benar menjadi partner.

### 4.10 Social media gallery

-   Heading terpusat.
-   Galeri gambar berbentuk grid horizontal atau carousel.
-   Gambar memiliki rasio portrait.
-   Icon play hanya digunakan jika item benar-benar video.
-   Setiap item memiliki link ke sumber konten yang valid.
-   Pada mobile, galeri dapat di-scroll horizontal dengan indikator yang
    jelas.

### 4.11 Footer

Footer menggunakan panel gelap dengan border halus dan radius besar.

**Kolom:** 1. Brand logo/wordmark, deskripsi singkat, dan newsletter. 2.
Editorial. 3. Get involved. 4. Fashion / company links.

Bagian bawah: - Copyright. - Social media links. - Informasi legal yang
diperlukan.

Newsletter: - Input email. - Tombol submit. - Validasi email. - Feedback
sukses dan gagal. - Jangan menampilkan klaim berlangganan jika proses
backend belum tersedia.

## 5. Responsive Behavior

Gunakan pendekatan mobile-first Tailwind CSS.

  -----------------------------------------------------------------------
  Breakpoint                          Perilaku
  ----------------------------------- -----------------------------------
  Default / mobile                    Satu kolom untuk hero dan
                                      editorial; katalog 1--2 kolom;
                                      navigasi drawer

  `sm`                                Perbaiki ruang card dan grid sesuai
                                      lebar

  `md`                                Katalog 2 kolom; editorial mulai
                                      dapat dua kolom

  `lg`                                Hero dua kolom; katalog 3 kolom;
                                      navigasi desktop

  `xl`                                Container lebih lebar dengan
                                      whitespace lebih lega

  `2xl`                               Batasi max-width; jangan
                                      meregangkan konten tanpa batas
  -----------------------------------------------------------------------

Checklist responsive: - Tidak ada overflow horizontal yang tidak
disengaja. - Tombol dan input mudah disentuh. - Gambar tidak
terdistorsi. - Heading tidak terpotong. - Navigasi tetap dapat
digunakan. - Grid tidak membuat card terlalu sempit. - Modal/filter
drawer sesuai tinggi viewport. - Ticker dan carousel tetap dapat
dioperasikan dengan keyboard.

## 6. Component Guidelines

Bangun komponen yang reusable dan konsisten.

  Komponen             Tanggung jawab
  -------------------- --------------------------------------
  `SiteHeader`         Logo, navigasi, login, mobile menu
  `HeroSection`        Headline, search, hero image
  `CampaignCard`       Featured collection/campaign
  `CategoryTicker`     Strip kategori
  `SectionHeading`     Judul section dan subtitle
  `ProductFilter`      Filter kategori dan filter lanjutan
  `ProductGrid`        Layout daftar produk
  `ProductCard`        Gambar, nama, rating, harga, aksi
  `EditorialSection`   Brand story, mission, sustainability
  `PromoBanner`        Banner promosi/custom design
  `BrandLogoStrip`     Logo brand/partner
  `SocialGallery`      Konten social media
  `NewsletterForm`     Form email
  `SiteFooter`         Link footer dan copyright
  `IconButton`         Tombol icon dengan accessible label
  `Badge`              Label New, Sale, dan status lain

Ketentuan: - Komponen menerima data melalui props. - Hindari duplikasi
markup untuk elemen yang sama. - Pisahkan komponen berdasarkan tanggung
jawab, bukan sekadar memecah setiap elemen kecil. - Jangan menanam data
produk dummy secara permanen di komponen produksi. - Semua tombol harus
memiliki aksi yang nyata atau ditandai sebagai belum aktif selama tahap
development.

## 7. Tailwind CSS Implementation Rules

### 7.1 General

-   Gunakan utility class Tailwind untuk layout, spacing, typography,
    warna, dan responsive.
-   Gunakan design token/theme untuk warna dan nilai yang dipakai
    berulang.
-   Hindari inline style kecuali ada nilai dinamis yang memang berasal
    dari data.
-   Hindari penggunaan arbitrary value berlebihan. Jika nilai dipakai
    berulang, jadikan token.
-   Gunakan class responsive secara mobile-first.
-   Hindari `!important` kecuali ada alasan teknis yang terdokumentasi.
-   Jangan membuat stylesheet global yang menimpa utility Tailwind
    secara tidak terkontrol.

### 7.2 Suggested theme tokens

Sesuaikan sintaks dengan versi Tailwind yang dipakai project. Contoh
berikut menggunakan pendekatan konfigurasi CSS-first Tailwind modern:

``` css
@import "tailwindcss";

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

  --font-sans: "Manrope", "Inter", ui-sans-serif, system-ui, sans-serif;

  --radius-card: 1.25rem;
  --radius-panel: 1.75rem;
}
```

Jika project menggunakan Tailwind CSS v3, pindahkan token tersebut ke
`tailwind.config.js` sesuai format konfigurasi v3. Jangan mencampur
sintaks konfigurasi v3 dan v4.

### 7.3 Example utility patterns

``` html
<!-- Page container -->
<div class="mx-auto w-full max-w-[1440px] px-4 sm:px-6 lg:px-10">

<!-- Dark product card -->
<article class="overflow-hidden rounded-2xl border border-white/5 bg-surface">

<!-- Primary accent button -->
<button class="rounded-full bg-accent px-5 py-3 text-sm font-bold text-black transition hover:bg-accent-hover">

<!-- Muted supporting text -->
<p class="text-sm leading-relaxed text-muted">
```

Contoh di atas adalah pola awal. Sesuaikan dengan token dan versi
Tailwind project.

## 8. Laravel Frontend Integration

Laravel menjadi backend utama dan menyediakan data untuk halaman
storefront.

Rekomendasi struktur Blade (sesuaikan dengan struktur project yang sudah
ada):

``` text
resources/
└── views/
    ├── layouts/
    │   └── app.blade.php
    ├── components/
    │   ├── site-header.blade.php
    │   ├── product-card.blade.php
    │   ├── section-heading.blade.php
    │   └── site-footer.blade.php
    └── pages/
        └── home.blade.php
```

Aturan integrasi: - Layout utama mengatur metadata, font, asset CSS/JS,
dan slot konten. - Partial/component Blade digunakan untuk elemen yang
reusable. - Data produk dan kategori dikirim dari controller atau layer
aplikasi, bukan ditulis permanen di Blade. - Gunakan route bernama
Laravel untuk navigasi internal. - Gunakan CSRF protection untuk form
yang melakukan request. - Validasi input di backend meskipun validasi
frontend sudah tersedia. - Gunakan pagination atau mekanisme load more
yang sesuai dengan endpoint backend. - Untuk gambar produk, gunakan
URL/storage path yang dikelola aplikasi. - Jangan mengasumsikan route,
model, tabel, atau controller tertentu sudah tersedia. Periksa struktur
project sebelum mengimplementasikan.

Jika project menggunakan Inertia, Livewire, Vue, React, atau Svelte,
pertahankan stack yang sudah ada. Dokumen desain ini mengatur UI dan
tidak mengharuskan migrasi teknologi frontend.

## 9. Interaction & UI States

Setiap komponen interaktif harus memiliki state yang jelas.

### Button

-   Default.
-   Hover.
-   Focus-visible.
-   Active.
-   Disabled.
-   Loading bila melakukan request.

### Product card

-   Default.
-   Hover: perubahan halus pada gambar atau tombol.
-   Loading image.
-   Product unavailable bila status tersebut tersedia dari backend.

### Search

-   Input kosong.
-   Input terisi.
-   Loading.
-   Hasil ditemukan.
-   Tidak ada hasil.
-   Error.

### Filter

-   Default.
-   Active filter.
-   Filter drawer terbuka.
-   Filter diterapkan.
-   Reset filter.

### Form

-   Default.
-   Validation error.
-   Submitting.
-   Success.
-   Server error.

Gunakan transisi ringan sekitar 150--250ms. Hindari animasi yang
mengganggu atau memperlambat interaksi.

## 10. Accessibility

-   Gunakan semantic HTML (`header`, `nav`, `main`, `section`,
    `article`, `footer`).
-   Semua input memiliki label.
-   Semua tombol icon memiliki accessible name/`aria-label`.
-   Gambar konten memiliki alt text deskriptif; gambar dekoratif
    menggunakan alt kosong.
-   Pastikan navigasi dapat digunakan dengan keyboard.
-   Gunakan focus ring yang terlihat.
-   Jangan menyampaikan status hanya melalui warna.
-   Hormati `prefers-reduced-motion`.
-   Pastikan kontras teks memadai.
-   Modal/drawer harus memiliki pengelolaan fokus dan dapat ditutup
    dengan keyboard.

## 11. Image & Asset Guidelines

-   Gunakan foto fashion dengan kualitas tinggi dan konsistensi tone.
-   Utamakan gambar portrait untuk model dan produk fashion.
-   Gunakan `object-cover` untuk gambar editorial; tentukan
    `object-position` sesuai focal point.
-   Gunakan rasio gambar yang konsisten dalam satu grid.
-   Optimalkan ukuran file dan gunakan format modern seperti WebP/AVIF
    bila didukung.
-   Gunakan lazy loading untuk gambar di bawah fold.
-   Hero image sebaiknya diprioritaskan agar tampil cepat.
-   Sediakan fallback jika gambar gagal dimuat.
-   Jangan menggunakan gambar referensi sebagai aset produksi tanpa
    memastikan hak penggunaan.

### Asset placeholders

``` text
public/
└── images/
    ├── hero/
    │   └── hero-fashion.webp
    ├── campaigns/
    │   └── featured-collection.webp
    ├── products/
    │   ├── product-01.webp
    │   └── product-02.webp
    ├── editorial/
    │   └── brand-story.webp
    ├── banners/
    │   └── custom-design.webp
    ├── brands/
    └── social/
```

Nama file di atas hanya contoh struktur, bukan aset yang sudah tersedia.

## 12. Content Guidelines

-   Gunakan headline singkat, kuat, dan editorial.
-   Prioritaskan nama produk, harga, dan informasi yang membantu
    keputusan pembelian.
-   Hindari paragraf panjang pada product card.
-   Gunakan format harga yang konsisten dengan mata uang toko.
-   Tampilkan rating/review hanya jika datanya tersedia dan valid.
-   Gunakan CTA yang spesifik, misalnya "Shop now", "View collection",
    atau "Explore products".
-   Jangan menampilkan teks contoh dari screenshot sebagai konten
    permanen tanpa keputusan brand.

## 13. Performance Guidelines

-   Hindari mengirim gambar berukuran terlalu besar.
-   Gunakan responsive image jika diperlukan.
-   Lazy-load gambar non-kritis.
-   Minimalkan JavaScript untuk interaksi sederhana.
-   Hindari layout shift dengan menentukan dimensi/aspect ratio gambar.
-   Gunakan pagination atau load more untuk katalog besar.
-   Pastikan CSS dan JS production build dioptimalkan.
-   Periksa performa pada koneksi mobile.

## 14. Do & Don't

### DO

-   Pertahankan dark editorial look.
-   Gunakan kuning sebagai aksen.
-   Gunakan foto berkualitas tinggi.
-   Buat product card konsisten.
-   Jaga spacing dan alignment antar section.
-   Terapkan responsive mobile-first.
-   Gunakan komponen reusable.
-   Hubungkan aksi UI dengan fungsi aplikasi yang nyata.

### DON'T

-   Jangan mengganti keseluruhan desain menjadi tema putih.
-   Jangan menambahkan banyak warna aksen.
-   Jangan menggunakan gradient mencolok tanpa kebutuhan desain.
-   Jangan menambahkan shadow tebal pada semua card.
-   Jangan membuat typography terlalu kecil.
-   Jangan memaksakan layout desktop ke mobile.
-   Jangan membuat tombol dekoratif yang tidak berfungsi.
-   Jangan mengarang produk, harga, rating, jumlah stok, atau klaim
    brand.
-   Jangan mengubah backend atau struktur database hanya demi mengikuti
    contoh visual.

## 15. Definition of Done --- UI Review Checklist

Sebelum sebuah halaman dinyatakan selesai, periksa:

-   [ ] Background, surface, dan accent sesuai design tokens.
-   [ ] Typography memiliki hierarchy yang jelas.
-   [ ] Container dan spacing konsisten.
-   [ ] Header desktop dan mobile berfungsi.
-   [ ] Hero memiliki komposisi visual yang tepat.
-   [ ] Product grid sesuai breakpoint.
-   [ ] Gambar memiliki rasio dan focal point yang benar.
-   [ ] Filter, search, dan CTA memiliki aksi yang berfungsi.
-   [ ] Loading, empty, error, dan success state tersedia bila relevan.
-   [ ] Footer dan seluruh link dapat digunakan.
-   [ ] Tidak ada horizontal overflow yang tidak disengaja.
-   [ ] Tidak ada error console atau request yang gagal.
-   [ ] Aksesibilitas dasar telah diperiksa.
-   [ ] Tampilan telah diperiksa pada mobile, tablet, dan desktop.

## 16. Instruksi untuk AI Coding Assistant

Saat mengerjakan project ini:

1.  Baca `DESIGN.md` sebelum membuat atau mengubah UI.
2.  Periksa struktur project dan versi Laravel serta Tailwind CSS yang
    benar-benar digunakan.
3.  Ikuti pola arsitektur dan konvensi yang sudah ada; jangan mengganti
    stack tanpa instruksi.
4.  Implementasikan desain berdasarkan section dan component guidelines
    dalam dokumen ini.
5.  Gunakan data backend yang tersedia. Jangan membuat asumsi tentang
    schema database, endpoint, route, atau business logic.
6.  Jika data atau endpoint belum tersedia, gunakan placeholder yang
    jelas pada tahap development dan jelaskan kebutuhan integrasinya.
7.  Jangan menghapus fitur atau logic yang sudah berjalan ketika
    memperbaiki tampilan.
8.  Pastikan responsive dan seluruh state interaksi sebelum
    menyelesaikan pekerjaan.
9.  Jika ada konflik antara implementasi lama dan dokumen ini, jelaskan
    konflik tersebut sebelum melakukan perubahan besar.
10. Setelah perubahan, laporkan file yang dibuat/diubah dan hal yang
    masih membutuhkan integrasi.

------------------------------------------------------------------------

**Design direction summary:**\
A premium dark fashion storefront with bold editorial typography, large
fashion photography, warm off-white hero panels, restrained yellow
accents, rounded product cards, and a clean responsive shopping
experience.
