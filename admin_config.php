<?php
$adminPassword = getenv('ADMIN_PASSWORD') ?: '';

if ($adminPassword === '' && file_exists(__DIR__ . '/admin_config.local.php')) {
    require __DIR__ . '/admin_config.local.php';
}

if ($adminPassword === '') {
    die('Admin password is not configured.');
}
?>