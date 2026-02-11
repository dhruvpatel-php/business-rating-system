<?php
require '../config/db.php';

if (!empty($_POST['id'])) {
  $stmt = $pdo->prepare("UPDATE businesses SET name=?,address=?,phone=?,email=? WHERE id=?");
  $stmt->execute([
    $_POST['name'], $_POST['address'], $_POST['phone'], $_POST['email'], $_POST['id']
  ]);
} else {
  $stmt = $pdo->prepare("INSERT INTO businesses (name,address,phone,email) VALUES (?,?,?,?)");
  $stmt->execute([
    $_POST['name'], $_POST['address'], $_POST['phone'], $_POST['email']
  ]);
}

?>

<Script>
$('#businessForm').submit(function(e){
  e.preventDefault();
  $.post('ajax/save_business.php', $(this).serialize(), function(){
    $('#businessModal').modal('hide');
    loadBusinesses();
  });
});
</Script>

