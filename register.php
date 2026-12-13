<?php
require_once __DIR__ . '/includes/functions.php';
if (isLoggedIn()) redirect('/dashboard.php');
$errors = [];
$name = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name === '' || mb_strlen($name) > 100) $errors[] = 'Enter a name (up to 100 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must contain at least 8 characters.';
    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');
            $stmt->execute([$name,$email,password_hash($password, PASSWORD_DEFAULT)]);
            setFlash('Registration successful. Please log in.');
            redirect('/login.php');
        } catch (PDOException $e) {
            $errors[] = $e->getCode() === '23000' ? 'That email address is already registered.' : 'Could not create account. Please try again.';
        }
    }
}
$pageTitle = 'Create account';
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create account | Expense Tracker</title><link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css"></head><body class="auth-body">
<div class="auth-card"><a class="brand auth-brand" href="<?= BASE_URL ?>/"><span class="brand-mark">₹</span><span>Expense<span class="brand-light">Tracker</span></span></a><h1>Create your account</h1><p class="muted">Start managing your money with clarity.</p>
<?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><label>Full name</label><input name="name" maxlength="100" value="<?= e($name) ?>" required><label>Email address</label><input type="email" name="email" maxlength="150" value="<?= e($email) ?>" required><label>Password</label><input type="password" name="password" minlength="8" required><button class="btn btn-primary btn-block">Create account</button></form><p class="auth-switch">Already registered? <a href="<?= BASE_URL ?>/login.php">Log in</a></p></div></body></html>
