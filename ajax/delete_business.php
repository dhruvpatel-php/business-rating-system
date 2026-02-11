<?php
require '../config/db.php';
$pdo->prepare("DELETE FROM businesses WHERE id=?")->execute([$_POST['id']]);

?>


