# Stella Library — Sistem Informasi Perpustakaan Digital (Laravel)

Aplikasi manajemen perpustakaan dan katalog e-book berbasis web yang dibangun menggunakan framework **Laravel** untuk memenuhi Tugas Akhir Mata Kuliah **Pemrograman Website** (Dosen Pengampu: Yulian Ansori, S.Kom., M.Kom.).

## Anggota Kelompok

1. **SITI MARIATUL QIBTIAH** — 3337250133 *(Konsep Aplikasi, Basis Data, Fitur Pengunjung & Halaman Katalog)*
2. **DIMAS SETIAWAN** — 3337250022 *(Mode Baca & Dashboard Anggota)*
3. **LEANDRA VITA SATRIA** — 3337250088 *(Dashboard Administrator & Sirkulasi)*
4. **RAFI DWI RADITHYA** — 3337250083 *(Arsitektur Kode Laravel, Routing, Eloquent ORM, & Blade)*

## Link Video Presentasi
- **YouTube:** [Tonton Video Presentasi Stella Library](https://youtu.be/mLOmbI6Q3fQ?si=3FigpTkhJNAbKoRY)

---

## Fitur Utama Aplikasi
1. **Katalog Publik & Pencarian Buku (`/`):** Menampilkan daftar koleksi buku beserta kategori, pengarang, dan indikator stok secara *real-time* (`Tersedia` / `Stok Habis`) dengan fitur pencarian berdasarkan judul, pengarang, maupun kategori.
2. **Mode Baca E-Book Dua Tahap:**
   - **Pratinjau Sinopsis (`/buku/{id}/sinopsis`):** Terbuka untuk pengunjung umum tanpa login.
   - **Pembaca PDF Layar Penuh (`/buku/{id}/baca`):** Dilindungi autentikasi (`middleware('auth')`), hanya dapat diakses setelah pengguna login.
3. **Autentikasi & Manajemen Peran (`/login`, `/register`, `/logout`):** Registrasi akun baru menyimpan kredensial ke tabel `users` sekaligus profil akademik mahasiswa ke tabel `anggota` menggunakan `DB::transaction`, serta memisahkan hak akses `admin` dan `anggota`.
4. **Dashboard Anggota (`/user/dashboard`):**
   - Statistik ringkas (total riwayat pinjam, sedang aktif/menunggu, dan sudah dikembalikan) serta profil mahasiswa.
   - **Pengingat Pengembalian Buku Otomatis:** Menghitung selisih hari jatuh tempo menggunakan `Carbon` untuk menampilkan peringatan jika peminjaman mendekati atau melewati batas pengembalian.
   - Riwayat peminjaman dan fitur pembatalan pengajuan berstatus `Menunggu` dengan pengembalian stok otomatis.
5. **Dashboard Administrator (`/admin/dashboard`):**
   - **Manajemen Sirkulasi:** Menyetujui peminjaman (otomatis mengisi tanggal pinjam dan jatuh tempo 7 hari), menolak pengajuan (stok kembali +1), dan mencatat pengembalian buku (stok kembali +1).
   - **Manajemen Koleksi Buku (CRUD + Upload PDF):** Menambah buku baru, mengunggah file e-book `.pdf` ke folder `public/e-book/`, mengedit data buku, dan menghapus buku.

## Implementasi Teknis Laravel
- **Routing & Middleware (`routes/web.php`):** Pengelompokan rute publik dan rute terproteksi `middleware('auth')` dengan *named routes*.
- **Eloquent ORM (`app/Models/`):** Relasi `hasOne` dan `belongsTo` antar model `User`, `Anggota`, `Buku`, dan `Peminjaman`, disertai transaksi database (`DB::transaction` & `lockForUpdate`) untuk menjaga konsistensi stok.
- **Blade Templating (`resources/views/`):** Antarmuka dinamis menggunakan direktif `@auth`, `@guest`, `@foreach`, `@csrf`, serta *method spoofing* `@method('PUT')` dan `@method('DELETE')`.

---

## Panduan Instalasi & Menjalankan Project

### Prasyarat
- PHP >= 8.2 (XAMPP atau Laragon)
- Composer
- MySQL / MariaDB

### Langkah-Langkah Instalasi
1. **Clone repository ini:**
   ```bash
   git clone [https://github.com/USERNAME_KAMU/stella-laravel.git](https://github.com/USERNAME_KAMU/stella-laravel.git)
   cd stella-laravel
   ```

2. **Instal dependency Laravel menggunakan Composer:**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi `.env` dan buat application key:**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. **Sesuaikan pengaturan database dan sesi di dalam file `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=perpus
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   QUEUE_CONNECTION=sync
   CACHE_STORE=file
   ```

5. **Setup Basis Data (`perpus`):**
   - Buka `http://localhost/phpmyadmin` dan buat database baru bernama **`perpus`**.
   - Pilih tab **Import** dan unggah file **`database/perpus.sql`** yang tersedia di dalam proyek ini.
   - *(Opsional jika menggunakan database kosong)* Jalankan perintah migrasi:
     ```bash
     php artisan migrate --seed
     ```

6. **Jalankan server pengembangan Laravel:**
   ```bash
   php artisan config:clear
   php artisan serve
   ```
   Buka browser dan akses **`http://127.0.0.1:8000`**.
