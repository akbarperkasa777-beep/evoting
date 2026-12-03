<?php
declare(strict_types=1);
require_once __DIR__ . '/config/auth.php';
session_unset();
session_destroy();
header('Location: login_pemilih.php');
exit;
