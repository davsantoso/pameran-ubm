<?php
session_start();
require_once __DIR__ . "/db_connect.php";


function login($email, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role_id'] = $user['role_id'];
        return true;
    }
    return false;
}

function register($name, $email, $password, $role_id) {
    global $pdo;
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO users (name,email,password_hash,role_id) VALUES (?,?,?,?)");
    return $stmt->execute([$name, $email, $hash, $role_id]);
}

function logout() {
    session_destroy();
    header("Location: index.php");
    exit;
}

function guard($roles = []) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php"); exit;
    }
    if (!empty($roles) && !in_array($_SESSION['role_id'], $roles)) {
        die("Unauthorized access.");
    }
}
