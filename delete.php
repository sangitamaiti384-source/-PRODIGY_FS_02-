<?php
include("guard.php");
include("config.php");

$id = $_GET['id'];
$conn->query("DELETE FROM employees WHERE id=$id");
header("Location: dashboard.php");
exit();
?>