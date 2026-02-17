<?php
require 'config.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function redirectIfNotLogged() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function createRememberToken($user_id) {
    global $pdo;

    $token = bin2hex(random_bytes(32));
    $hashed = hash('sha256', $token);

    $stmt = $pdo->prepare("UPDATE users SET remember_token=? WHERE id=?");
    $stmt->execute([$hashed, $user_id]);

    setcookie(
        "remember_token",
        $token,
        [
            'expires' => time() + (86400 * 30),
            'path' => '/',
            'secure' => true,
            'httponly' => true,
            'samesite' => 'Strict'
        ]
    );
}

function checkRememberMe() {
    global $pdo;

    if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {

        $hashed = hash('sha256', $_COOKIE['remember_token']);

        $stmt = $pdo->prepare("SELECT * FROM users WHERE remember_token=?");
        $stmt->execute([$hashed]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
        }
    }
}

function registerSession($user_id) {
    global $pdo;

    $stmt = $pdo->prepare("INSERT INTO active_sessions (user_id, session_id, ip_address, user_agent) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $user_id,
        session_id(),
        $_SERVER['REMOTE_ADDR'],
        $_SERVER['HTTP_USER_AGENT']
    ]);
}
?>