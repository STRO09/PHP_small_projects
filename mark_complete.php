<?php include 'db.php';
$id = $_GET['id'] ?? null;
if ($id) {
    $sql = $conn->prepare("UPDATE tasks SET
 status='Completed' WHERE tid=?");
    $sql->bind_param('i', $id);
    $sql->execute();
}
header('Location:home.php'); 
?>