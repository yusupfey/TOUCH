# PROJECT_FLOW.md --- Fashion & Konveksi E-Commerce

> Core flow dan acuan pengembangan aplikasi website fashion/konveksi.
>
> **Dokumen desain visual:** `DESIGN.md`\
> **Stack:** Laravel + Livewire + Laravel Fortify + Tailwind CSS +
> Docker Compose + Nginx\
> **Model aplikasi:** Public storefront, member shopping area, dan
> administrator dashboard.\
> **Status dokumen:** Initial project blueprint --- kebutuhan yang belum
> diputuskan ditandai sebagai *TBD*.
>
> **Pembaruan 30 November 2026 (keputusan bisnis):**
> 1. Setiap user yang ingin **order wajib login**. Jika belum punya akun,
>    **wajib register terlebih dahulu**.
> 2. **Verifikasi email Gmail wajib** sebelum akun dapat digunakan untuk
>    checkout/order.
> 3. **1 alamat email = 1 akun**. Duplikat email dilarang dan divalidasi
>    di backend.
>
> Keputusan ini menggantikan status TBD pada `§20` No. 10.

------------------------------------------------------------------------

## 1. Tujuan Project

Membangun website fashion/konveksi yang memiliki:

1.  Landing page publik yang kontennya dapat dikelola administrator.
2.  Katalog produk dan halaman detail produk.
3.  Fitur registrasi dan autentikasi member.
4.  Proses belanja dan pemesanan produk.
5.  Pembayaran transfer manual dengan upload bukti transfer.
6.  Dashboard administrator untuk mengelola website, produk, stok,
    order, pendapatan, role, dan testimoni.

Aplikasi harus memiliki storefront yang konsisten dengan `DESIGN.md`,
sementara dashboard administrator tetap menggunakan design language yang
sama tetapi mengutamakan keterbacaan, efisiensi, dan kemudahan
operasional.

## 2. Aturan Dokumen

-   `DESIGN.md` adalah acuan visual utama: warna, typography, spacing,
    radius, komposisi, responsive behavior, dan component guidelines.
-   `PROJECT_FLOW.md` adalah acuan alur bisnis, role, modul, status, dan
    tahapan implementasi.
-   Jangan mengubah stack atau business flow tanpa alasan dan
    persetujuan.
-   Jangan mengasumsikan route, model, tabel, atau fitur sudah tersedia
    sebelum memeriksa project.
-   Jika ada kebutuhan yang belum ditentukan, tandai sebagai TBD dan
    jangan membuat keputusan bisnis seolah-olah sudah disetujui.
-   Perubahan flow harus diperbarui di dokumen ini.

## 3. Technology Stack

  -----------------------------------------------------------------------
  Layer                   Teknologi               Tanggung jawab
  ----------------------- ----------------------- -----------------------
  Backend                 Laravel                 Business logic,
                                                  validation,
                                                  authorization, database

  Frontend                Livewire                Interaksi UI dinamis
                                                  tanpa membangun SPA
                                                  terpisah

  Authentication          Laravel Fortify         Login, register,
                                                  logout, dan fitur
                                                  autentikasi yang
                                                  diaktifkan

  Styling                 Tailwind CSS            Design system dan
                                                  responsive UI

  Web server              Nginx                   Reverse proxy / web
                                                  server untuk aplikasi

  Runtime                 PHP-FPM                 Menjalankan aplikasi
                                                  Laravel

  Container               Docker Compose          Menjalankan service
                                                  aplikasi

  Database                TBD: PostgreSQL atau    Penyimpanan data utama
                          MySQL                   

  File storage            Laravel Filesystem      Foto produk, banner,
                                                  dan bukti transfer
  -----------------------------------------------------------------------

### 3.1 Aturan teknologi

-   Gunakan Laravel sebagai backend dan server-rendered application.
-   Gunakan Livewire untuk komponen interaktif seperti filter,
    pagination, form, modal, dan tabel.
-   Gunakan Laravel Fortify untuk autentikasi. Fortify menangani backend
    authentication flow; tampilan login/register dibuat sesuai
    `DESIGN.md`.
-   Gunakan Tailwind CSS untuk konsistensi UI.
-   Jangan menambahkan framework frontend SPA lain tanpa keputusan baru.
-   Gunakan Laravel validation, policies/gates, middleware, dan Form
    Request bila sesuai kebutuhan.
-   Simpan file melalui Laravel Storage, bukan menyimpan binary file ke
    kolom database.
-   Jangan menaruh credential atau secret di repository.

## 4. User Roles & Access Control

Aplikasi memiliki dua role utama.

### 4.1 Guest

Pengunjung yang belum login.

Hak akses: - Melihat landing page. - Melihat daftar produk. - Melihat
detail produk. - Melihat testimoni yang sudah dipublikasikan. - Melihat
informasi brand dan kontak. - Melakukan register dan login.

Batasan: - Tidak dapat membuat order. Sebelum order, guest **wajib
register** (1 email = 1 akun), **wajib login**, dan **wajib menyelesaikan
verifikasi email Gmail**. - Tidak dapat melihat dashboard member. - Tidak
dapat mengakses dashboard administrator.

### 4.2 Member

User yang sudah memiliki akun dan login.

Hak akses: - Semua akses Guest. - Mengelola profil akun. - Menambahkan
produk ke cart. - Melakukan checkout. - Membuat order. - Melihat riwayat
order miliknya sendiri. - Mengupload bukti transfer untuk order
miliknya. - Melihat status pembayaran dan status order. - Mengirim
testimoni, jika fitur pengiriman testimoni diaktifkan.

Batasan: - Tidak dapat mengakses data order member lain. - Tidak dapat
mengelola produk dan stok. - Tidak dapat mengelola konten landing
page. - Tidak dapat mengubah role atau mengakses administrator
dashboard. - Tidak dapat checkout atau membuat order sebelum email Gmail
terverifikasi.

### 4.3 Administrator

User dengan role administrator.

Hak akses: - Mengakses administrator dashboard. - Mengelola role
administrator/member. - Mengelola data member. - Mengelola order seluruh
member. - Memverifikasi atau menolak bukti transfer. - Mengelola produk,
kategori, harga, gambar, dan stok. - Mengelola konten landing page. -
Mengelola testimoni. - Melihat ringkasan pendapatan. - Mengelola
informasi website yang disediakan dalam modul pengaturan.

