# Pameran UBM — Website Pameran Seni Digital

Website pameran karya seni mahasiswa Universitas Bunda Mulia. Mahasiswa mengunggah karya, kurator memberi nilai, karya yang lolos tampil di galeri publik, dan admin menyusun pameran dari karya-karya tersebut.

Dibangun dengan **PHP 8 native + MySQL (PDO)**, tanpa framework, sebagai proyek mata kuliah lalu dilanjutkan sampai seluruh alurnya berjalan.

![Beranda](docs/screenshots/beranda.jpg)

## Fitur

| Peran | Yang bisa dilakukan |
|---|---|
| **Pengunjung** | Melihat koleksi karya yang lolos kurasi (dengan pencarian), daftar pameran berlangsung / akan datang / arsip, dan detail tiap pameran. |
| **Mahasiswa** | Daftar akun, unggah karya (gambar + deskripsi + topik), memantau status dan nilai, mengedit atau menarik karya selama belum dinilai. |
| **Kurator** | Menilai karya yang menunggu (0–100 + catatan). Karya otomatis **diterima** jika rata-rata nilainya ≥ threshold topik, dan **ditolak** jika di bawahnya. |
| **Admin** | Mengelola status dan menghapus karya, mengubah role atau menghapus pengguna, mengatur topik beserta threshold nilainya, serta membuat pameran dan memilih karya yang dipajang. |

### Keamanan
- Semua query memakai *prepared statement* (aman dari SQL injection).
- Semua output di-escape (aman dari XSS).
- Setiap form POST dilindungi token CSRF.
- Password di-hash dengan bcrypt, dan ID sesi diperbarui setelah login.
- Upload gambar dicek dari isi filenya (bukan ekstensi), hanya JPG/PNG/WEBP, maksimal 2 MB, dan disimpan dengan nama acak.
- Setiap halaman dibatasi sesuai role.

## Tangkapan Layar

| Koleksi | Pameran |
|---|---|
| ![Collections](docs/screenshots/collections.jpg) | ![Pameran](docs/screenshots/pameran.jpg) |
| **Dashboard mahasiswa** | **Halaman kurasi** |
| ![Dashboard mahasiswa](docs/screenshots/dashboard-mahasiswa.jpg) | ![Kurasi](docs/screenshots/kurasi.jpg) |
| **Admin: karya** | **Admin: pameran** |
| ![Admin karya](docs/screenshots/admin-karya.jpg) | ![Admin pameran](docs/screenshots/admin-pameran.jpg) |

## Menjalankan di Komputer Sendiri

Kebutuhan: [XAMPP](https://www.apachefriends.org/) (PHP 8.1+ dan MySQL/MariaDB).

1. Clone repo ini ke `C:\xampp\htdocs\pameran-ubm`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, lalu impor file `gallery_db.sql`. Database `gallery_db` dibuat otomatis beserta data demo.
4. Buka `http://localhost/pameran-ubm/public/`.

Jika user atau password MySQL Anda berbeda, ubah di `app/config.php`.

Alternatif tanpa Apache: `php -S localhost:8000 -t public`, lalu buka `http://localhost:8000`.

### Akun Demo

Semua akun memakai password **`password123`**.

| Role | Email |
|---|---|
| Admin | `admin@pameran.test` |
| Kurator | `kurator@pameran.test` |
| Mahasiswa | `mahasiswa@pameran.test` |

### Menjalankan Tes

```bash
php tests/run.php
```

Tes membuat database sementara `gallery_test` (butuh MySQL lokal), menguji aturan kurasi, validasi upload, dan helper, lalu menghapus database itu kembali.

## Struktur Folder

```
app/                logika bersama (tidak bisa diakses langsung dari browser)
  auth.php          login, register, guard per role
  curation.php      aturan penilaian & keputusan diterima/ditolak
  helpers.php       escape, CSRF, flash message, upload
  queries.php       query yang dipakai beberapa halaman
  partials/         header, footer, kartu karya/pameran, tab admin
public/             web root
  index.php, visit.php, collections.php, exhibition.php, learn.php, about.php
  login.php, register.php, logout.php
  dashboard.php     mahasiswa
  curate.php        kurator
  admin.php         admin
  assets/           CSS & gambar
  uploads/          gambar karya yang diunggah (tidak masuk git)
tests/run.php       tes otomatis
gallery_db.sql      skema + data demo
docs/design.md      rancangan fitur
```

## Skema Database

`users` (dengan `roles`) → `artworks` (per `topics`, dengan `thresholds`) → `curation_scores` (nilai per kurator) → `exhibitions` + `exhibition_items` (karya yang dipajang).
