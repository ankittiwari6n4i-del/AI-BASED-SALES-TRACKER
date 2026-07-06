<?php
include '../includes/auth.php';
include '../includes/db.php';

$id = $_GET['id'];

$result = mysqli_query($conn,
"SELECT * FROM products WHERE id='$id'");

$product = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $sql = "UPDATE products SET
            product_name='$product_name',
            category='$category',
            price='$price',
            stock='$stock'
            WHERE id='$id'";

    if(mysqli_query($conn,$sql)){
        header("Location: view_products.php?success=updated");
        exit();
    }else{
        echo mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>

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
            padding:35px;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
        }
        select{
    width:100%;
    padding:12px;
    margin-bottom:18px;
    border:1px solid #d1d5db;
    border-radius:10px;
    font-size:15px;
    transition:0.3s;
}

select:focus{
    outline:none;
    border-color:#4f46e5;
    box-shadow:0 0 6px rgba(79,70,229,0.3);
}

        .header{
            text-align:center;
            margin-bottom:25px;
        }

        .header h2{
            color:#4f46e5;
            margin-bottom:8px;
        }

        .product-id{
            color:#64748b;
            font-size:14px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
            color:#374151;
        }

        input{
            width:100%;
            padding:12px;
            margin-bottom:18px;
            border:1px solid #d1d5db;
            border-radius:10px;
            font-size:15px;
            transition:0.3s;
        }

        input:focus{
            outline:none;
            border-color:#4f46e5;
            box-shadow:0 0 6px rgba(79,70,229,0.3);
        }

        .btn-group{
            display:flex;
            gap:12px;
            margin-top:10px;
        }

        .update-btn{
            flex:1;
            padding:14px;
            background:#10b981;
            color:white;
            border:none;
            border-radius:10px;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        .update-btn:hover{
            background:#059669;
        }

        .back-btn{
            flex:1;
            padding:14px;
            background:#4f46e5;
            color:white;
            text-decoration:none;
            text-align:center;
            border-radius:10px;
            font-size:16px;
            font-weight:bold;
            transition:0.3s;
        }

        .back-btn:hover{
            background:#4338ca;
        }

        @media(max-width:600px){

            .container{
                padding:25px;
            }

            .btn-group{
                flex-direction:column;
            }

            .back-btn,
            .update-btn{
                width:100%;
            }
        }

    </style>

</head>

<body>

<div class="container">

    <div class="header">

        <h2>✏ Edit Product</h2>

    </div>

    <form method="POST">

        <label>Product Name</label>

        <input type="text"
               name="product_name"
               value="<?php echo $product['product_name']; ?>"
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
               value="<?php echo $product['price']; ?>"
               required>

        <label>Stock Quantity</label>

        <input type="number"
               name="stock"
               value="<?php echo $product['stock']; ?>"
               required>

        <div class="btn-group">

            <button type="submit"
                    name="update"
                    class="update-btn">

                ✅ Update Product

            </button>

            <a href="view_products.php"
               class="back-btn">

                ⬅ Return to Products

            </a>

        </div>

    </form>

</div>

</body>
</html>