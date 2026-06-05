<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect_to_download_return_path('/nearest-technician', 'invalid');
}

$password = (string) ($_POST['download_password'] ?? '');
$returnTo = (string) ($_POST['return_to'] ?? '/nearest-technician');
$expectedPassword = (string) ($site['downloads']['nearest_technician_password'] ?? '');

if (!hash_equals($expectedPassword, $password)) {
    redirect_to_download_return_path($returnTo, 'invalid');
}

header('Location: ' . $site['downloads']['nearest_technician_apk'], true, 303);
exit;
