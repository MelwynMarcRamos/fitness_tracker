<?php
require_once __DIR__ . '/config.php';

function requireAuth() {
    if (empty($_SESSION['user'])) {
        redirect('login.php');
    }
}

function isAdmin() {
    return !empty($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
}

function requireAdmin() {
    requireAuth();
    if (!isAdmin()) {
        redirect('dashboard.php');
    }
}

function currentUser() {
    return $_SESSION['user'] ?? null;
}
?>
