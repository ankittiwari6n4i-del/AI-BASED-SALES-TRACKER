<?php
include '../includes/auth.php';
include '../includes/db.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM sales WHERE id='$id'");

header("Location: view_sales.php");
exit();
?>