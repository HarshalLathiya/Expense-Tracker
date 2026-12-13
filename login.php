<?php
require_once __DIR__ . '/includes/functions.php';
if (isLoggedIn()) redirect('/dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id,name,email,password FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['name'];
        setFlash('Welcome back, ' . $user['name'] . '!');
        redirect('/dashboard.php');
    }
    $error = 'Invalid email or password.';
}
$pageTitle = 'Log in';
$flash = getFlash();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Log in | Expense Tracker</title><link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css"></head><body class="auth-body">
<div class="auth-card"><a class="brand auth-brand" href="<?= BASE_URL ?>/"><span class="brand-mark">₹</span><span>Expense<span class="brand-light">Tracker</span></span></a><h1>Welcome back</h1><p class="muted">Log in to view your personal finance dashboard.</p>
<?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><label>Email address</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button class="btn btn-primary btn-block">Log in</button></form><p class="auth-switch">New here? <a href="<?= BASE_URL ?>/register.php">Create an account</a></p></div></body></html>
