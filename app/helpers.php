<?php
// Fungsi kecil yang dipakai di semua halaman.

const UPLOAD_MAX_BYTES = 2 * 1024 * 1024;
const UPLOAD_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $to): never
{
    header("Location: $to");
    exit;
}

// Tanpa argumen: ambil lalu hapus pesan flash. Dengan argumen: simpan pesan.
function flash(?string $message = null, string $type = 'success'): ?array
{
    if ($message !== null) {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
        return null;
    }
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_verify(): void
{
    if (!hash_equals(csrf_token(), $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
}

// Cek file upload dari $_FILES; kembalikan ekstensi yang aman atau lempar RuntimeException.
function validate_upload(array $file): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        throw new RuntimeException('Pilih gambar karya terlebih dahulu.');
    }
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || $file['size'] > UPLOAD_MAX_BYTES) {
        throw new RuntimeException('Ukuran gambar maksimal 2 MB.');
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gagal, coba lagi.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset(UPLOAD_TYPES[$mime])) {
        throw new RuntimeException('Format gambar harus JPG, PNG, atau WEBP.');
    }
    return UPLOAD_TYPES[$mime];
}

// Simpan upload ke public/uploads dengan nama acak; kembalikan path relatif terhadap public/.
function save_upload(array $file): string
{
    $ext = validate_upload($file);
    $name = 'uploads/' . bin2hex(random_bytes(16)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../public/' . $name)) {
        throw new RuntimeException('Gagal menyimpan gambar.');
    }
    return $name;
}

// Hanya hapus file hasil upload; gambar demo di assets/ tidak disentuh.
function delete_upload(?string $path): void
{
    if ($path && str_starts_with($path, 'uploads/') && basename($path) === substr($path, 8)) {
        @unlink(__DIR__ . '/../public/' . $path);
    }
}

function format_date(string $date): string
{
    $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    [$y, $m, $d] = explode('-', substr($date, 0, 10));
    return (int) $d . ' ' . $bulan[(int) $m] . ' ' . $y;
}

function format_date_range(string $start, string $end): string
{
    return $start === $end ? format_date($start) : format_date($start) . ' – ' . format_date($end);
}

function status_label(string $status): string
{
    return ['pending' => 'Menunggu', 'accepted' => 'Diterima', 'rejected' => 'Ditolak', 'withdrawn' => 'Ditarik'][$status] ?? $status;
}
