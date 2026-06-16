<?php 
include 'db.php';
session_start();
if (!$_SESSION["id"]) {

    header("Location:login.php");
}

$eid = $_GET["id"];

 $sql = $conn->prepare("delete from events where id=?");
    $sql->bind_param('i',  $eid);
    if ($sql->execute()) {
        echo "<script>alert('Event Deleted');
       window.location.href = 'dashboard.php';</script>";
    } else {
        echo "<script>alert('Event deletion failed');
       window.location.href = 'dashboard.php';</script>";
    }

?>