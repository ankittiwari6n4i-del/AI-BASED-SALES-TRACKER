<?php
include '../includes/auth.php';
include '../includes/db.php';

/* Total Products */
$total_products = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM products")
);

/* Low Stock (10 ya usse kam) */
$low_stock = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM products
     WHERE stock > 0 AND stock <= 10")
);

/* Out of Stock */
$out_stock = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM products
     WHERE stock = 0")
);

/* Total Inventory Units */
$total_units = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT SUM(stock) AS total FROM products")
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory Dashboard</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f4f6fb;
        }

        .container{
            width:90%;
            margin:40px auto;
        }

        .header{
            background:linear-gradient(135deg,#2563eb,#4f46e5);
            color:white;
            padding:25px 35px;
            border-radius:20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
        }

        .header h1{
            margin:0;
        }

        .btn{
            text-decoration:none;
            background:white;
            color:#2563eb;
            padding:12px 20px;
            border-radius:10px;
            font-weight:bold;
        }

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
            gap:20px;
        }

        .card{
            color:white;
            padding:30px;
            border-radius:20px;
            text-align:center;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        .card h2{
            margin:10px 0;
            font-size:35px;
        }

        .blue{
            background:linear-gradient(135deg,#3b82f6,#2563eb);
        }

        .orange{
            background:linear-gradient(135deg,#f97316,#ea580c);
        }

        .red{
            background:linear-gradient(135deg,#ef4444,#dc2626);
        }

        .green{
            background:linear-gradient(135deg,#22c55e,#16a34a);
        }

        .actions{
            margin-top:40px;
            display:flex;
            gap:15px;
            flex-wrap:wrap;
        }

        .action-btn{
            text-decoration:none;
            color:white;
            padding:14px 22px;
            border-radius:12px;
            font-weight:bold;
        }

        .view{
            background:#2563eb;
        }

        .alert{
            background:#f59e0b;
        }

        .report{
            background:#10b981;
        }

    </style>
</head>

<body>

<div class="container">

    <div class="header">

        <h1>📦 Inventory Dashboard</h1>

        <a href="../dashboard.php" class="btn">
            ← Dashboard
        </a>

    </div>


    <div class="cards">

        <div class="card blue">
            <h3>Total Products</h3>
            <h2><?php echo $total_products['total']; ?></h2>
        </div>

        <div class="card orange">
            <h3>Low Stock</h3>
            <h2><?php echo $low_stock['total']; ?></h2>
        </div>

        <div class="card red">
            <h3>Out of Stock</h3>
            <h2><?php echo $out_stock['total']; ?></h2>
        </div>

        <div class="card green">
            <h3>Total Units</h3>
            <h2>
                <?php echo $total_units['total'] ?? 0; ?>
            </h2>
        </div>

    </div>


    <div class="actions">

        <a href="view_inventory.php"
           class="action-btn view">
           📋 View Inventory
        </a>

        <a href="stock_alert.php"
           class="action-btn alert">
           ⚠ Stock Alerts
        </a>

        <a href="inventory_report.php"
           class="action-btn report">
           📊 Inventory Report
        </a>

    </div>

</div>

</body>
</html>