<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/controller/controller.php';
require __DIR__ . '/views/main.php';