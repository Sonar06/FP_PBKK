# Laporan Aplikasi Web: Restoran (Kedai Teras Nya'i)

**Nama: Khairan Cherokee Musthofa** 
**NRP:5025241215**

**URL aplikasi:** https://fp-pbkk-1.wasmer.app/  
**Framework:** CodeIgniter 4  
**Bahasa Pemrograman:** PHP  
**Database:** MySQL   
**Platform Deployment:** Wasmer Edge  
**Source Code:** https://github.com/Sonar06/FP_PBKK 
---

## 1. Deskripsi Umum
Aplikasi web **Kedai Teras Nya'i** adalah sistem informasi dan pemesanan menu berbasis web yang dibangun menggunakan arsitektur **Model-View-Controller (MVC)** pada framework **CodeIgniter 4**. Aplikasi ini menyediakan etalase digital bagi pelanggan untuk melihat menu, membaca informasi kedai, serta memesan melalui keranjang belanja yang terintegrasi dengan Checkout WhatsApp, sekaligus panel admin/operasional untuk mengelola kategori, menu, stok, dan pengguna.

---

## 2. Arsitektur & Struktur Direktori

Struktur utama proyek berada pada direktori `app/` dan `public/`:

- **`app/Config/`**
  - `Routes.php`: Definisi seluruh rute frontend, keranjang, autentikasi, dan panel admin/operasional.
  - `App.php`: Konfigurasi `baseURL` (`https://fp-pbkk-sonar06.wasmer.app/`), `indexPage = ''`, dan `uriProtocol = 'REQUEST_URI'`.
- **`app/Controllers/`**
  - `Home.php`: Menangani halaman publik (`index`, `menu`, `kontak`, `penawaran`, `catering`, `ceritaNyai`, `crewOutlet`, `subscribe`).
  - `ProductController.php`: Pengelolaan tampilan produk publik.
  - `CartController.php`: Manajemen keranjang belanja berbasis session (`index`, `add`, `update`, `remove`, `clear`, `checkoutWa`) dengan validasi stok dan status ketersediaan menu.
  - `AuthController.php`: Proses `login`, `authenticate`, `register`, `store`, dan `logout` menggunakan `password_hash()` dan `password_verify()`.
  - `Admin/DashboardController.php`: Halaman utama panel admin/operasional dan export laporan PDF (`exportPdf`).
  - `Admin/ProductController.php`: CRUD menu/produk, galeri gambar, pembaruan stok, dan export laporan PDF (`exportPdf`).
  - `Admin/CategoryController.php`: CRUD kategori menu dan export laporan PDF (`exportPdf`, khusus `admin`).
  - `Admin/UserController.php`: Manajemen pengguna, perubahan role, dan export laporan PDF (`exportPdf`, khusus `admin`).
- **`app/Libraries/`**
  - `PdfGenerator.php`: Helper pembungkus `dompdf/dompdf` untuk merender view menjadi response PDF serta menghasilkan grafik area/line SVG (`buildAreaChartDataUri`).
- **`app/Filters/`**
  - `AuthFilter.php`: Middleware/filter untuk memeriksa status login (`isLoggedIn`) serta otorisasi berdasarkan role (`admin`, `karyawan`, `customer`).
- **`app/Models/`**
  - `UserModel.php`, `CategoryModel.php`, `ProductModel.php`, `ProductImageModel.php`.
- **`app/Views/`**
  - `frontend/`: Tampilan publik (`layouts/main.php`, `home.php`, `menu.php`, `cart.php`, `kontak.php`, `penawaran.php`, `catering.php`, `cerita_nyai.php`, `crew_outlet.php`).
  - `auth/`: Halaman `login.php` dan `register.php`.
  - `admin/`: Template SB Admin 2 (`layout/template.php`), `dashboard.php`, CRUD `categories/`, `products/`, `users/`, serta template laporan PDF `pdf/` (`layout.php`, `dashboard.php`, `products.php`, `categories.php`, `users.php`).
