<?php
include '../includes/auth.php';
include '../includes/db.php';

$error = "";

if(isset($_POST['save'])){

    $product_name = mysqli_real_escape_string($conn,$_POST['product_name']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $sql = "INSERT INTO products
            (product_name, category, price, stock)
            VALUES
            ('$product_name','$category','$price','$stock')";

    if(mysqli_query($conn,$sql)){

        header("Location: view_products.php");
        exit();

    }else{

        $error = mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>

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
            padding:30px;
        }

        .container{
            width:100%;
            max-width:550px;
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
        }

        .header{
            background:linear-gradient(135deg,#4f46e5,#06b6d4);
            color:white;
            padding:25px;
            text-align:center;
        }

        .header h2{
            font-size:30px;
        }

        .form-box{
            padding:30px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
            color:#374151;
        }

        input,
        select{
            width:100%;
            padding:14px;
            margin-bottom:20px;
            border:1px solid #d1d5db;
            border-radius:12px;
            font-size:15px;
            transition:0.3s;
        }

        input:focus,
        select:focus{
            outline:none;
            border-color:#4f46e5;
            box-shadow:0 0 10px rgba(79,70,229,0.2);
        }

        .error{
            background:#fee2e2;
            color:#b91c1c;
            padding:12px;
            border-radius:10px;
            margin-bottom:20px;
        }

        .btn-group{
            display:flex;
            gap:15px;
            margin-top:10px;
        }

        .save-btn{
            flex:1;
            background:linear-gradient(135deg,#4f46e5,#06b6d4);
            color:white;
            border:none;
            padding:14px;
            border-radius:12px;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
        }

        .save-btn:hover{
            transform:translateY(-2px);
            opacity:0.9;
        }

        .back-btn{
            flex:1;
            text-align:center;
            text-decoration:none;
            background:#e5e7eb;
            color:#374151;
            padding:14px;
            border-radius:12px;
            font-weight:bold;
            transition:0.3s;
        }

        .back-btn:hover{
            background:#d1d5db;
        }

        @media(max-width:600px){

            .btn-group{
                flex-direction:column;
            }

            .header h2{
                font-size:24px;
            }
        }

    </style>

</head>

<body>

<div class="container">

    <div class="header">
        <h2>📦 Add New Product</h2>
    </div>

    <div class="form-box">

        <?php
        if(!empty($error)){
            echo "<div class='error'>$error</div>";
        }
        ?>

        <form method="POST">

            <label>Product Name</label>

            <input type="text"
                   name="product_name"
                   placeholder="Enter Product Name"
                   required>

            <label>Category</label>

            <select name="category">

                <option value="">Select Category</option>

                <option value="Electronics">📱 Electronics</option>

                <option value="Fashion">👕 Fashion</option>

                <option value="CARS">🚗CARS</option>

                <option value="Stationery">📚 Stationery</option>

                <option value="Home">🏠 Home</option>

                <option value="Other">📦 Other</option>

            </select>

            <label>Price (₹)</label>

            <input type="number"
                   step="0.01"
                   name="price"
                   placeholder="Enter Product Price"
                   required>

            <label>Stock Quantity</label>

            <input type="number"
                   name="stock"
                   placeholder="Enter Available Stock"
                   required>

            <div class="btn-group">

                <button type="submit"
                        name="save"
                        class="save-btn">
                    💾 Save Product
                </button>

                <a href="view_products.php"
                   class="back-btn">
                    🔙 Return to View
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>