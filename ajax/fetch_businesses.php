<?php
require '../config/db.php';

$stmt = $pdo->query("
  SELECT b.*, IFNULL(AVG(r.rating),0) avg_rating
  FROM businesses b
  LEFT JOIN ratings r ON r.business_id = b.id
  GROUP BY b.id
");

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));




