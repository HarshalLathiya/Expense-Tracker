<aside class="sidebar">
  <a class="brand" href="<?= BASE_URL ?>/dashboard.php"><span class="brand-mark">₹</span><span>Expense<span class="brand-light">Tracker</span></span></a>
  <nav>
    <a href="<?= BASE_URL ?>/dashboard.php">▦ <span>Dashboard</span></a>
    <a href="<?= BASE_URL ?>/transactions/index.php">⇄ <span>Transactions</span></a>
    <a href="<?= BASE_URL ?>/transactions/create.php">＋ <span>Add Transaction</span></a>
    <a href="<?= BASE_URL ?>/reports.php">▤ <span>Reports</span></a>
  </nav>
  <div class="sidebar-bottom"><span class="avatar"><?= e(strtoupper(substr(currentUserName(),0,1))) ?></span><div><strong><?= e(currentUserName()) ?></strong><small>Account</small></div><form method="post" action="<?= BASE_URL ?>/logout.php"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><button class="logout-link" title="Logout" aria-label="Logout">↗</button></form></div>
</aside>
<main class="main-content">
<header class="topbar"><div><span class="eyebrow">PERSONAL FINANCE</span><h1><?= e($pageTitle) ?></h1></div><div class="topbar-user">Welcome, <strong><?= e(currentUserName()) ?></strong></div></header>
<?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