Batasan keamanan: - Administrator harus melewati autentikasi dan
authorization. - Semua halaman administrator harus dilindungi
middleware/authorization. - Member tidak boleh mendapatkan akses hanya
dengan mengubah URL. - Perubahan role harus dicatat dan hanya dapat
dilakukan oleh administrator yang berwenang. - Jangan menyediakan
registrasi publik untuk role administrator.

### 4.4 Role matrix

  Modul                       Guest           Member      Administrator
  ---------------------- ---------------- -------------- ---------------
  Landing page                 Read            Read          Manage
  Product catalog              Read            Read          Manage
  Product detail               Read            Read          Manage
  Register / Login             Yes             Yes             Yes
  Profile                       \-             Own        Manage users
  Cart                          \-             Own             \-
  Checkout                      \-             Own             \-
  Order history                 \-             Own             All
  Upload payment proof          \-          Own order        Review
  Product management            \-              \-           Manage
  Stock management              \-              \-           Manage
  Landing page content          \-              \-           Manage
  Testimonials            Read published   Submit / own     Moderate
  Revenue dashboard             \-              \-            Read
  Role management               \-              \-           Manage

Catatan: Guest harus melalui **register → verifikasi email Gmail → login**
sebelum dapat mengakses cart, checkout, dan order. Satu alamat email
hanya terikat pada satu akun.

## 5. Application Sitemap

### 5.1 Public website

``` text
/
├── /products
├── /products/{slug}
├── /about
├── /testimonials
├── /login
└── /register
```

Daftar route di atas adalah usulan URL konseptual, bukan route yang
sudah dibuat.

### 5.2 Member area

``` text
/member
├── /profile
├── /cart
├── /checkout
├── /orders
│   ├── /
│   └── /{order_number}
└── /testimonials
```

### 5.3 Administrator dashboard

``` text
/admin
├── /dashboard
├── /users
│   └── /{user}
├── /roles
├── /orders
│   └── /{order}
├── /payments
│   └── /{payment}
├── /products
│   ├── /create
│   └── /{product}/edit
├── /categories
├── /stock
├── /landing-page
│   ├── /brand-banner
│   ├── /about
│   ├── /featured-products
│   ├── /best-sellers
│   ├── /social-media
│   ├── /testimonials
│   └── /ceo-message
├── /testimonials
└── /settings
```

URL final dapat disesuaikan dengan konvensi project.

## 6. Public Landing Page Flow

Landing page merupakan halaman utama brand. Konten yang tampil harus
berasal dari data yang dikelola administrator, bukan hardcoded permanen.

### 6.1 Urutan section landing page

Urutan section mengikuti `DESIGN.md` dan kebutuhan bisnis:

1.  Header / Navigation.
2.  Brand Banner / Hero.
3.  About / Tentang Brand.
4.  Our Products --- menampilkan maksimal 10 produk pilihan.
5.  Top 10 Best Sellers.
6.  Editorial / Brand Story jika konten tersedia.
7.  Our Social Media.
8.  Testimony / Testimonials.
9.  CEO Friendly Message.
10. Footer.

Catatan: section Editorial/Brand Story mengikuti arahan visual
`DESIGN.md`; konten final dan apakah section ini wajib ditampilkan perlu
dikonfirmasi.

### 6.2 Brand banner / hero

Administrator dapat: - Menambahkan banner. - Mengubah gambar banner. -
Mengubah headline dan deskripsi. - Mengatur CTA text dan tujuan link. -
Mengaktifkan/nonaktifkan banner. - Mengatur urutan jika banner lebih
dari satu.

Alur publik: - Visitor membuka homepage. - Sistem mengambil banner
aktif. - Sistem menampilkan banner sesuai urutan/prioritas. - Jika tidak
ada banner aktif, tampilkan fallback yang disiapkan.

### 6.3 About section

Administrator dapat mengelola: - Judul. - Deskripsi tentang brand. -
Gambar pendukung. - CTA jika diperlukan. - Status tampil/sembunyi.

### 6.4 Our Products --- 10 produk

Aturan: - Homepage menampilkan maksimal 10 produk pilihan yang aktif dan
tersedia untuk ditampilkan. - Administrator dapat menentukan produk
pilihan atau sistem menggunakan aturan yang disepakati. - Tombol "Show
All" mengarah ke halaman `/products`. - Halaman daftar produk
menggunakan pagination. - Pengunjung dapat membuka detail produk.

TBD: - Apakah 10 produk dipilih manual oleh administrator atau otomatis
berdasarkan produk terbaru? - Apakah produk tanpa stok tetap
ditampilkan?

### 6.5 Top 10 Best Sellers

-   Menampilkan maksimal 10 produk terlaris.
-   Perhitungan berdasarkan jumlah unit yang terjual dari order yang
    pembayarannya sudah terverifikasi.
-   Order yang dibatalkan atau pembayarannya ditolak tidak dihitung.
-   Produk yang tidak aktif mengikuti kebijakan visibilitas katalog.

TBD: - Periode perhitungan: sepanjang waktu, bulanan, atau rentang yang
dapat dipilih. - Apakah ranking menggunakan jumlah unit atau total nilai
penjualan. Rekomendasi awal: jumlah unit terjual.

### 6.6 Our Social Media

Administrator dapat mengelola: - Nama platform. - URL akun atau
konten. - Thumbnail/gambar. - Jenis konten (image/video) bila
diperlukan. - Urutan tampil. - Status aktif.

Website menampilkan konten aktif. Link eksternal harus menggunakan URL
yang valid.

### 6.7 Testimony

Alur: 1. Member mengirim testimoni melalui member area jika fitur submit
diaktifkan. 2. Testimoni masuk ke status pending. 3. Administrator
memeriksa isi dan identitas pengirim. 4. Administrator menyetujui atau
menolak. 5. Hanya testimoni approved/published yang tampil di landing
page. 6. Administrator dapat mengubah status publikasi atau menghapus
konten sesuai kebijakan.

Guest hanya dapat membaca testimoni yang dipublikasikan.

### 6.8 CEO Friendly Message

Administrator dapat mengelola: - Nama/jabatan yang ditampilkan. - Foto
CEO atau perwakilan brand. - Judul pesan. - Isi pesan. - Status
tampil/sembunyi.

Jangan menampilkan data atau kutipan CEO yang belum disediakan dan
disetujui pemilik bisnis.

## 7. Product Catalog & Product Detail

### 7.1 Product catalog

