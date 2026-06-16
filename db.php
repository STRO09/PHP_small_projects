<?php
$host = 'localhost';
$user = 'root';
$pass = 'tfws.wow///POP()';
$dbname = 'phptasks';

$conn = new mysqli($host, $user, $pass, $dbname);

if (!$conn) {
    echo "Connection failed";
}
?>