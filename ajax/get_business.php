<?php
require_once '../config/db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM businesses WHERE id=?");
$stmt->execute([$id]);

echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