Fitur: - Daftar produk aktif. - Pagination. - Search produk. - Filter
kategori. - Filter harga jika dibutuhkan. - Sorting produk jika
dibutuhkan. - Informasi harga dan status ketersediaan. - Link menuju
detail produk.

Semua filter harus dapat digunakan bersama pagination tanpa
menghilangkan parameter filter.

### 7.2 Product detail

Informasi minimum: - Nama produk. - Slug. - Deskripsi. - Foto produk. -
Harga. - Kategori. - Pilihan varian jika tersedia. - Ukuran jika produk
menggunakan ukuran. - Informasi ketersediaan stok. - Jumlah pembelian. -
Tombol add to cart.

TBD: - Apakah semua produk fashion menggunakan varian ukuran/warna? -
Apakah produk konveksi menggunakan pilihan ukuran dan jumlah per
ukuran? - Apakah produk dapat dipesan ketika stok kosong
(pre-order/custom order)?

### 7.3 Product and stock model

Untuk fashion retail, stok idealnya dapat dicatat per varian, misalnya
kombinasi ukuran dan warna.

Contoh konsep:

``` text
Product
└── Product Variant
    ├── Size
    ├── Color
    ├── SKU
    ├── Price (jika berbeda)
    └── Stock
```

Untuk produk konveksi berdasarkan pesanan custom, kebutuhan stok bahan
dan kapasitas produksi bisa berbeda dari stok produk jadi. Jangan
mencampur keduanya sebelum model operasional diputuskan.

## 8. Authentication & Registration Flow

Gunakan Laravel Fortify sebagai backend authentication.

### 8.1 Register

``` text
Guest
  |
  v
Open Register Page
  |
  v
Fill Registration Form
  |
  v
Laravel Validation
  |
  +---- Invalid ----> Show Validation Error
  |
  v
Create User
  |
  +---- Email sudah terdaftar ----> Tolak (1 email = 1 akun)
  |
  v
Assign Default Role: MEMBER
  |
  v
Kirim Link Verifikasi ke Email Gmail
  |
  +---- Belum verifikasi ----> Tampilkan halaman "Cek email Anda"
  |                             (belum boleh order)
  v
Verifikasi Email Gmail (WAJIB)
  |
  v
Login
  |
  v
Member Area / Cart / Checkout
```

Aturan: - Registrasi publik hanya menghasilkan role member. - Role
administrator tidak boleh dipilih dari form register. - Password harus
diproses menggunakan mekanisme hashing Laravel. - **Satu alamat email
hanya boleh dipakai oleh satu akun**; validasi unik dilakukan di backend
dan didukung unique constraint pada tabel `users`. - **Verifikasi email
Gmail wajib** dan tidak opsional. - User yang belum verifikasi tidak
boleh melakukan checkout/order. - Setelah register, redirect mengikuti
konfigurasi authentication flow dan mengarahkan ke halaman verifikasi.

### 8.2 Login

``` text
User
  |
  v
Login Page
  |
  v
Submit Email + Password
  |
  v
Laravel Fortify Authentication
  |
  +---- Failed ----> Show Error
  |
  v
Check User Status / Authorization
  |
  +---- Administrator ----> Admin Dashboard
  |
  +---- Member ------------> Member Area
```

Aturan: - Redirect berdasarkan role yang tersimpan di server. - Jangan
mempercayai role dari request browser. - User nonaktif tidak boleh login
atau mengakses area terlindungi sesuai kebijakan. - User dengan email
belum terverifikasi boleh login, tetapi **tidak boleh checkout/order**
sampai verifikasi Gmail selesai. - Gunakan session security bawaan
Laravel. - Logout harus mengakhiri session dengan benar.

### 8.3 Fortify configuration scope

Aktifkan hanya fitur Fortify yang dibutuhkan, misalnya: - Login. -
Registration. - Logout. - Password reset. - **Email verification (WAJIB
— Gmail)**. - Password confirmation jika dibutuhkan untuk aksi sensitif.

UI Fortify dibuat menggunakan Blade + Livewire + Tailwind CSS sesuai
`DESIGN.md`.

### 8.4 Order wajib login dan verifikasi email

``` text
Guest / Member belum login melihat produk
  |
  v
Klik "Beli" / "Checkout"
  |
  +---- Belum login ----------> Halaman Login
  |                              |
  |                              +---- Belum punya akun ----> Register
  |                                                            |
  |                                                            v
  |                                                Verifikasi email Gmail
  |                                                            |
  +--------------------- Login <-------------------------------+
                              |
                              v
                   Email terverifikasi?
                              |
                    +---------+---------+
                    |                   |
                  Tidak                Ya
                    |                   |
                    v                   v
         Halaman verifikasi      Cart / Checkout / Order
```

Aturan: - Setiap order **harus dibuat oleh user yang sudah login**. -
Guest tidak boleh membuat order dengan cara apa pun, termasuk langsung
memanggil endpoint. - Jika guest belum punya akun, **wajib register
terlebih dahulu**, lalu verifikasi email Gmail, lalu login. - Middleware
`auth` dan `verified` wajib dipasang pada cart, checkout, dan seluruh
endpoint pembuatan order. - Pengecekan juga dilakukan di backend/service
layer, bukan hanya menyembunyikan tombol di UI.

### 8.5 Verifikasi Gmail dan 1 email = 1 akun

- Verifikasi email wajib dikirim ke alamat Gmail yang didaftarkan saat
  register.
- Satu alamat email hanya boleh terikat pada **satu akun**. Registrasi
  dengan email yang sudah ada harus ditolak.
- Gunakan validasi `unique` Fortify/Laravel **dan** unique constraint
  pada tabel `users`; jangan hanya mengandalkan validasi frontend.
- Email yang belum terverifikasi tidak boleh digunakan untuk order,
  upload bukti transfer, atau aksi member lainnya yang sensitif.
- Sediakan aksi kirim ulang link verifikasi dan penanganan tautan
  kedaluwarsa.
- Administrator tidak boleh mendaftarkan akun dengan email duplikat
  untuk mengabaikan aturan ini.

## 9. Member Shopping Flow

### 9.1 Add to cart

``` text
Member opens Product Detail
  |
  v
Select Variant / Size / Color (if applicable)
  |
  v
Enter Quantity
  |
  v
Validate Product Availability
  |
  v
Add to Cart
  |
  v
Cart Updated
```

