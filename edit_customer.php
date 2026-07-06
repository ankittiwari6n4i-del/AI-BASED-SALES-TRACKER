<?php
include '../includes/auth.php';
include '../includes/db.php';

$id = $_GET['id'];

$result = mysqli_query($conn,
"SELECT * FROM customers WHERE id='$id'");

$customer = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $sql = "UPDATE customers SET
            customer_name='$customer_name',
            mobile='$mobile',
            address='$address'
            WHERE id='$id'";

    if(mysqli_query($conn,$sql)){

        header("Location: view_customers.php?success=updated");
        exit();

    }else{
        $error = mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial,sans-serif;
        }

        body{
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .container{
            width:450px;
            background:#fff;
            padding:35px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        h2{
            text-align:center;
            color:#2563eb;
            margin-bottom:25px;
        }

        .error{
            color:red;
            margin-bottom:15px;
            text-align:center;
        }

        label{
            font-weight:bold;
            color:#444;
            display:block;
            margin-top:15px;
        }

        input,
        textarea{
            width:100%;
            padding:12px;
            margin-top:8px;
            border:1px solid #d1d5db;
            border-radius:10px;
            font-size:15px;
        }

        input:focus,
        textarea:focus{
            outline:none;
            border-color:#2563eb;
            box-shadow:0 0 6px rgba(37,99,235,0.3);
        }

        .btn{
            width:100%;
            padding:14px;
            border:none;
            border-radius:10px;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            margin-top:25px;
            color:white;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
        }

        .btn:hover{
            opacity:0.9;
        }

        .back-btn{
            display:block;
            text-align:center;
            margin-top:15px;
            padding:12px;
            background:#10b981;
            color:white;
            text-decoration:none;
            border-radius:10px;
            font-weight:bold;
            transition:0.3s;
        }

        .back-btn:hover{
            background:#059669;
        }

    </style>
</head>

<body>

<div class="container">

    <h2>✏ Edit Customer</h2>

    <?php
    if(isset($error)){
        echo "<div class='error'>$error</div>";
    }
    ?>

    <form method="POST">

        <label>Customer Name</label>
        <input type="text"
               name="customer_name"
               value="<?php echo $customer['customer_name']; ?>"
               required>

        <label>Mobile Number</label>
        <input type="text"
               name="mobile"
               maxlength="15"
               value="<?php echo $customer['mobile']; ?>"
               required>

        <label>Address</label>
        <textarea name="address"
                  rows="4"><?php echo $customer['address']; ?></textarea>

        <button type="submit"
                name="update"
                class="btn">
            Update Customer
        </button>

    </form>

    <a href="view_customers.php" class="back-btn">
        ← Back to Customers
    </a>

</div>

</body>
</html>