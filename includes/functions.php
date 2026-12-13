<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function redirect(string $path): never {
    header('Location: ' . BASE_URL . $path);
    exit;
}
function setFlash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
function getFlash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}
function requireLogin(): void {
    if (!isLoggedIn()) {
        setFlash('Please log in to continue.', 'warning');
        redirect('/login.php');
    }
}
function currentUserId(): int {
    return (int)($_SESSION['user_id'] ?? 0);
}
function currentUserName(): string {
    return (string)($_SESSION['user_name'] ?? 'User');
}
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function verifyCsrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrfToken(), $token)) {
        http_response_code(419);
        exit('Invalid or expired form token. Go back and try again.');
    }
}
function allowedCategories(): array {
    return ['Food','Transportation','Shopping','Entertainment','Healthcare','Education','Salary','Freelance','Other'];
}
function validAmount(mixed $amount): bool {
    return is_numeric($amount) && (float)$amount > 0 && (float)$amount <= 999999999;
}
function validTransactionType(string $type): bool {
    return in_array($type, ['income', 'expense'], true);
}
function validDate(string $date): bool {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}
function money(float|int|string $amount): string {
    return '₹' . number_format((float)$amount, 2);
}