Aturan: - Hanya member yang **sudah login dan email Gmail-nya terverifikasi**
yang dapat menambah produk ke cart. - Guest yang menekan tombol beli
diarahkan ke login; jika belum punya akun, wajib register dan verifikasi
email terlebih dahulu. - Cart harus terkait dengan member yang login. -
Validasi ulang harga dan stok dilakukan di server. - Jangan
mempercayai harga atau total dari browser. - Jika stok berubah,
tampilkan informasi dan minta member menyesuaikan cart.

### 9.2 Checkout

``` text
Member opens Cart
  |
  v
Review Items and Quantities
  |
  v
Enter / Confirm Customer Data
  |
  v
Enter Shipping Address
  |
  v
Select Shipping Method (TBD)
  |
  v
Review Order Summary
  |
  v
Submit Order
  |
  v
Server Revalidates Price and Stock
  |
  +---- Invalid ----> Return to Cart with Message
  |
  v
Create Order + Order Items
  |
  v
Generate Order Number
  |
  v
Show Payment Instructions
```

Aturan akses: endpoint checkout dilindungi middleware `auth` dan
`verified`. Guest tidak boleh mengakses checkout secara langsung;
sistem mengalihkan ke login/register, lalu ke verifikasi email Gmail
sebelum order dibuat.

TBD: - Apakah pengiriman menggunakan kurir, pickup, atau keduanya? -
Apakah biaya kirim dihitung manual administrator atau menggunakan
integrasi pihak ketiga? - Apakah alamat disimpan sebagai beberapa alamat
member?

### 9.3 Cart rules

-   Member dapat menambah, mengubah jumlah, dan menghapus item.
-   Cart menampilkan subtotal dan ringkasan.
-   Harga checkout dihitung ulang oleh backend.
-   Produk/varian nonaktif tidak dapat dibeli.
-   Jumlah pembelian tidak boleh melebihi stok yang tersedia, kecuali
    kebijakan pre-order mengizinkan.
-   Cart kosong tidak dapat di-checkout.

## 10. Order & Manual Bank Transfer Flow

Pembayaran menggunakan transfer bank manual dan upload bukti transfer.

### 10.1 Order lifecycle

Status order yang disarankan:

  Status                   Arti
  ------------------------ -----------------------------------
  `PENDING_PAYMENT`        Order dibuat, menunggu pembayaran
  `WAITING_VERIFICATION`   Bukti transfer sudah diupload
  `PAID`                   Pembayaran telah diverifikasi
  `PROCESSING`             Pesanan sedang diproses
  `SHIPPED`                Pesanan dikirim, nomor resi tercatat
  `COMPLETED`              Pesanan selesai
  `REJECTED_PAYMENT`       Bukti transfer ditolak
  `CANCELLED`              Order dibatalkan

Aturan: - Status harus diubah melalui business logic backend. -
Perubahan status harus tercatat. - Jangan membiarkan member mengubah
status order sendiri, **kecuali** konfirmasi penerimaan `SHIPPED → COMPLETED`
(keputusan 1 Desember 2026, §10.5). - `REJECTED_PAYMENT` berarti bukti pembayaran
ditolak; member dapat mengupload ulang selama order masih memenuhi
kebijakan pembayaran. - Order yang sudah `PAID` tidak boleh kembali ke
`PENDING_PAYMENT` melalui aksi biasa. - Kebijakan pembatalan setelah
pembayaran harus ditetapkan.

### 10.2 Payment lifecycle

  Status pembayaran   Arti
  ------------------- --------------------------------------------------
  `UNPAID`            Belum ada bukti pembayaran terverifikasi
  `PROOF_UPLOADED`    Bukti transfer sudah dikirim
  `VERIFIED`          Administrator menyetujui pembayaran
  `REJECTED`          Administrator menolak bukti
  `REFUNDED`          Dana dikembalikan, jika proses refund diterapkan

### 10.3 Upload proof of payment

``` text
Member opens Order Detail
  |
  v
Order Status = PENDING_PAYMENT / REJECTED_PAYMENT
  |
  v
Show Bank Account Instructions
  |
  v
Member Uploads Transfer Proof
  |
  v
Validate File Type, Size, and Ownership
  |
  v
Store File in Private Storage
  |
  v
Payment Status = PROOF_UPLOADED
  |
  v
Order Status = WAITING_VERIFICATION
  |
  v
Notify / Show in Admin Payment Queue
```

Aturan keamanan: - Bukti transfer hanya dapat diupload oleh pemilik
order. - Validasi MIME type dan ukuran file di server. - Batasi format
file yang diperbolehkan (misalnya JPG, PNG, WebP, PDF sesuai
keputusan). - Simpan bukti transfer di private storage. - Jangan membuat
URL publik permanen untuk bukti transfer. - File hanya dapat diakses
user yang berwenang. - Jangan menganggap upload bukti berarti pembayaran
berhasil.

**Keputusan implementasi 1 Desember 2026 (Phase 5):**

1. Format bukti yang diterima: JPG, JPEG, PNG, WebP, dan PDF. Ukuran
   maksimal 5 MB. Validasi dilakukan di server (`mimes` + `max`).
2. File disimpan pada disk privat `local` di
   `storage/app/private/payment-proofs` dengan nama hasil generate, bukan
   nama asli dari browser.
3. Satu order memiliki satu catatan `payments`; setiap unggahan ulang
   membuat baris `payment_proofs` baru. Versi terakhir yang dipakai sebagai
   bukti aktif, sehingga riwayat unggahan tetap dapat ditelusuri.
4. Upload hanya tersedia ketika status order `PENDING_PAYMENT` atau
   `REJECTED_PAYMENT`. Setelah status `WAITING_VERIFICATION`, `PAID`, atau
   `CANCELLED`, member tidak dapat mengunggah ulang.
5. Pratinjau bukti hanya lewat endpoint yang memeriksa ownership (member)
   atau role administrator. Tidak ada tautan statis publik.
6. `verified_by` dan `verified_at` dicatat untuk approve **dan** reject
   sebagai identitas administrator yang memproses; `rejection_reason`
   wajib diisi saat menolak.
7. Setiap transisi status order yang berkaitan dengan pembayaran dicatat
   di `order_status_histories`. Pengurangan/reservasi stok sengaja belum
   dilakukan karena menunggu keputusan TBD No. 4.
8. Notifikasi masih TBD (No. 11): perubahan status belum mengirim email
   atau pesan lain, hanya tampil di UI dan audit trail.

### 10.4 Administrator verification

