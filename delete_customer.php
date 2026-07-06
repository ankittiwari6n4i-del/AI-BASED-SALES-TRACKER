<?php
include '../includes/auth.php';
include '../includes/db.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "DELETE FROM customers WHERE id='$id'";

    if(mysqli_query($conn, $sql)){

        header("Location: view_customers.php?success=deleted");
        exit();

    }else{

        echo "Error: " . mysqli_error($conn);
    }

}else{

    header("Location: view_customers.php");
    exit();
}
?>