# Pameran UBM — Rancangan Penyelesaian

## Tujuan
Tugas kuliah ini sudah dikumpulkan. Sekarang project ini diselesaikan supaya layak jadi portofolio di GitHub, karena HR atau perekrut bisa saja membuka repo ini. Ukuran berhasilnya:
- alur lengkap benar-benar berjalan,
- README menjelaskan project dalam satu kali baca,
- repo bersih dari data yang tidak relevan atau tidak pantas.

**Bukan tujuan:** framework baru (Laravel dan sejenisnya), desain ulang tampilan, demo online. Demo online bisa disusulkan nanti.
**Dianggap gagal (walaupun teknisnya jalan):** kode yang tidak bisa dijelaskan pemiliknya saat interview, celah keamanan dasar (SQL injection, XSS, upload file sembarangan), atau data pribadi orang lain yang masih ada di riwayat git.

## Pendekatan
| Pilihan | Untung / rugi | Keputusan |
|---|---|---|
| A. Lanjutkan pakai PHP native + MySQL | Kode yang ada tetap dipakai, mudah dijelaskan, setup cukup XAMPP | **Dipilih** |
| B. Tulis ulang dengan Laravel | Di CV terlihat lebih "industri", tapi hampir semua kode dibuang dan pekerjaan kira-kira 2× | Tidak |
| C. A ditambah hosting gratis | HR tinggal klik, tapi pemilik repo harus membuat akun hosting sendiri | Disusulkan nanti |

## Batasan
- PHP 8.x, MySQL/MariaDB (XAMPP), PDO. Tidak ada dependensi Composer.
- `public/` menjadi web root. Logika bersama ditaruh di `app/`.
- Tampilan dan CSS yang ada tetap dipakai.
- Commit tanpa trailer co-author.
- Riwayat git ditulis ulang supaya `gallery_db.sql` versi lama (berisi database lain dan data pribadi) hilang, lalu di-force push. Pemilik repo sudah menyetujui ini.

## Peran dan alur
Role (dari tabel `roles`): 1 mahasiswa, 2 kurator, 3 admin.

1. **Pengunjung**: melihat Beranda, Visit, Collections, Learn, About.
   - Collections menampilkan karya berstatus `accepted` dari database. Pencarian dengan `search.js` tetap dipakai.
   - Beranda dan Visit menampilkan pameran dari database. Visit membaginya jadi *Sedang berlangsung* dan *Akan datang*.
   - Kartu pameran mengarah ke `exhibition.php?id=…`, yang menampilkan karya-karya di pameran itu.
2. **Mahasiswa**: register (role selalu mahasiswa), login, lalu di `dashboard.php`:
   - unggah karya (judul, topik, deskripsi, nama kreator, gambar),
   - melihat daftar karya sendiri beserta status dan rata-rata nilai,
   - mengedit atau menarik (`withdrawn`) karya selama masih `pending`.
3. **Kurator**: di `curate.php`:
   - melihat karya yang belum ia nilai (status `pending`),
   - memberi nilai 0–100 dan catatan.
   - Setiap kali nilai masuk, `avg_score` dihitung ulang. Status langsung menjadi `accepted` kalau rata-rata ≥ `thresholds.score_threshold` untuk topik itu, dan `rejected` kalau di bawahnya.
4. **Admin**: di `admin.php` dengan tab:
   - **Karya**: ubah status, hapus (file gambarnya ikut dihapus).
   - **Pengguna**: ubah role, hapus. Admin tidak bisa menghapus atau menurunkan role dirinya sendiri.
   - **Topik & batas nilai**: tambah atau ubah topik dan threshold-nya.
   - **Pameran**: buat, ubah, hapus pameran (judul, tanggal mulai, tanggal selesai, lokasi, deskripsi), lalu pilih karya `accepted` yang dipajang.

## Perubahan database (`gallery_db.sql` baru, hanya `gallery_db`)
- Kolom tambahan di `exhibitions`: `end_date DATE`, `description TEXT`.
- Data demo yang bersih:
  - 3 akun demo (admin, kurator, mahasiswa) dengan password yang ditulis di README,
  - beberapa karya `accepted` memakai gambar `col*.png` yang sudah ada,
  - 2–4 pameran.
- Dump lama (apotek, rental mobil, restodb, phpmyadmin) dibuang.

## Keamanan minimum
- Semua query memakai prepared statement (sudah begitu di `auth.php`).
- Semua output di-escape dengan `htmlspecialchars` lewat helper `e()`.
- Token CSRF di setiap form POST.
- `session_regenerate_id` setelah login.
- Upload: jenis file dicek dengan `finfo` (hanya jpg/png/webp), ukuran maksimal 2 MB, nama file acak, disimpan di `public/uploads/`. Isi folder ini di-*gitignore*, kecuali gambar demo.
- Halaman per role dijaga dengan `guard([role])`.

## Struktur file
- `app/`: `config.php`, `db_connect.php`, `auth.php` (sudah ada, dirapikan), `helpers.php` (escape, CSRF, flash message, upload), `partials/header.php` dan `partials/footer.php`. Navbar dan footer saat ini terduplikasi di 5 halaman. Partial header menampilkan Log In/Register atau "Halo, nama · Dashboard · Logout".
- `public/*.html` diganti jadi `public/*.php`. `admin_dashboard.html` diganti `admin.php`.
- `login.php` dan `register.php` memakai CSS yang sudah ada (`style_login.css`, `style_register.css`).

## README
Isinya:
- deskripsi singkat,
- fitur per role,
- teknologi,
- screenshot (Beranda, Collections, dashboard mahasiswa, halaman kurator, admin),
- cara install di XAMPP (import SQL, salin folder, buka URL),
- tabel akun demo,
- struktur folder.

## Keputusan builder (bisa dikoreksi)
- Penilaian hanya satu ronde (`round_num` = 1). Status diputuskan otomatis dari rata-rata semua nilai yang masuk.
- Unggahan langsung terkirim (`is_submitted` = 1). Tidak ada fitur draf.
- Slider di Beranda dan halaman Learn/About tetap statis.
- Gambar sampul pameran memakai gambar karya pertama di pameran itu.
- Rancangan ini disimpan di `docs/design.md`, bukan folder alat bantu, supaya repo tetap rapi untuk dibaca perekrut.
