<?php
require_once __DIR__ . '/includes/auth.php';
$userId = currentUserId();
$stmt = $pdo->prepare("SELECT
 COALESCE(SUM(CASE WHEN type='income' THEN amount ELSE 0 END),0) AS income,
 COALESCE(SUM(CASE WHEN type='expense' THEN amount ELSE 0 END),0) AS expense,
 COUNT(*) AS total
 FROM transactions WHERE user_id=?");
$stmt->execute([$userId]); $summary = $stmt->fetch();
$recent = $pdo->prepare('SELECT id,title,amount,type,category,transaction_date FROM transactions WHERE user_id=? ORDER BY transaction_date DESC,id DESC LIMIT 6');
$recent->execute([$userId]); $transactions = $recent->fetchAll();
$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/sidebar.php';
?>
<section class="welcome-row"><div><h2>Your money, in focus.</h2><p class="muted">Here is a snapshot of your financial activity.</p></div><a class="btn btn-primary" href="<?= BASE_URL ?>/transactions/create.php">＋ Add transaction</a></section>
<div class="stats-grid">
 <article class="stat-card"><div class="stat-label">Total balance</div><div class="stat-value"><?= money((float)$summary['income']-(float)$summary['expense']) ?></div><div class="stat-foot">Income minus expenses</div></article>
 <article class="stat-card"><div class="stat-label">Total income</div><div class="stat-value positive"><?= money($summary['income']) ?></div><div class="stat-foot">All recorded income</div></article>
 <article class="stat-card"><div class="stat-label">Total expenses</div><div class="stat-value negative"><?= money($summary['expense']) ?></div><div class="stat-foot">All recorded expenses</div></article>
 <article class="stat-card"><div class="stat-label">Transactions</div><div class="stat-value"><?= (int)$summary['total'] ?></div><div class="stat-foot">Recorded entries</div></article>
</div>
<section class="panel"><div class="panel-heading"><div><h2>Recent transactions</h2><p class="muted">Your latest financial activity</p></div><a class="text-link" href="<?= BASE_URL ?>/transactions/index.php">View all →</a></div>
<?php if (!$transactions): ?><div class="empty-state"><div class="empty-icon">↗</div><h3>No transactions yet</h3><p>Add your first income or expense to get started.</p><a class="btn btn-primary" href="<?= BASE_URL ?>/transactions/create.php">Add transaction</a></div>
<?php else: ?><div class="table-wrap"><table><thead><tr><th>Transaction</th><th>Category</th><th>Date</th><th>Amount</th></tr></thead><tbody><?php foreach($transactions as $t): ?><tr><td><strong><?= e($t['title']) ?></strong></td><td><span class="category-pill"><?= e($t['category']) ?></span></td><td><?= e($t['transaction_date']) ?></td><td class="<?= $t['type']==='income'?'positive':'negative' ?>"><?= $t['type']==='income'?'+':'−' ?><?= money($t['amount']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