- **`public/`**
  - Front controller `index.php`, konfigurasi rewrite `.htaccess`, serta aset statis (`assetsss/img/logo.png`, dll.).

---

## 3. Fitur Utama Aplikasi

### A. Halaman Pelanggan (Frontend)
1. **Beranda (`/`)**: Menampilkan menu terlaris (`is_featured = 1`) dan navigasi utama kedai.
2. **Katalog Menu (`/menu`)**: Menampilkan daftar menu berdasarkan kategori beserta harga, status ketersediaan, dan stok.
3. **Keranjang & Checkout WhatsApp (`/cart`)**:
   - Tambah item ke keranjang, ubah jumlah (`update`), hapus item (`remove`), dan kosongkan keranjang (`clear`).
   - Validasi otomatis terhadap `is_available` dan `stock` produk.
   - Checkout menghasilkan ringkasan pesanan untuk dikirim ke WhatsApp (`cart/checkout-wa`).
4. **Halaman Informasi**: Kontak (`/kontak`), Penawaran (`/penawaran`), Catering (`/catering`), Cerita Nya'i (`/cerita-nyai`), dan Crew Outlet (`/crew-outlet`).

### B. Autentikasi & Otorisasi (RBAC)
Aplikasi menggunakan **Role-Based Access Control** dengan 3 peran pada tabel `users`:
- **`customer`**: Mendaftar melalui `/register`, login melalui `/login`, dan berbelanja di frontend.
- **`karyawan`**: Mengakses panel operasional `/admin` untuk melihat dashboard serta mengelola produk dan stok (`products`, `products/update-stock`).
- **`admin`**: Memiliki akses penuh ke seluruh panel `/admin`, termasuk CRUD kategori (`categories`), hapus produk/galeri, dan manajemen pengguna (`users`).

### C. Panel Admin & Operasional (`/admin`)
- **Dashboard (`/admin/dashboard`)**: Ringkasan data operasional kedai, grafik pendapatan & porsi terjual bulanan, serta peringatan stok menipis/habis.
- **Manajemen Produk (`/admin/products`)**: Tambah, ubah, hapus produk, atur status tampil di beranda (`is_featured`), ketersediaan (`is_available`), stok (`stock`), serta unggah/hapus foto galeri.
- **Manajemen Kategori (`/admin/categories`)**: Tambah, ubah, dan hapus kategori produk.
- **Manajemen Pengguna (`/admin/users`)**: Melihat daftar akun, mengubah role (`admin` / `karyawan` / `customer`), dan menghapus pengguna.
- **Laporan PDF (`dompdf/dompdf`)**:
  - Tombol **Export PDF** pada Dashboard (`/admin/dashboard/pdf`, mendukung `?bulan=1..12`), Produk (`/admin/products/pdf`), Kategori (`/admin/categories/pdf`), dan Pengguna (`/admin/users/pdf`).
  - Kop laporan menggunakan logo resmi Kedai Teras Nya'i (`public/assets/img/logo.png`), mendukung filter aktif (`kategori`, `role`, `q`), serta dilengkapi grafik area/line bulanan & harian pada laporan PDF Dashboard.

---

## 4. Struktur Basis Data

Basis data terdiri dari 6 tabel utama yang didefinisikan melalui CodeIgniter Migrations (`2026-12-14-000001` sampai `2026-12-14-000007`) dan `DatabaseSeeder`:

| Tabel | Keterangan | Kolom Utama |
| :--- | :--- | :--- |
| `users` | Data akun pengguna & staf | `id`, `name`, `email` (unique), `password`, `role` (`admin`, `karyawan`, `customer`), `created_at`, `updated_at` |
| `categories` | Kategori menu | `id`, `name`, `slug` (unique), `description`, `created_at`, `updated_at` |
| `products` | Daftar menu/produk | `id`, `category_id` (FK → `categories.id`), `name`, `slug` (unique), `description`, `price`, `stock`, `thumbnail`, `is_featured`, `is_available`, `created_at`, `updated_at` |
| `product_images` | Galeri foto produk | `id`, `product_id` (FK → `products.id`), `image_path`, `is_primary`, `created_at` |
| `orders` | Catatan transaksi/pesanan | `id`, `user_id`, `channel`, `total_items`, `total_amount`, `created_at`, `updated_at` |
| `order_items` | Detail item per pesanan | `id`, `order_id`, `product_id`, `product_name`, `qty`, `price`, `subtotal` |

