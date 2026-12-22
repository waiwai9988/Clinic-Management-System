<?php
if (session_status() !== PHP_SESSION_ACTIVE) {session_start();}
$page          = $_GET['page'] ?? (! empty($_SESSION['user_id']) ? 'dashboard' : 'choose');
$role          = isset($_SESSION['role']) ? (string) $_SESSION['role'] : '';
$error         = $error ?? '';
$success       = $success ?? '';
$allowedStatus = ['pending', 'confirmed', 'completed', 'cancelled'];
if ($page === 'logout') {$_SESSION = [];
    session_destroy();
    go('choose');}