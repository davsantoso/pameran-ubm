<?php
// Konfigurasi database (DB_NAME bisa di-override lewat environment, dipakai oleh tests/run.php)
return [
    'host' => 'localhost',
    'dbname' => getenv('DB_NAME') ?: 'gallery_db',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4',
];