---

## 5. Daftar Rute Utama (`app/Config/Routes.php`)

| Method | Endpoint | Controller / Aksi | Akses |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `Home::index` | Publik |
| `GET` | `/menu` | `Home::menu` | Publik |
| `GET` | `/kontak`, `/penawaran`, `/catering`, `/cerita-nyai`, `/crew-outlet` | `Home::*` | Publik |
| `GET` / `POST` | `/cart`, `/cart/add/(:num)`, `/cart/update`, `/cart/remove/(:any)`, `/cart/clear`, `/cart/checkout-wa` | `CartController::*` | Publik |
| `GET` / `POST` | `/login`, `/register`, `/logout` | `AuthController::*` | Publik |
| `GET` | `/admin`, `/admin/dashboard` | `Admin\DashboardController::index` | `admin`, `karyawan` |
| `GET` / `POST` | `/admin/products/*` | `Admin\ProductController::*` | `admin`, `karyawan` (hapus khusus `admin`) |
| `GET` / `POST` | `/admin/categories/*` | `Admin\CategoryController::*` | `admin` |
| `GET` / `POST` | `/admin/users/*` | `Admin\UserController::*` | `admin` |

---

## 6. Konfigurasi Deployment (Wasmer Edge)

Aplikasi dideploy ke Wasmer Edge menggunakan runtime PHP dengan konfigurasi berikut:
- **`wasmer.toml`**: Mengatur paket `fp-pbkk-sonar06` dengan dependensi `php/php` (`^8.3`) dan mounting `/app`.
- **`public/.htaccess`**: Mengatur `DirectoryIndex index.php` dan aturan rewrite (`RewriteRule ^$ index.php [L,QSA]` serta `RewriteRule ^(.*)$ index.php [L,QSA]`) agar URL root `/` dan seluruh rute bersih CodeIgniter 4 dapat dijalankan tanpa `index.php` di URL.
- **`public/assetss/img/logo.png`**: Aset statis ditempatkan di dalam `public/` agar dapat diakses langsung oleh web server.

---

## 7. Tampilan Aplikasi (Screenshot)

### A. Halaman Pelanggan (Frontend & Autentikasi)

#### Halaman Beranda (`/`)
![Halaman Beranda](public/assets/screenshoot/beranda.png)

#### Halaman Katalog Menu (`/menu`)
![Halaman Menu](public/assets/screenshoot/menu.png)

#### Halaman Login (`/login`)
![Halaman Login](public/assets/screenshoot/login.png)

#### Halaman Keranjang Belanja (`/cart`)
![Halaman Keranjang](public/assets/screenshoot/cart.png)

---

### B. Panel Admin & Operasional Karyawan (`/admin`)

> **Catatan Hak Akses:** Role **Karyawan** mengakses panel `/admin/dashboard` dan `/admin/products` (kelola menu & stok), sedangkan role **Admin** memiliki akses penuh termasuk `/admin/categories` dan `/admin/users`.

#### Dashboard Admin / Karyawan (`/admin/dashboard`)
![Dashboard Admin](public/assets/screenshoot/admin_dashboard.png)

#### Manajemen Produk & Stok — Admin / Karyawan (`/admin/products`)
![Manajemen Produk](public/assets/screenshoot/admin_products.png)

#### Manajemen Kategori — Khusus Admin (`/admin/categories`)
![Manajemen Kategori](public/assets/screenshoot/admin_categories.png)

#### Manajemen Pengguna — Khusus Admin (`/admin/users`)
![Manajemen Pengguna](public/assets/screenshoot/admin_users.png)

#### Generate PDF
![Hasil PDF](public/assets/screenshoot/hasil_PDF.png)