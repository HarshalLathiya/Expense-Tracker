<?php
declare(strict_types=1);

define('BASE_URL', '/expense_tracker'); // Change if your htdocs folder has a different name.
define('APP_NAME', 'Expense Tracker');
date_default_timezone_set('Asia/Kolkata');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
