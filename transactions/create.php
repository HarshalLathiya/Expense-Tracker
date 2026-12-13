<?php
require_once __DIR__ . '/../includes/auth.php';
$errors=[]; $data=['title'=>'','amount'=>'','type'=>'expense','category'=>'Food','description'=>'','transaction_date'=>date('Y-m-d')];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verifyCsrf(); foreach($data as $k=>$v){$data[$k]=trim((string)($_POST[$k]??$v));}
 if($data['title']===''||mb_strlen($data['title'])>150)$errors[]='Title is required (maximum 150 characters).';
 if(!validAmount($data['amount']))$errors[]='Enter a valid amount greater than zero.';
 if(!validTransactionType($data['type']))$errors[]='Select a valid transaction type.';
 if(!in_array($data['category'],allowedCategories(),true))$errors[]='Select a valid category.';
 if(!validDate($data['transaction_date']))$errors[]='Select a valid transaction date.';
 if(!$errors){$stmt=$pdo->prepare('INSERT INTO transactions(user_id,title,amount,type,category,description,transaction_date) VALUES(?,?,?,?,?,?,?)');$stmt->execute([currentUserId(),$data['title'],$data['amount'],$data['type'],$data['category'],$data['description'],$data['transaction_date']]);setFlash('Transaction added successfully.');redirect('/transactions/index.php');}
}
$pageTitle='Add transaction';require __DIR__.'/../includes/header.php';require __DIR__.'/../includes/sidebar.php';
?>
<section class="panel form-panel"><h2>New transaction</h2><p class="muted">Record money coming in or going out.</p><?php foreach($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<form method="post" class="data-form"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><?php require __DIR__.'/form-fields.php'; ?><div class="form-actions"><button class="btn btn-primary">Save transaction</button><a class="btn btn-light" href="<?= BASE_URL ?>/transactions/index.php">Cancel</a></div></form></section>
<?php require __DIR__.'/../includes/footer.php'; ?>
