<?php

include '../includes/auth.php';
include '../includes/db.php';

$id=$_GET['id'];

mysqli_query($conn,
"DELETE FROM expenses WHERE id='$id'");

header("Location:view_expenses.php");

exit();

?>