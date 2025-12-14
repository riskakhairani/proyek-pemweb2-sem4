# Sistem Manajemen Karyawan

Aplikasi web untuk manajemen data karyawan, departemen, biodata, dan gaji yang dibangun dengan **CodeIgniter 4**.

## 📋 Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Struktur Proyek](#struktur-proyek)
- [Penggunaan](#penggunaan)

## ✨ Fitur Utama

- 🔐 **Sistem Autentikasi** - Login dan manajemen pengguna
- 👥 **Manajemen Karyawan** - CRUD data karyawan lengkap
- 🏢 **Manajemen Departemen** - Organisasi data departemen
- 📄 **Data Biodata** - Penyimpanan informasi pribadi karyawan
- 💰 **Manajemen Gaji** - Perhitungan dan pencatatan gaji karyawan
- 📊 **Dashboard Admin** - Panel kontrol untuk administrator
- 🔍 **Pencarian & Filter** - Fitur pencarian dan filtering data

## 🛠️ Persyaratan Sistem

- **PHP** 8.1 atau lebih tinggi
- **Composer** untuk manajemen dependensi
- **MySQL** 5.7 atau lebih tinggi
- **Web Server** (Apache, Nginx, atau built-in PHP server)

### Ekstension PHP yang Diperlukan

- `intl` - Internasionalisasi
- `mbstring` - String multibyte
- `mysqlnd` - MySQL native driver
- `curl` - HTTP requests
- `json` - JSON encoding/decoding (default enabled)

## 📦 Instalasi

1. **Clone atau download proyek ini**
   ```bash
   cd c:\xampp\htdocs\tugasindividu-riskakhairani
   ```

2. **Install dependensi menggunakan Composer**
   ```bash
   composer install
   ```

3. **Update dependensi (opsional)**
   ```bash
   composer update
   ```

## ⚙️ Konfigurasi

1. **Copy file environment**
   ```bash
   copy env .env
   ```
   atau di Windows menggunakan File Explorer

2. **Edit file `.env` dan konfigurasi:**
   ```
   app.baseURL = 'http://localhost:8080/'
   database.default.hostname = localhost
   database.default.database = nama_database
   database.default.username = root
   database.default.password = 
   ```

3. **Jalankan migrasi database** (jika ada)
   ```bash
   php spark migrate
   ```

4. **Jalankan seeding database** (opsional)
   ```bash
   php spark db:seed
   ```

## 📁 Struktur Proyek

```
app/
├── Config/          - Konfigurasi aplikasi
├── Controllers/     - Logika kontrol aplikasi
│   ├── Admin.php
│   ├── Karyawan.php
│   └── Login.php
├── Models/          - Model data
│   ├── BiodataModel.php
│   ├── DepartemenModel.php
│   ├── GajiModel.php
│   └── UserModel.php
└── Views/           - Template HTML
    ├── login.php
    ├── admin/
    └── karyawan/

public/
├── index.php        - Entry point aplikasi
└── assets/          - CSS, JavaScript, gambar, library

tests/               - Unit dan integration tests
vendor/              - Dependensi dari Composer
writable/            - Cache, logs, session, uploads
```

## 🚀 Penggunaan

### Menjalankan Aplikasi

**Menggunakan Built-in PHP Server:**
```bash
php spark serve
```
Aplikasi akan berjalan di `http://localhost:8080`

**Menggunakan XAMPP:**
1. Letakkan proyek di folder `htdocs` XAMPP
2. Akses melalui `http://localhost/tugasindividu-riskakhairani`

### Akses Aplikasi

- **Login Page:** Akses halaman utama untuk login
- **Admin Dashboard:** Panel kontrol setelah login
- **Manajemen Karyawan:** Kelola data karyawan
- **Manajemen Departemen:** Kelola departemen
- **Data Gaji:** Lihat dan kelola data gaji

## ℹ️ Tentang CodeIgniter 4

CodeIgniter adalah framework PHP yang ringan, cepat, dan fleksibel. 
Untuk informasi lebih lanjut, kunjungi [situs resmi CodeIgniter](https://codeigniter.com) dan [dokumentasi lengkap](https://codeigniter.com/user_guide/).

## 📝 Catatan Penting

- Folder `public/` adalah document root yang harus diatur di web server
- Jangan expose folder root proyek ke web server
- Selalu gunakan `.env` untuk konfigurasi sensitif
- Pastikan folder `writable/` memiliki izin tulis yang cukup

## 📄 Lisensi

Lihat file [LICENSE](LICENSE) untuk informasi lisensi.
