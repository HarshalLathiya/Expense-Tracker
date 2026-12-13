<?php
require_once __DIR__ . '/../includes/auth.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){redirect('/transactions/index.php');}
verifyCsrf();$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
if($id){$stmt=$pdo->prepare('DELETE FROM transactions WHERE id=? AND user_id=?');$stmt->execute([$id,currentUserId()]);setFlash($stmt->rowCount()?'Transaction deleted.':'Transaction not found.',$stmt->rowCount()?'success':'warning');}
else setFlash('Invalid transaction ID.','danger');
redirect('/transactions/index.php');
