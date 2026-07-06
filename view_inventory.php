<?php
include '../includes/auth.php';
include '../includes/db.php';

$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? 'all';

$sql = "SELECT * FROM products WHERE product_name LIKE '%$search%'";

if($filter == "low"){
    $sql .= " AND stock > 0 AND stock <= 10";
}
elseif($filter == "out"){
    $sql .= " AND stock = 0";
}

$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Inventory</title>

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
            background:linear-gradient(135deg,#2563eb,#4f46e5);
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
            padding:12px 18px;
            border-radius:10px;
            font-weight:bold;
            background:white;
            color:#2563eb;
        }

        .top-buttons{
            margin-bottom:20px;
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        .filter-btn{
            padding:10px 15px;
            border-radius:10px;
            text-decoration:none;
            color:white;
            font-weight:bold;
        }

        .all{
            background:#2563eb;
        }

        .low{
            background:#f59e0b;
        }

        .out{
            background:#ef4444;
        }

        .search-box{
            background:white;
            padding:20px;
            border-radius:15px;
            margin-bottom:20px;
        }

        input[type=text]{
            padding:12px;
            width:300px;
            border:1px solid #ccc;
            border-radius:10px;
        }

        button{
            padding:12px 18px;
            border:none;
            border-radius:10px;
            background:#2563eb;
            color:white;
            font-weight:bold;
            cursor:pointer;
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

        <h1>📋 View Inventory</h1>

        <div>
            <a href="inventory_dashboard.php" class="btn">
                📦 Inventory Dashboard
            </a>

            <a href="../dashboard.php" class="btn">
                ← Dashboard
            </a>
        </div>

    </div>


    <div class="top-buttons">

        <a href="view_inventory.php" class="filter-btn all">
            All Products
        </a>

        <a href="view_inventory.php?filter=low" class="filter-btn low">
            Low Stock
        </a>

        <a href="view_inventory.php?filter=out" class="filter-btn out">
            Out of Stock
        </a>

    </div>


    <div class="search-box">

        <form method="GET">

            <input type="text"
                   name="search"
                   placeholder="Search Product..."
                   value="<?php echo $search; ?>">

            <button type="submit">
                Search
            </button>

        </form>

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
                    echo '<span class="badge outstock">Out of Stock</span>';
                }
                elseif($row['stock'] <= 10){
                    echo '<span class="badge lowstock">Low Stock</span>';
                }
                else{
                    echo '<span class="badge instock">In Stock</span>';
                }
                ?>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>