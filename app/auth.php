<?php
session_start();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/helpers.php';

const ROLE_MAHASISWA = 1;
const ROLE_KURATOR = 2;
const ROLE_ADMIN = 3;

function login(string $email, string $password): bool
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['role_id'] = (int) $user['role_id'];
        $_SESSION['name'] = $user['name'];
        return true;
    }
    return false;
}

// Pendaftar baru selalu mahasiswa; role lain diberikan admin. False jika email sudah dipakai.
function register(string $name, string $email, string $password): bool
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT 1 FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return false;
    }
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role_id) VALUES (?, ?, ?, ?)');
    return $stmt->execute([$name, $email, password_hash($password, PASSWORD_BCRYPT), ROLE_MAHASISWA]);
}

function logout(): never
{
    $_SESSION = [];
    session_destroy();
    redirect('index.php');
}

function current_user(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    return ['id' => $_SESSION['user_id'], 'role_id' => $_SESSION['role_id'], 'name' => $_SESSION['name']];
}

function dashboard_url(int $roleId): string
{
    return [ROLE_MAHASISWA => 'dashboard.php', ROLE_KURATOR => 'curate.php', ROLE_ADMIN => 'admin.php'][$roleId] ?? 'index.php';
}

function guard(array $roles = []): array
{
    $user = current_user();
    if (!$user) {
        redirect('login.php');
    }
    if ($roles && !in_array($user['role_id'], $roles, true)) {
        http_response_code(403);
        exit('Anda tidak punya akses ke halaman ini.');
    }
    return $user;
}
