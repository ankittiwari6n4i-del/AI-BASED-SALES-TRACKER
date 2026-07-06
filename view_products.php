<?php
include '../includes/auth.php';
include '../includes/db.php';

$result = mysqli_query($conn,
"SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Products</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial,sans-serif;
        }

        body{
            background:#f4f7fe;
            padding:40px;
        }

        .container{
            max-width:1200px;
            margin:auto;
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
        }

        .header{
            background:linear-gradient(135deg,#4f46e5,#06b6d4);
            color:white;
            padding:25px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
            gap:15px;
        }

        .header h2{
            font-size:30px;
        }

        .header-buttons{
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        .btn{
            text-decoration:none;
            padding:12px 18px;
            border-radius:10px;
            font-weight:bold;
            transition:0.3s;
        }

        .dashboard-btn{
            background:white;
            color:#4f46e5;
        }

        .dashboard-btn:hover{
            background:#eef2ff;
            transform:translateY(-2px);
        }

        .add-btn{
            background:#10b981;
            color:white;
        }

        .add-btn:hover{
            background:#059669;
            transform:translateY(-2px);
        }

        .content{
            padding:30px;
        }

        .search-box{
            margin-bottom:20px;
        }

        .search-box input{
            width:100%;
            max-width:350px;
            padding:12px;
            border:1px solid #ccc;
            border-radius:10px;
            outline:none;
            font-size:15px;
        }

        .search-box input:focus{
            border-color:#4f46e5;
            box-shadow:0 0 5px rgba(79,70,229,0.3);
        }

        .table-box{
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#eef2ff;
            color:#1e293b;
            padding:15px;
            text-align:center;
        }

        td{
            padding:15px;
            text-align:center;
            border-bottom:1px solid #e5e7eb;
        }

        tr:hover{
            background:#f8fafc;
        }

        .price{
            color:#16a34a;
            font-weight:bold;
        }

        .stock-good{
            background:#dcfce7;
            color:#166534;
            padding:6px 12px;
            border-radius:20px;
            font-weight:bold;
            display:inline-block;
        }

        .stock-low{
            background:#fef3c7;
            color:#92400e;
            padding:6px 12px;
            border-radius:20px;
            font-weight:bold;
            display:inline-block;
        }

        .stock-out{
            background:#fee2e2;
            color:#991b1b;
            padding:6px 12px;
            border-radius:20px;
            font-weight:bold;
            display:inline-block;
        }

        .edit{
            background:#2563eb;
            color:white;
            text-decoration:none;
            padding:8px 14px;
            border-radius:8px;
            margin-right:5px;
            display:inline-block;
        }

        .edit:hover{
            background:#1d4ed8;
        }

        .delete{
            background:#ef4444;
            color:white;
            text-decoration:none;
            padding:8px 14px;
            border-radius:8px;
            display:inline-block;
        }

        .delete:hover{
            background:#dc2626;
        }

        @media(max-width:768px){

            body{
                padding:15px;
            }

            .header{
                flex-direction:column;
                text-align:center;
            }

            .header-buttons{
                justify-content:center;
            }

            .edit,
            .delete{
                display:block;
                margin:5px 0;
            }
        }

    </style>

</head>

<body>

<div class="container">

    <div class="header">

        <h2>📦 Products List</h2>

        <div class="header-buttons">

            <a href="../dashboard.php" class="btn dashboard-btn">
                🏠 Dashboard
            </a>

            <a href="add_product.php" class="btn add-btn">
                ➕ Add Product
            </a>

        </div>

    </div>

    <div class="content">

        <div class="search-box">

            <input type="text"
                   id="search"
                   placeholder="🔍 Search Product..."
                   onkeyup="searchProduct()">

        </div>

        <div class="table-box">

            <table id="productTable">

                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>

                <?php while($row=mysqli_fetch_assoc($result)){ ?>

                <tr>

                    <td><?php echo $row['id']; ?></td>

                    <td>
                        <strong>
                            <?php echo $row['product_name']; ?>
                        </strong>
                    </td>

                    <td>
                        <?php echo $row['category']; ?>
                    </td>

                    <td class="price">
                        ₹<?php echo number_format($row['price'],2); ?>
                    </td>

                    <td>

                        <?php
                        if($row['stock'] <= 0){
                            echo "<span class='stock-out'>Out of Stock</span>";
                        }
                        elseif($row['stock'] <= 5){
                            echo "<span class='stock-low'>
                                    Low Stock ({$row['stock']})
                                  </span>";
                        }
                        else{
                            echo "<span class='stock-good'>
                                    In Stock ({$row['stock']})
                                  </span>";
                        }
                        ?>

                    </td>

                    <td>

                        <a class="edit"
                           href="edit_product.php?id=<?php echo $row['id']; ?>">
                            ✏ Edit
                        </a>

                        <a class="delete"
                           onclick="return confirm('Delete this product?')"
                           href="delete_product.php?id=<?php echo $row['id']; ?>">
                            🗑 Delete
                        </a>

                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

<script>

function searchProduct(){

    let input =
    document.getElementById("search").value.toUpperCase();

    let table =
    document.getElementById("productTable");

    let tr =
    table.getElementsByTagName("tr");

    for(let i=1;i<tr.length;i++){

        let td =
        tr[i].getElementsByTagName("td")[1];

        if(td){

            let txt =
            td.textContent || td.innerText;

            tr[i].style.display =
            txt.toUpperCase().indexOf(input) > -1
            ? ""
            : "none";
        }
    }
}

</script>

</body>
</html>