<?php
include 'db.php';
$id = $_POST['id'];
$conn->query("UPDATE tasks SET status='Completed' WHERE id=$id");
?>
