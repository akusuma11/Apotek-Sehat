<?php
require_once __DIR__.'/includes/auth.php';
if (!empty($_SESSION['user_id'])) {
    $r = $_SESSION['role'];
    header('Location: '.base_url("$r/dashboard.php")); exit;
}
header('Location: '.base_url('login.php')); exit;
