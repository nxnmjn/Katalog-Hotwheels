# Hotwheels Collector

Aplikasi web manajemen barang koleksi hobi diecast (Hotwheels Collector) berbasis Laravel untuk membantu kolektor mencatat daftar koleksi pribadi, memantau perbandingan Harga Beli vs estimasi harga jual saat ini (Harga Gorengan), kondisi barang, kategori kendaraan, serta daftar target buruan (Wishlist) beserta budget-nya.

## Nama Anggota Kelompok
| No | Nama Lengkap | NIM |
| :--- | :--- | :--- | :--- |
| 1 | Raihan Raksaguna | 10123107 |
| 2 | Najwa Nurul Aziz | 10124158 |

## Konsep & Alur Penjelasan Aplikasi

Aplikasi ini mengadopsi konsep Manajer Barang Koleksi / Hobi (Diecast) — yaitu katalog pribadi untuk kolektor mencatat aset koleksinya sekaligus merencanakan buruan berikutnya dengan struktur CRUD berbasis 4 tabel utama yang saling berelasi.

```text
Registrasi / Login Kolektor
        │
        ▼
    Dashboard  ──► Ringkasan Total Koleksi, Total Harga Beli, Estimasi Harga Gorengan & Wishlist Aktif
        │
        ├──► Kelola Kategori   ──► Tambah / Edit / Hapus kategori diecast (JDM, Supercar, dll.)
        ├──► Kelola Koleksi    ──► Catat item, kondisi, harga beli vs gorengan, & selisih untung/rugi
        ├──► Kelola Wishlist   ──► Catat target buruan, budget, prioritas, & status (Belum/Booked/Dapat)
        └──► Profil Akun       ──► Ubah data kolektor (Nama, Email, No HP), password, atau hapus akun
```

## Struktur Database & Relasi (4 Tabel Utama)

Aplikasi menggunakan Eloquent ORM dengan relasi antar 4 tabel utama berikut:

1. `kolektor` (Model: `App\Models\Kolektor`)
   Menyimpan akun kolektor yang digunakan untuk autentikasi (`NamaKolektor`, `Email`, `Password`, `NoHp`).
   - Relasi: `hasMany` ke `koleksi` dan `wishlists`.
2. `kategori` (Model: `App\Models\Kategori`)
   Menyimpan pengelompokan jenis kendaraan diecast (`nama_kategori` unik, `deskripsi`).
   - Data awal via `KategoriSeeder`: *Sport Car / Supercar*, *JDM / Classic Car*, *Motorcycle*, *Truck / Big Vehicle*, dan *Fantasy*.
   - Relasi: `hasMany` ke `koleksi` dan `wishlists`.
3. `koleksi` (Model: `App\Models\Koleksi`)
   Menyimpan detail diecast milik kolektor (`kolektor_id`, `kategori_id`, `nama_item`, `TahunRilis`, `kondisi`, `HargaBeli`, `HargaGorengan`, `catatan`).
   - Pilihan kondisi: `Card Mint`, `Loose`, `Card Rusak`, `Custom`.
   - Relasi: `belongsTo` ke `Kolektor` dan `Kategori`.
4. `wishlists` (Model: `App\Models\Wishlist`)
   Menyimpan target item yang sedang dicari beserta rencana budget-nya (`kolektor_id`, `kategori_id`, `nama_wishlist`, `budget`, `prioritas`, `status`, `catatan`).
   - Pilihan prioritas: `Tinggi`, `Sedang`, `Rendah`.
   - Pilihan status: `Belum`, `Booked`, `Dapat`.
   - Relasi: `belongsTo` ke `Kolektor` dan `Kategori`.

## Fitur Utama & Cara Penggunaan
### 1. Autentikasi & Profil Kolektor
- Buka halaman utama (`/`) — sistem otomatis mengarahkan ke halaman Login (`/login`).
- Jika belum punya akun, klik Sign Up (`/register`) untuk mendaftarkan `NamaKolektor`, `Email`, `NoHp` (opsional), dan `Password`.
- Setelah masuk, klik nama kolektor di pojok kanan atas navbar untuk membuka halaman Profil (`/profile`) guna memperbarui data profil, mengganti password, atau menghapus akun.
- Tersedia pula fitur Forgot Password (`/forgot-password`) dan Logout (`POST /logout`).

### 2. Dashboard Ringkasan (`/dashboard`)
- Menampilkan statistik pribadi kolektor yang sedang login:
  - Total Koleksi (jumlah item milik kolektor).
  - Total Harga Beli (akumulasi modal pembelian koleksi).
  - Estimasi Harga Gorengan (akumulasi perkiraan harga jual saat ini).
  - Wishlist Aktif / Kategori (jumlah wishlist yang belum berstatus `Dapat` dan total kategori tersedia).
- Menampilkan tabel 5 Koleksi Terbaru beserta tombol pintas `+ Tambah Koleksi` dan `+ Tambah Wishlist`.

