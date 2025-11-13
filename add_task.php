<?php
include 'db.php';

$desc = $_POST['description'];
$sql = "INSERT INTO tasks (description, status) VALUES ('$desc', 'Pending')";
$conn->query($sql);
?>
