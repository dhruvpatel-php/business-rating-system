<?php
require '../config/db.php';

$stmt = $pdo->prepare("
  SELECT id FROM ratings
  WHERE business_id=? AND (email=? OR phone=?)
");
$stmt->execute([
  $_POST['business_id'], $_POST['email'], $_POST['phone']
]);

if ($stmt->rowCount()) {
  $id = $stmt->fetchColumn();
  $pdo->prepare("UPDATE ratings SET rating=?,name=? WHERE id=?")
      ->execute([$_POST['rating'],$_POST['name'],$id]);
} else {
  $pdo->prepare("
    INSERT INTO ratings (business_id,name,email,phone,rating)
    VALUES (?,?,?,?,?)
  ")->execute([
    $_POST['business_id'],$_POST['name'],$_POST['email'],$_POST['phone'],$_POST['rating']
  ]);
}

$avg = $pdo->prepare("SELECT AVG(rating) FROM ratings WHERE business_id=?");
$avg->execute([$_POST['business_id']]);
echo $avg->fetchColumn();
?>

