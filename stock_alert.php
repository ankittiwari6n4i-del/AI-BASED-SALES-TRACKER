<?php
include '../includes/auth.php';
include '../includes/db.php';

$sql = "SELECT * FROM products
        WHERE stock <= 10
        ORDER BY stock ASC";

$result = mysqli_query($conn, $sql);

$total_alerts = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stock Alerts</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f4f6fb;
        }

        .container{
            width:95%;
            margin:30px auto;
        }

        .header{
            background:linear-gradient(135deg,#f59e0b,#ef4444);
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
            text-decoration:none;
            background:white;
            color:#ef4444;
            padding:12px 18px;
            border-radius:10px;
            font-weight:bold;
            margin-left:10px;
        }

        .alert-box{
            background:white;
            padding:20px;
            border-radius:15px;
            margin-bottom:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            text-align:center;
        }

        .alert-box h2{
            color:#ef4444;
            margin:0;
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
            background:#ef4444;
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

        .low{
            background:#f59e0b;
        }

        .out{
            background:#ef4444;
        }

    </style>
</head>

<body>

<div class="container">

    <div class="header">

        <h1>⚠ Stock Alerts</h1>

        <div>

            <a href="inventory_dashboard.php" class="btn">
                📦 Inventory
            </a>

            <a href="../dashboard.php" class="btn">
                ← Dashboard
            </a>

        </div>

    </div>


    <div class="alert-box">

        <h2>
            Total Alerts: <?php echo $total_alerts; ?>
        </h2>

    </div>


    <table>

        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Status</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)){ ?>

        <tr>

            <td><?php echo $row['id']; ?></td>

            <td><?php echo $row['product_name']; ?></td>

            <td><?php echo $row['category']; ?></td>

            <td>₹<?php echo number_format($row['price'],2); ?></td>

            <td><?php echo $row['stock']; ?></td>

            <td>

                <?php
                if($row['stock'] == 0){
                    echo '<span class="badge out">Out of Stock</span>';
                }else{
                    echo '<span class="badge low">Low Stock</span>';
                }
                ?>

            </td>

        </tr>

        <?php } ?>

        <?php
        if($total_alerts == 0){
            echo "
            <tr>
                <td colspan='6'>
                    ✅ Great! No stock alerts found.
                </td>
            </tr>";
        }
        ?>

    </table>

</div>

</body>
</html>