<?php
include '../includes/auth.php';
include '../includes/db.php';

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM products WHERE id='$id'");

header("Location: view_products.php?success=deleted");
exit();
?>