<?php
include '../includes/auth.php';
include '../includes/db.php';

if(isset($_POST['save'])){

    $customer_name = mysqli_real_escape_string($conn,$_POST['customer_name']);
    $mobile = mysqli_real_escape_string($conn,$_POST['mobile']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);

    $sql = "INSERT INTO customers
            (customer_name,mobile,address)
            VALUES
            ('$customer_name','$mobile','$address')";

    if(mysqli_query($conn,$sql)){

        $_SESSION['success_message'] =
        "Customer Added Successfully!";

        header("Location: view_customers.php");
        exit();

    }else{
        $error = mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial,sans-serif;
        }

        body{
            background:#f4f7fe;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .container{
            width:100%;
            max-width:500px;
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
        }

        .header{
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            color:white;
            text-align:center;
            padding:25px;
        }

        .header h2{
            margin-bottom:8px;
        }

        .form-body{
            padding:30px;
        }

        label{
            font-weight:bold;
            color:#374151;
            display:block;
            margin-bottom:8px;
        }

        input,
        textarea{
            width:100%;
            padding:12px;
            border:1px solid #d1d5db;
            border-radius:10px;
            margin-bottom:18px;
            font-size:15px;
        }

        input:focus,
        textarea:focus{
            outline:none;
            border-color:#2563eb;
            box-shadow:0 0 5px rgba(37,99,235,0.3);
        }

        button{
            width:100%;
            padding:14px;
            background:#2563eb;
            color:white;
            border:none;
            border-radius:10px;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
        }

        button:hover{
            background:#1d4ed8;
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
        }

        .back-btn:hover{
            background:#059669;
        }

        .error{
            color:red;
            margin-bottom:15px;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="header">

        <h2>👤 Add Customer</h2>

        <p>Create New Customer</p>

    </div>

    <div class="form-body">

        <?php
        if(isset($error)){
            echo "<p class='error'>$error</p>";
        }
        ?>

        <form method="POST">

            <label>Customer Name</label>

            <input type="text"
                   name="customer_name"
                   required>

            <label>Mobile Number</label>

            <input type="text"
                   name="mobile"
                   maxlength="10"
                   required>

            <label>Address</label>

            <textarea name="address"
                      rows="4"></textarea>

            <button type="submit"
                    name="save">

                Save Customer

            </button>

        </form>

        <a href="view_customers.php"
           class="back-btn">

           ⬅ Return to Customers

        </a>

    </div>

</div>

</body>
</html>