``` text
Administrator opens Payment Queue
  |
  v
Open Order + Payment Proof
  |
  v
Check Transfer Amount, Date, and Reference
  |
  +---- Reject ----> Enter Rejection Reason
  |                    |
  |                    v
  |                 Payment = REJECTED
  |                 Order = REJECTED_PAYMENT
  |
  +---- Approve ---> Payment = VERIFIED
                       |
                       v
                    Order = PAID
                       |
                       v
                 Record Verified By + Time
```

-   Administrator harus memasukkan alasan saat menolak bukti transfer.
-   Catat administrator yang melakukan verifikasi dan waktu verifikasi.
-   Hindari verifikasi ganda untuk pembayaran yang sama.
-   Setelah pembayaran terverifikasi, order masuk ke proses pemenuhan.

### 10.5 Order fulfillment

``` text
PAID
  |
  v  (admin input nomor resi → tombol "Kirim")
SHIPPED
  |
  v  (admin ATAU member pemilik → "Selesaikan pesanan")
COMPLETED
```

**Keputusan implementasi 1 Desember 2026 (melengkapi Phase 5/6):**

1. Status `SHIPPED` ditambahkan sebagai status "dalam pengiriman". Status
   `PROCESSING` tetap tersedia untuk keperluan persiapan internal, tetapi
   bukan prasyarat untuk `SHIPPED`.
2. Nomor resi disimpan di kolom `orders.tracking_number`, bersama
   `shipped_at` dan `completed_at`. Nomor resi wajib diisi administrator
   saat tombol "Kirim" ditekan pada order berstatus `PAID`.
3. Tombol "Selesaikan pesanan" tersedia untuk **administrator** dan
   **member pemilik order** ketika status `SHIPPED`. Keduanya mengubah
   status menjadi `COMPLETED`; member dengan demikian dapat mengonfirmasi
   penerimaan.
4. Setiap transisi (`PAID → SHIPPED`, `SHIPPED → COMPLETED`) dicatat di
   `order_status_histories` beserta user yang melakukan aksi.
5. Aksi admin per status: `PENDING_PAYMENT` → "Lihat pesanan" (status
   berubah otomatis menjadi `WAITING_VERIFICATION` saat member mengunggah
   bukti); `WAITING_VERIFICATION` → "Periksa pembayaran" (verifikasi
   mengubah status menjadi `PAID`); `PAID` → "Kirim"; `SHIPPED` →
   "Selesaikan pesanan".
6. Daftar pesanan administrator menggunakan pagination dengan batas
   20 data per halaman, dapat dicari (nomor order, nama, email) dan
   difilter status tanpa menghilangkan parameter saat pindah halaman.

## 11. Stock Management

Administrator memiliki akses untuk: - Melihat stok per produk/varian. -
Menambah stok. - Mengurangi stok. - Melakukan stock adjustment. -
Melihat riwayat perubahan stok. - Melihat stok menipis. - Menonaktifkan
varian yang tidak dijual.

### 11.1 Stock movement

Setiap perubahan stok harus memiliki catatan: - Produk/varian. - Jenis
pergerakan: masuk, keluar, adjustment, reservasi, pelepasan reservasi. -
Jumlah perubahan. - Stok sebelum. - Stok sesudah. - Alasan. - User yang
melakukan perubahan. - Timestamp.

### 11.2 Stock deduction policy

Kebijakan pengurangan stok harus konsisten agar tidak terjadi
overselling.

Rekomendasi awal: - Ketika order dibuat, stok dapat direservasi untuk
jangka waktu pembayaran yang ditentukan. - Jika pembayaran tidak
dilakukan hingga batas waktu, reservasi dilepas dan order dibatalkan
sesuai kebijakan. - Ketika pembayaran diverifikasi, reservasi
dikonfirmasi menjadi pengurangan stok final. - Jika sistem tidak
menggunakan reservasi, pengurangan stok harus dilakukan pada satu titik
yang disepakati dan dikunci secara transaksional.

**TBD:** Tentukan apakah stok dikurangi saat order dibuat atau saat
pembayaran diverifikasi. Jangan mengimplementasikan dua mekanisme
sekaligus.

### 11.3 Stock safety

-   Gunakan database transaction untuk operasi stok dan order.
-   Gunakan row locking/locking strategy yang sesuai ketika beberapa
    user membeli varian yang sama.
-   Cegah stok menjadi negatif.
-   Semua adjustment manual harus memiliki alasan dan audit trail.

## 12. Administrator Dashboard

Dashboard hanya untuk role administrator.

### 12.1 Dashboard overview

Menampilkan ringkasan: - Total order. - Order menunggu pembayaran. -
Bukti transfer menunggu verifikasi. - Order sedang diproses. - Order
selesai. - Total pendapatan terverifikasi. - Ringkasan penjualan per
periode. - Produk dengan penjualan tertinggi. - Produk dengan stok
menipis.

Semua angka harus dihitung dari data backend, bukan angka statis.

### 12.2 Revenue definition

Untuk menghindari angka pendapatan yang keliru:

-   **Gross order value:** nilai total order yang dibuat.
-   **Verified revenue:** nilai pembayaran yang telah diverifikasi.
-   **Refund:** nilai dana yang dikembalikan jika refund
    diimplementasikan.
-   **Net revenue:** definisi final perlu disepakati, terutama jika ada
    biaya kirim, diskon, pajak, atau refund.

Rekomendasi awal dashboard: tampilkan `Verified Revenue` secara terpisah
dari `Total Order Value`.

Filter laporan: - Hari ini. - 7 hari. - Bulan ini. - Rentang tanggal.

TBD: - Apakah laporan pendapatan berdasarkan tanggal pembayaran
diverifikasi atau tanggal order dibuat? - Apakah pendapatan harus
dikurangi refund, diskon, atau biaya lain?

### 12.3 User & role management

Administrator dapat: - Melihat daftar member. - Melihat detail akun. -
Mengaktifkan/nonaktifkan akun. - Mengubah role sesuai hak akses. -
Melihat tanggal registrasi. - Melihat ringkasan order member.

Aturan: - Jangan mengizinkan perubahan role melalui mass assignment yang
tidak terkontrol. - Cegah penghapusan atau penurunan role administrator
terakhir. - Perubahan role dan status user harus dicatat. - Jangan
memberikan akses administrator melalui registrasi publik.

### 12.4 Order management

Administrator dapat: - Melihat seluruh order. - Search order
number/member. - Filter status dan tanggal. - Membuka detail order. -
Melihat item, varian, kuantitas, harga snapshot, alamat, dan
ringkasan. - Memeriksa bukti transfer. - Memverifikasi/menolak
pembayaran. - Memperbarui status fulfillment sesuai alur. - Melihat
riwayat status.

