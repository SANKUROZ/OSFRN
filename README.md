# OSFRN - Online Store (Laravel MVC)

Proyek latihan pengembangan aplikasi web berbasis arsitektur **Model-View-Controller (MVC)** untuk mata kuliah **Pemrograman Web Enterprise**. Implementasi proyek mengikuti materi dari buku *Practical Laravel: Develop Clean MVC Web Applications* (Daniel Correa & Paola Vallejo, 2022) hingga **Chapter 28**.

---

## Informasi Lingkungan (Environment)

Proyek ini dikembangkan dan diuji secara lokal (*localhost*) menggunakan spesifikasi berikut:
* **PHP**: `8.3.33`
* **Laravel Framework**: `13.31.0`
* **Composer**: `2.10.3`
* **Database / Local Server**: XAMPP `3.3.0` / MariaDB `10.4.32` (nama database: `os_frn`)
* **Status Deployment**: Hanya dijalankan pada lingkungan lokal (*tidak di-deploy ke Vercel, GitHub Pages, atau layanan hosting gratis lainnya*).

---

## Penyesuaian Versi Framework (Laravel 9 ke Laravel 13)

Karena buku acuan menggunakan Laravel 9 sedangkan proyek ini dibangun di atas **Laravel 13**, terdapat beberapa penyesuaian struktur tanpa mengubah alur maupun fungsi aplikasi:

1. **Chapter 21 (Authentication & Redirect)**: File `RouteServiceProvider.php` tidak lagi tersedia di Laravel 13. Pengaturan tujuan halaman setelah login/register dilakukan langsung melalui properti `$redirectTo` pada controller, serta pendaftaran middleware pada `LoginController` dan `RegisterController` dipindahkan ke method statis `middleware()`:
   ```php
   protected \$redirectTo = '/';

   public static function middleware(): array
   {
       return [
           new Middleware('guest', except: ['logout']),
           new Middleware('auth', only: ['logout']),
       ];
   }
   ```
2. **Chapter 22 (User Model & Balance)**: Properti `$fillable` pada model `User` ditulis menggunakan atribut PHP (`#[Fillable]`) dengan tambahan kolom `balance`:
   ```php
   #[Fillable(['name', 'email', 'password', 'balance'])]
   ```
3. **Chapter 23 (Admin Middleware)**: File `app/Http/Kernel.php` tidak lagi tersedia di Laravel 13, sehingga `AdminAuthMiddleware` dipanggil langsung sebagai class pada grup rute di `routes/web.php`:
   ```php
   Route::middleware([AdminAuthMiddleware::class])->group(function () {
       // route admin
   });
   ```

---

## Cara Menjalankan Proyek Secara Lokal

1. **Clone repositori ini**
   ```bash
   git clone https://github.com/SANKUROZ/OSFRN.git
   cd OSFRN
   ```

2. **Install dependensi Composer**
   ```bash
   composer install
   ```

3. **Konfigurasi file environment**
   Salin file `.env.example` menjadi `.env`, buat kunci aplikasi, lalu sesuaikan pengaturan koneksi database MySQL/MariaDB (misalnya `DB_DATABASE=os_frn`):
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Jalankan migrasi dan seeder database**
   ```bash
   php artisan migrate --seed
   ```

5. **Buat symbolic link untuk penyimpanan gambar**
   ```bash
   php artisan storage:link
   ```

6. **Jalankan server pengembangan lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## Akun Admin Dummy (Seeder)

Setelah menjalankan `php artisan migrate --seed`, gunakan kredensial berikut untuk mengakses halaman **Admin Panel** (`/admin`):
* **Email**: `KawakazeM4wifu@example.xyz`
* **Password**: `Password12345`
