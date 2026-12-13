<?php
require_once __DIR__ . '/../includes/auth.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$id){setFlash('Invalid transaction.','danger');redirect('/transactions/index.php');}
$stmt=$pdo->prepare('SELECT * FROM transactions WHERE id=? AND user_id=?');$stmt->execute([$id,currentUserId()]);$data=$stmt->fetch();
if(!$data){setFlash('Transaction not found.','warning');redirect('/transactions/index.php');}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verifyCsrf(); foreach(['title','amount','type','category','description','transaction_date'] as $k){$data[$k]=trim((string)($_POST[$k]??''));}
 if($data['title']===''||mb_strlen($data['title'])>150)$errors[]='Title is required (maximum 150 characters).';
 if(!validAmount($data['amount']))$errors[]='Enter a valid amount greater than zero.';
 if(!validTransactionType($data['type']))$errors[]='Select a valid transaction type.';
 if(!in_array($data['category'],allowedCategories(),true))$errors[]='Select a valid category.';
 if(!validDate($data['transaction_date']))$errors[]='Select a valid date.';
 if(!$errors){$up=$pdo->prepare('UPDATE transactions SET title=?,amount=?,type=?,category=?,description=?,transaction_date=? WHERE id=? AND user_id=?');$up->execute([$data['title'],$data['amount'],$data['type'],$data['category'],$data['description'],$data['transaction_date'],$id,currentUserId()]);setFlash('Transaction updated successfully.');redirect('/transactions/index.php');}
}
$pageTitle='Edit transaction';require __DIR__.'/../includes/header.php';require __DIR__.'/../includes/sidebar.php';
?>
<section class="panel form-panel"><h2>Edit transaction</h2><p class="muted">Update the details below.</p><?php foreach($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?><form method="post" class="data-form"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><?php require __DIR__.'/form-fields.php'; ?><div class="form-actions"><button class="btn btn-primary">Update transaction</button><a class="btn btn-light" href="<?= BASE_URL ?>/transactions/index.php">Cancel</a></div></form></section>
<?php require __DIR__.'/../includes/footer.php'; ?>