Daftar order memakai pagination 20 data per halaman; pencarian dan filter
status tetap tersimpan ketika berpindah halaman. Aksi fulfillment: `PAID`
→ input nomor resi → `SHIPPED`; pada `SHIPPED` administrator dapat
menyelesaikan order (member pemilik juga dapat melakukan konfirmasi
penerimaan). Detail ada di §10.5.

### 12.5 Product management

Administrator dapat: - Membuat produk. - Mengubah produk. - Menghapus
atau mengarsipkan produk sesuai aturan data order. - Mengelola foto
produk. - Mengelola kategori. - Mengatur harga. - Mengatur status
aktif/nonaktif. - Mengelola varian, ukuran, warna, dan SKU jika
digunakan. - Menentukan produk pilihan homepage. - Melihat ringkasan
penjualan dan stok.

Aturan: - Simpan snapshot nama produk, SKU/varian, dan harga pada order
item agar riwayat order tidak berubah ketika master produk diedit. -
Produk yang pernah digunakan pada order sebaiknya
dinonaktifkan/diarsipkan daripada dihapus permanen. - Validasi harga dan
stok di backend.

### 12.6 Stock management

Administrator dapat: - Melihat stok semua produk/varian. - Melakukan
stock in. - Melakukan stock out. - Melakukan adjustment. - Melihat stock
movement. - Melihat daftar stok menipis. - Melakukan pencarian
berdasarkan nama produk/SKU.

### 12.7 Landing page management

Administrator dapat mengontrol konten: - Brand banner. - About. -
Featured Our Products. - Top 10 Best Sellers configuration. - Social
media. - Testimonials. - CEO Friendly Message. - Editorial/brand story
bila digunakan.

Setiap content block sebaiknya memiliki: - Title. - Content/data yang
relevan. - Image/media jika dibutuhkan. - Display order. -
Active/published status. - Created by / updated by. - Timestamp.

Gunakan preview sebelum publish bila memungkinkan.

### 12.8 Testimonial management

Administrator dapat: - Melihat semua testimoni. - Filter
pending/approved/rejected. - Membuka detail. - Approve. - Reject dengan
alasan internal bila diperlukan. - Mengubah status publikasi. -
Menghapus atau menyembunyikan konten sesuai kebijakan.

Hanya konten yang disetujui dan aktif yang boleh tampil di public
website.

## 13. Core Data Entities (Conceptual)

Daftar ini adalah konsep domain, bukan instruksi untuk langsung membuat
migration. Nama tabel dan relasi final harus mengikuti pemeriksaan
project dan keputusan implementasi.

  Entity                     Tujuan
  -------------------------- ---------------------------------------------
  `users`                    Akun guest/member/admin yang terdaftar
  `roles`                    Role administrator dan member
  `products`                 Master produk
  `categories`               Kategori produk
  `product_images`           Media produk
  `product_variants`         Varian ukuran/warna/SKU jika digunakan
  `stock_movements`          Audit perubahan stok
  `carts`                    Cart member
  `cart_items`               Item cart
  `orders`                   Header transaksi
  `order_items`              Snapshot item, varian, harga, dan kuantitas
  `payments`                 Catatan pembayaran
  `payment_proofs`           Metadata file bukti transfer
  `order_status_histories`   Audit perubahan status order
  `landing_page_sections`    Konten section landing page
  `banners`                  Data banner
  `social_links`             Social media links/content
  `testimonials`             Testimoni member
  `site_settings`            Pengaturan website yang disepakati

Catatan: - Laravel Fortify tidak mengharuskan tabel role tertentu.
Role/authorization merupakan bagian dari desain aplikasi. - Jika
kebutuhan role berkembang, pertimbangkan permission granular. Untuk
scope awal, role administrator/member sudah cukup. - Jangan membuat
seluruh tabel di atas sekaligus tanpa memeriksa kebutuhan relasi dan
business rules. - Data pembayaran, order, dan stok memerlukan audit
trail yang dapat ditelusuri.

## 14. File Storage Structure

Contoh struktur penyimpanan melalui Laravel Filesystem:

``` text
storage/app/
├── public/
│   ├── products/
│   ├── banners/
│   ├── testimonials/
│   └── social-media/
└── private/
    └── payment-proofs/
```

Aturan: - Produk dan banner yang memang untuk publik dapat disajikan
melalui storage public. - Bukti transfer harus private. - File upload
harus divalidasi. - Nama file disimpan secara aman dan tidak menggunakan
nama asli user sebagai path. - Lakukan pembatasan ukuran dan jenis
file. - Tentukan backup dan retention policy.

## 15. Docker & Nginx Deployment Flow

### 15.1 Expected services

``` text
Browser
   |
   v
Nginx Container
   |
   v
PHP-FPM / Laravel Container
   |
   +----> Database Container / External Database
   |
   +----> Storage Volume
```

Service yang mungkin digunakan:

  Service       Fungsi
  ------------- ---------------------------------------------------
  `nginx`       HTTP entry point dan web server
  `app`         Laravel + PHP-FPM
  `db`          Database jika database dijalankan di Compose
  `queue`       Laravel queue worker jika proses async diperlukan
  `scheduler`   Laravel scheduled tasks jika digunakan

Redis belum menjadi kebutuhan wajib dalam scope awal ini. Tambahkan
hanya jika ada kebutuhan cache, queue, atau session yang telah
diputuskan.

### 15.2 Docker rules

-   Gunakan Docker Compose untuk menjalankan service.
-   Nginx harus meneruskan request PHP ke PHP-FPM.
-   Document root Nginx harus mengarah ke folder `public` Laravel.
-   Jangan expose port database ke jaringan publik tanpa kebutuhan.
-   Simpan data database pada persistent volume.
-   Simpan file upload pada volume/storage persisten.
-   Gunakan environment variable untuk konfigurasi sensitif.
-   Pisahkan konfigurasi development dan production.
-   Jalankan migration secara terkontrol pada deployment.
-   Pastikan permission `storage` dan `bootstrap/cache` benar.
-   Jangan menjalankan `APP_DEBUG=true` pada production.
-   Pastikan trusted proxy, HTTPS, cookie, dan session dikonfigurasi
    benar di belakang Nginx/proxy.

### 15.3 Production deployment flow

