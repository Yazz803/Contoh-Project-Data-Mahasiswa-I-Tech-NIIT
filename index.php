<?php
declare(strict_types=1);

require_once __DIR__ . '/src/utils/auth.php';

if (isAdminLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

header('Location: login.php');
exit;
