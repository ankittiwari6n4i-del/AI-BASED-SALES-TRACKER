<?php
include '../includes/auth.php';
include '../includes/db.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    // Check if payment exists
    $check = mysqli_query($conn,
    "SELECT * FROM payments WHERE id='$id'");

    if(mysqli_num_rows($check) > 0){

        // Delete Payment
        if(mysqli_query($conn,
        "DELETE FROM payments WHERE id='$id'")){

            $_SESSION['success_message'] =
            "🗑 Payment Deleted Successfully!";

        }else{

            $_SESSION['success_message'] =
            "❌ Error: ".mysqli_error($conn);
        }

    }else{

        $_SESSION['success_message'] =
        "⚠ Payment Record Not Found!";
    }
}

header("Location: view_payments.php");
exit();
?>