``` text
Build / Pull Application Image
  |
  v
Prepare Environment Variables
  |
  v
Start / Update Docker Services
  |
  v
Check Nginx and PHP-FPM Health
  |
  v
Run Database Migration (controlled)
  |
  v
Build / Publish Frontend Assets
  |
  v
Clear / Rebuild Laravel Cache as required
  |
  v
Verify Login, Storefront, Upload, and Admin Access
  |
  v
Production Ready
```

Langkah deployment final harus mengikuti Dockerfile, Compose file, dan
pipeline yang benar-benar digunakan.

## 16. Security & Audit Requirements

-   Semua input divalidasi di backend.
-   Gunakan CSRF protection.
-   Gunakan authorization pada setiap aksi sensitif.
-   Terapkan ownership check untuk cart, order, dan payment proof.
-   Jangan percaya total harga dari browser.
-   Gunakan database transaction untuk checkout, pembayaran, dan
    perubahan stok.
-   Batasi file upload dan simpan bukti transfer secara private.
-   Jangan menampilkan error stack trace pada production.
-   Gunakan rate limiting pada login/register dan endpoint sensitif.
-   Terapkan **1 email = 1 akun** dengan unique constraint di database
    dan validasi unik di backend.
-   Verifikasi email Gmail wajib sebelum order; gunakan
    middleware `auth` + `verified` pada cart, checkout, dan endpoint order.
-   Simpan audit untuk perubahan role, pembayaran, stok, dan status
    order.
-   Jangan mencatat password, token, atau secret ke log.
-   Gunakan policy untuk memastikan administrator dan member hanya
    melakukan aksi sesuai kewenangan.

## 17. Notification & Queue

Notifikasi dapat ditambahkan untuk: - Order berhasil dibuat. - Bukti
transfer berhasil diupload. - Pembayaran diverifikasi. - Bukti transfer
ditolak. - Order diproses. - Order selesai.

Channel notifikasi (email, database notification, WhatsApp, dan lainnya)
masih TBD.

Jika pengiriman email/notifikasi memerlukan proses asynchronous, gunakan
Laravel Queue. Tentukan queue driver dan worker di Docker Compose saat
fitur tersebut diaktifkan.

## 18. Development Phases

Implementasikan secara bertahap agar setiap fase dapat diuji sebelum
melanjutkan.

### Phase 0 --- Project Foundation

-   [ ] Periksa versi Laravel, PHP, Livewire, Fortify, dan Tailwind.
-   [ ] Siapkan Docker Compose.
-   [ ] Siapkan Nginx dan PHP-FPM.
-   [ ] Siapkan koneksi database.
-   [ ] Pastikan storage dan permission.
-   [ ] Buat `DESIGN.md` dan `PROJECT_FLOW.md` di root project.
-   [ ] Pastikan aplikasi dapat diakses melalui Nginx.

**Output:** Laravel berjalan stabil di Docker.

### Phase 1 --- Authentication & Authorization

-   [ ] Integrasi Laravel Fortify.
-   [ ] Halaman login.
-   [ ] Halaman register.
-   [ ] Logout.
-   [ ] Password reset sesuai scope.
-   [ ] Default role member saat registrasi.
-   [ ] Verifikasi email Gmail wajib (aktifkan `emailVerification` Fortify).
-   [ ] 1 email = 1 akun (validasi unik + unique constraint `users`).
-   [ ] Kirim ulang link verifikasi & penanganan tautan kedaluwarsa.
-   [ ] Role administrator/member.
-   [ ] Middleware/policy untuk admin dan member.
-   [ ] Middleware `auth` + `verified` untuk cart/checkout/order.
-   [ ] Redirect berdasarkan role.
-   [ ] Pengujian akses langsung URL terlarang.

**Output:** Guest, member, dan administrator memiliki akses sesuai role.

### Phase 2 --- Public Storefront

-   [ ] Layout utama sesuai `DESIGN.md`.
-   [ ] Header dan navigation.
-   [ ] Brand banner.
-   [ ] About section.
-   [ ] Our Products maksimal 10 item.
-   [ ] Product catalog dengan pagination.
-   [ ] Product detail.
-   [ ] Top 10 Best Sellers.
-   [ ] Social media section.
-   [ ] Testimonials section.
-   [ ] CEO Friendly Message.
-   [ ] Footer.
-   [ ] Responsive mobile/tablet/desktop.

**Output:** Public website dapat menampilkan konten dari backend.

### Phase 3 --- Product & Stock Management

-   [ ] CRUD kategori.
-   [ ] CRUD produk.
-   [ ] Upload dan pengelolaan gambar produk.
-   [ ] Pengelolaan harga.
-   [ ] Pengelolaan varian jika diperlukan.
-   [ ] Pengelolaan stok.
-   [ ] Stock movement audit.
-   [ ] Status produk aktif/nonaktif.
-   [ ] Pemilihan produk homepage.

**Output:** Administrator dapat mengelola katalog dan stok.

### Phase 4 --- Member Shopping

-   [ ] Member profile.
-   [ ] Cart.
-   [ ] Add/update/remove cart item.
-   [ ] Checkout.
-   [ ] Data alamat.
-   [ ] Perhitungan total di backend.
-   [ ] Validasi harga dan stok.
-   [ ] Pembuatan order.
-   [ ] Guard order: guest wajib register → verifikasi email Gmail → login.
-   [ ] Order history.
-   [ ] Order detail.

**Output:** Member dengan email Gmail terverifikasi dapat membuat order.

### Phase 5 --- Manual Payment

-   [ ] Informasi rekening tujuan.
-   [ ] Upload bukti transfer.
-   [ ] Private storage untuk bukti transfer.
-   [ ] Payment queue administrator.
-   [ ] Preview bukti transfer yang aman.
-   [ ] Approve/reject pembayaran.
-   [ ] Rejection reason.
-   [ ] Audit verifikasi.
-   [ ] Riwayat pembayaran member.

**Output:** Siklus pembayaran manual dapat berjalan.

### Phase 6 --- Order Fulfillment & Revenue

-   [ ] Admin order management.
-   [ ] Update status pemrosesan.
-   [ ] Status selesai.
-   [ ] Order status history.
-   [ ] Dashboard ringkasan order.
-   [ ] Verified revenue.
-   [ ] Filter laporan berdasarkan periode.
-   [ ] Top selling products.
-   [ ] Stock low alert.

**Output:** Administrator dapat mengelola order dan memantau pendapatan.

### Phase 7 --- Landing Page CMS & Testimonials

