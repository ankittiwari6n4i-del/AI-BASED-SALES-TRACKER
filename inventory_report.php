<?php
include '../includes/auth.php';
include '../includes/db.php';

/* Total Products */
$total_products = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM products")
)['total'];

/* Total Units */
$total_units = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT IFNULL(SUM(stock),0) AS total FROM products")
)['total'];

/* Total Inventory Value */
$total_value = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT IFNULL(SUM(price * stock),0) AS total FROM products")
)['total'];

/* Low Stock */
$low_stock = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS total
     FROM products
     WHERE stock > 0 AND stock <= 10")
)['total'];

/* Out of Stock */
$out_stock = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS total
     FROM products
     WHERE stock = 0")
)['total'];

/* Product Details */
$result = mysqli_query($conn,
"SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Inventory Report</title>

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#f4f6fb;
}

.container{
    width:95%;
    margin:30px auto;
}

.header{
    background:linear-gradient(135deg,#4f46e5,#2563eb);
    color:white;
    padding:25px 30px;
    border-radius:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.header h1{
    margin:0;
}

.btn{
    background:white;
    color:#2563eb;
    text-decoration:none;
    padding:12px 18px;
    border-radius:10px;
    font-weight:bold;
    margin-left:10px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.card{
    color:white;
    padding:25px;
    border-radius:18px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.card h3{
    margin:0 0 10px;
}

.card h2{
    margin:0;
}

.blue{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
}

.green{
    background:linear-gradient(135deg,#22c55e,#16a34a);
}

.orange{
    background:linear-gradient(135deg,#f59e0b,#ea580c);
}

.red{
    background:linear-gradient(135deg,#ef4444,#dc2626);
}

.purple{
    background:linear-gradient(135deg,#8b5cf6,#6d28d9);
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

th{
    background:#2563eb;
    color:white;
    padding:15px;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #eee;
}

tr:hover{
    background:#f9fafb;
}

.badge{
    color:white;
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    font-weight:bold;
}

.instock{
    background:#22c55e;
}

.lowstock{
    background:#f59e0b;
}

.outstock{
    background:#ef4444;
}

</style>
</head>

<body>

<div class="container">

    <div class="header">

        <h1>📊 Inventory Report</h1>

        <div>

            <a href="inventory_dashboard.php" class="btn">
                📦 Inventory
            </a>

            <a href="../dashboard.php" class="btn">
                ← Dashboard
            </a>

        </div>

    </div>


    <div class="cards">

        <div class="card blue">
            <h3>Total Products</h3>
            <h2><?php echo $total_products; ?></h2>
        </div>

        <div class="card green">
            <h3>Total Units</h3>
            <h2><?php echo $total_units; ?></h2>
        </div>

        <div class="card purple">
            <h3>Inventory Value</h3>
            <h2>₹<?php echo number_format($total_value,2); ?></h2>
        </div>

        <div class="card orange">
            <h3>Low Stock</h3>
            <h2><?php echo $low_stock; ?></h2>
        </div>

        <div class="card red">
            <h3>Out of Stock</h3>
            <h2><?php echo $out_stock; ?></h2>
        </div>

    </div>


    <table>

        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Value</th>
            <th>Status</th>
        </tr>

        <?php while($row=mysqli_fetch_assoc($result)){ ?>

        <tr>

            <td><?php echo $row['id']; ?></td>

            <td><?php echo $row['product_name']; ?></td>

            <td><?php echo $row['category']; ?></td>

            <td>
                ₹<?php echo number_format($row['price'],2); ?>
            </td>

            <td>
                <?php echo $row['stock']; ?>
            </td>

            <td>
                ₹<?php echo number_format(
                    $row['price'] * $row['stock'],2
                ); ?>
            </td>

            <td>

            <?php
            if($row['stock']==0){
                echo '<span class="badge outstock">
                      Out of Stock
                      </span>';
            }
            elseif($row['stock']<=10){
                echo '<span class="badge lowstock">
                      Low Stock
                      </span>';
            }
            else{
                echo '<span class="badge instock">
                      In Stock
                      </span>';
            }
            ?>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>