### 3. CRUD Koleksi Diecast (`/koleksi`)
- Lihat Koleksi: Menampilkan daftar koleksi milik akun yang sedang login saja, lengkap dengan nama item, tahun rilis, catatan, badge kondisi, harga beli, harga gorengan, dan perhitungan Selisih otomatis (`+Rp` hijau jika untung/impas, `-Rp` merah jika rugi).
- Tambah Koleksi (`/koleksi/create`): Isi form item, pilih kategori, tahun rilis, kondisi, harga beli, harga gorengan, dan catatan lalu simpan.
- Edit & Hapus: Klik Edit (`/koleksi/{id}/edit`) untuk memperbarui data atau Hapus untuk menghapus item dengan konfirmasi.

### 4. CRUD Kategori (`/kategori`)
- Halaman terpadu 1 layar: form Tambah / Edit Kategori berada di sebelah kiri dan tabel daftar kategori di sebelah kanan.
- Validasi otomatis memastikan `nama_kategori` wajib diisi dan tidak duplikat.
- Klik Edit pada baris kategori untuk mengubah data pada form yang sama, atau Hapus untuk menghapus kategori. *(Catatan: menghapus kategori akan ikut menghapus koleksi/wishlist yang terikat pada kategori tersebut karena relasi `onDelete('cascade')`).*

### 5. CRUD Wishlist Buruan (`/wishlist`)
- Lihat Wishlist: Menampilkan daftar target diecast milik kolektor beserta kategori, budget (`Rp`), badge Prioritas, dan badge Status.
- Tambah & Edit Wishlist (`/wishlist/create` & `/wishlist/{id}/edit`): Menggunakan form terpadu (`wishlist/form.blade.php`) untuk mengisi atau memperbarui nama wishlist, kategori, budget, prioritas, status, dan catatan.
- Hapus Wishlist: Klik Hapus pada item yang diinginkan.

### 6. Keamanan & Otorisasi
- Seluruh halaman inti (`/dashboard`, `/koleksi`, `/kategori`, `/wishlist`, `/profile`) dilindungi middleware `auth`.
- Semua form `POST`, `PUT`, `PATCH`, dan `DELETE` dilindungi token CSRF (`@csrf`).
- Validasi input dijalankan di sisi server pada setiap controller dan form request.
- Otorisasi kepemilikan data: kolektor hanya dapat melihat, mengedit, dan menghapus data Koleksi dan Wishlist miliknya sendiri (akses ke data milik kolektor lain ditolak dengan HTTP `403`).

---

## Teknologi yang Digunakan

- Backend: PHP `^8.3`, Laravel Framework `^13.17`, Laravel Breeze `^2.4`
- Frontend: Blade Templates, Bootstrap `5.3.3`, Tailwind CSS & Alpine.js (auth & profil), Vite `^8.0`
- Database: MySQL (`db_hotweels`) untuk aplikasi, SQLite `:memory:` untuk pengujian PHPUnit
- Testing & Code Style: PHPUnit `^12.5`, Laravel Pint `^1.27`

---

## Cara Menjalankan Aplikasi (Lokal)

### Prasyarat
- PHP >= 8.3 (dengan ekstensi PDO MySQL, OpenSSL, Mbstring, Fileinfo, Tokenizer, XML, Ctype, JSON)
- Composer
- Node.js & NPM
- MySQL / MariaDB (misalnya lewat Laragon atau XAMPP)

### Langkah Instalasi

1. Clone repository dan masuk ke direktori project
   ```bash
   git clone <URL_REPOSITORY_GITHUB>
   cd Katalog-Hotweels
   ```

2. Install dependensi PHP dan JavaScript
   ```bash
   composer install
   npm install
   npm run build
   ```

3. Konfigurasi file environment (`.env`)
   Salin `.env.example` menjadi `.env`, lalu buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Buka file `.env`, lalu sesuaikan nama aplikasi dan koneksi database MySQL kamu:
   ```env
   APP_NAME="Hotwheels Collector"

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_hotweels
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   > Catatan: Pastikan file `.env` tidak pernah di-commit/upload ke GitHub (sudah terdaftar di `.gitignore`).

4. Buat database & jalankan migrasi + seeder
   Buat database bernama `db_hotweels` di MySQL (via phpMyAdmin / HeidiSQL / terminal MySQL), lalu jalankan:
   ```bash
   php artisan migrate --seed
   ```
   Perintah di atas akan membuat seluruh tabel termasuk `kolektor`, `kategori`, `koleksi`, dan `wishlists`, sekaligus mengisi 5 kategori awal dari `KategoriSeeder`.

5. Jalankan server aplikasi
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000` (atau melalui virtual host Laragon jika dikonfigurasi).

---

## Menjalankan Pengujian (Testing)

Project ini dilengkapi Feature Test PHPUnit untuk autentikasi, profil, dashboard, koleksi, kategori, dan wishlist (berjalan di SQLite in-memory sesuai `phpunit.xml`):

```bash
php artisan test
# atau
vendor/bin/phpunit
```