-   [ ] Admin banner management.
-   [ ] Admin about management.
-   [ ] Featured products management.
-   [ ] Best sellers configuration.
-   [ ] Social media management.
-   [ ] CEO message management.
-   [ ] Testimonial moderation.
-   [ ] Preview dan publish status.
-   [ ] Validasi konten dan media.

**Output:** Konten landing page dapat diatur tanpa mengubah source code.

### Phase 8 --- Quality Assurance & Production

-   [ ] Test authentication dan authorization.
-   [ ] Test checkout dan perhitungan harga.
-   [ ] Test concurrency/stock consistency.
-   [ ] Test upload bukti transfer.
-   [ ] Test verifikasi pembayaran.
-   [ ] Test dashboard revenue.
-   [ ] Test seluruh halaman responsive.
-   [ ] Test akses private file.
-   [ ] Test backup database dan storage.
-   [ ] Test Docker restart dan persistence.
-   [ ] Test production build.
-   [ ] Review security dan error logging.

**Output:** Aplikasi siap dipublikasikan setelah seluruh kriteria lulus.

## 19. Minimum Acceptance Criteria

Project dianggap memenuhi scope awal jika:

1.  Guest dapat melihat landing page dan katalog.
2.  Landing page menggunakan visual guideline `DESIGN.md`.
3.  Member dapat register dan login melalui Fortify.
4.  Registrasi publik selalu menghasilkan role member.
5.  Administrator dapat login dan mengakses dashboard.
6.  Member tidak dapat mengakses administrator dashboard.
7.  Administrator dapat mengelola produk dan stok.
8.  Homepage menampilkan maksimal 10 produk pilihan.
9.  Halaman seluruh produk memiliki pagination.
10. Member dapat membuat order.
11. Member dapat mengupload bukti transfer untuk order miliknya.
12. Administrator dapat memverifikasi atau menolak bukti transfer.
13. Status order dan pembayaran memiliki riwayat.
14. Dashboard menampilkan pendapatan berdasarkan pembayaran
    terverifikasi.
15. Administrator dapat mengelola konten landing page.
16. Administrator dapat memoderasi testimoni.
17. File bukti transfer tidak dapat diakses publik.
18. Aplikasi berjalan melalui Docker + Nginx.
19. Layout berfungsi di desktop, tablet, dan mobile.
20. Guest tidak dapat order; wajib register, verifikasi email Gmail, dan
    login terlebih dahulu.
21. Satu alamat email hanya terikat pada satu akun (duplikat ditolak).
22. Member dengan email belum terverifikasi tidak dapat checkout atau
    membuat order.

## 20. Decisions Required Before Full Implementation

Hal berikut belum ditentukan dalam kebutuhan awal. Jangan mengunci
implementasi sebelum keputusan dibuat.

  ------------------------------------------------------------------------
                           No. Keputusan             Status
  ---------------------------- --------------------- ---------------------
                             1 Database PostgreSQL   TBD
                               atau MySQL            

                             2 Produk retail saja    TBD
                               atau termasuk custom  
                               order konveksi        

                             3 Varian ukuran, warna, TBD
                               dan SKU               

                             4 Stok dikurangi saat   TBD
                               order dibuat atau     
                               pembayaran            
                               diverifikasi          

                             5 Batas waktu           TBD
                               pembayaran dan        
                               auto-cancel           

                             6 Pengiriman kurir,     TBD
                               pickup, atau keduanya 

                             7 Perhitungan ongkir    TBD

                             8 Periode Top 10 Best   TBD
                               Sellers               

                             9 Produk homepage       TBD
                               dipilih manual atau   
                               otomatis              

                            10 Verifikasi email      DIPUTUSKAN (30 Nov 2026):
                               Fortify                wajib via Gmail; 1 email
                                                      = 1 akun; email belum
                                                      verifikasi tidak boleh
                                                      order

                            11 Channel notifikasi    TBD

                            12 Kebijakan refund dan  TBD
                               pembatalan            

                            13 Definisi final        TBD
                               pendapatan bersih     

                            14 Apakah member dapat   TBD
                               submit testimoni      
  ------------------------------------------------------------------------

## 21. Instructions for AI Coding Assistant

Saat melanjutkan pengembangan project:

1.  Baca `PROJECT_FLOW.md` dan `DESIGN.md` terlebih dahulu.
2.  Periksa struktur repository dan file yang sudah ada sebelum membuat
    file baru.
3.  Verifikasi versi Laravel, Livewire, Fortify, Tailwind, PHP, dan
    database dari project aktual.
4.  Pertahankan Docker + Nginx sebagai cara menjalankan aplikasi.
5.  Gunakan Blade + Livewire untuk UI interaktif sesuai stack yang
    ditentukan.
6.  Gunakan Fortify untuk authentication backend; jangan membuat sistem
    login paralel.
7.  Implementasikan role dan authorization di backend, bukan hanya
    menyembunyikan menu.
8.  Jangan mengarang tabel, kolom, route, controller, atau business rule
    yang belum diperiksa.
9.  Jangan mengubah atau menghapus fitur yang sudah berjalan tanpa
    memahami dampaknya.
10. Gunakan database transaction untuk proses order, payment
    verification, dan stock movement.
11. Jangan mempercayai harga, total, role, ownership, atau status yang
    dikirim browser.
12. Ikuti `DESIGN.md` untuk seluruh visual storefront dan gunakan pola
    visual konsisten pada dashboard.
13. Implementasikan berdasarkan development phases. Selesaikan dan uji
    satu fase sebelum berpindah ke fase berikutnya.
14. Jika ada keputusan TBD yang menghalangi implementasi, tanyakan satu
    keputusan yang paling penting sebelum melanjutkan.
15. Setelah pekerjaan, laporkan file yang dibuat/diubah, alur yang sudah
    berjalan, test yang dilakukan, dan pekerjaan yang belum selesai.

------------------------------------------------------------------------

## 22. Project Direction Summary

Aplikasi ini adalah fashion/konveksi e-commerce dengan tiga area:

-   **Public storefront:** landing page editorial dark luxury, brand
    content, product catalog, dan social proof.
-   **Member area:** authentication, shopping cart, checkout, order
    history, dan upload bukti transfer.
-   **Administrator dashboard:** user/role management, product & stock,
    order/payment verification, revenue, landing page CMS, dan
    testimonial moderation.

**Visual source of truth:** `DESIGN.md`\
**Business-flow source of truth:** `PROJECT_FLOW.md`
