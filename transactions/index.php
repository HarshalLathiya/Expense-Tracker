<?php
require_once __DIR__ . '/../includes/auth.php';
$userId=currentUserId(); $where=['user_id=?']; $params=[$userId];
$search=trim($_GET['search']??''); $type=$_GET['type']??''; $category=$_GET['category']??''; $start=$_GET['start_date']??''; $end=$_GET['end_date']??'';
if($search!==''){ $where[]='(title LIKE ? OR description LIKE ?)'; $params[]='%'.$search.'%'; $params[]='%'.$search.'%'; }
if(validTransactionType($type)){ $where[]='type=?'; $params[]=$type; }
if(in_array($category,allowedCategories(),true)){ $where[]='category=?'; $params[]=$category; }
if($start!=='' && validDate($start)){ $where[]='transaction_date>=?'; $params[]=$start; }
if($end!=='' && validDate($end)){ $where[]='transaction_date<=?'; $params[]=$end; }
if($start!=='' && $end!=='' && validDate($start) && validDate($end) && $start>$end){ $where[]='1=0'; }
$sql='SELECT id,title,amount,type,category,transaction_date FROM transactions WHERE '.implode(' AND ',$where).' ORDER BY transaction_date DESC,id DESC';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$rows=$stmt->fetchAll();
$pageTitle='Transactions'; require __DIR__.'/../includes/header.php'; require __DIR__.'/../includes/sidebar.php';
?>
<section class="panel"><div class="panel-heading"><div><h2>All transactions</h2><p class="muted">Search and filter your financial records.</p></div><a class="btn btn-primary" href="<?= BASE_URL ?>/transactions/create.php">＋ Add new</a></div>
<form class="filter-form" method="get"><input name="search" placeholder="Search title or description" value="<?= e($search) ?>"><select name="type"><option value="">All types</option><option value="income" <?= $type==='income'?'selected':'' ?>>Income</option><option value="expense" <?= $type==='expense'?'selected':'' ?>>Expense</option></select><select name="category"><option value="">All categories</option><?php foreach(allowedCategories() as $c): ?><option <?= $category===$c?'selected':'' ?> value="<?= e($c) ?>"><?= e($c) ?></option><?php endforeach; ?></select><input type="date" name="start_date" value="<?= e($start) ?>"><input type="date" name="end_date" value="<?= e($end) ?>"><button class="btn btn-primary">Filter</button><a class="btn btn-light" href="<?= BASE_URL ?>/transactions/index.php">Reset</a></form>
<?php if($start!==''&&!validDate($start)||$end!==''&&!validDate($end)): ?><div class="alert alert-warning">One or more date filters are invalid and were ignored.</div><?php endif; ?>
<?php if(!$rows): ?><div class="empty-state"><h3>No matching transactions</h3><p>Try changing your filters or add a new transaction.</p></div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Title</th><th>Category</th><th>Type</th><th>Date</th><th>Amount</th><th>Actions</th></tr></thead><tbody><?php foreach($rows as $t): ?><tr><td><strong><?= e($t['title']) ?></strong></td><td><span class="category-pill"><?= e($t['category']) ?></span></td><td><span class="type-pill <?= e($t['type']) ?>"><?= ucfirst(e($t['type'])) ?></span></td><td><?= e($t['transaction_date']) ?></td><td class="<?= $t['type']==='income'?'positive':'negative' ?>"><?= $t['type']==='income'?'+':'−' ?><?= money($t['amount']) ?></td><td class="actions"><a href="<?= BASE_URL ?>/transactions/edit.php?id=<?= (int)$t['id'] ?>">Edit</a><form method="post" action="<?= BASE_URL ?>/transactions/delete.php" onsubmit="return confirm('Delete this transaction?')"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int)$t['id'] ?>"><button class="link-danger">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
<?php require __DIR__.'/../includes/footer.php'; ?>
