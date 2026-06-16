<?php
include 'db.php';
session_start();
if (!isset($_SESSION["id"]))
    header("Location:login.php");
$blogid = $_GET["blogid"];

$sql = $conn->prepare("delete from blog where id=?");
$sql->bind_param('i', $blogid);
if($sql->execute()) {
    header("Location:dashboard.php");
}
?>
