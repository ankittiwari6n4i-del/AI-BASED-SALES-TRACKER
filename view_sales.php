<?php
include '../includes/auth.php';
include '../includes/db.php';

$result = mysqli_query($conn, "SELECT * FROM sales ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Sales</title>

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
            max-width:1300px;
            margin:auto;
            background:#fff;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
            overflow:hidden;
        }
.header-buttons{
    display:flex;
    gap:10px;
}

.dashboard-btn{
    background:#10b981;
    color:white;
    padding:12px 20px;
    text-decoration:none;
    border-radius:10px;
    font-weight:bold;
    transition:0.3s;
}

.dashboard-btn:hover{
    background:#059669;
    transform:translateY(-2px);
}
        .header{
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            color:white;
            padding:25px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .header h2{
            font-size:30px;
        }

        .add-btn{
            background:white;
            color:#2563eb;
            padding:12px 20px;
            text-decoration:none;
            border-radius:10px;
            font-weight:bold;
            transition:0.3s;
        }

        .add-btn:hover{
            transform:translateY(-2px);
            background:#eff6ff;
        }

        .table-box{
            padding:30px;
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#eff6ff;
            color:#1e293b;
            padding:15px;
            font-size:15px;
        }

        td{
            padding:15px;
            text-align:center;
            border-bottom:1px solid #e5e7eb;
        }

        tr:hover{
            background:#f8fafc;
        }

        .amount{
            color:#16a34a;
            font-weight:bold;
        }

        .completed{
            background:#dcfce7;
            color:#166534;
            padding:6px 12px;
            border-radius:20px;
            font-weight:bold;
            display:inline-block;
        }

        .pending{
            background:#fef3c7;
            color:#92400e;
            padding:6px 12px;
            border-radius:20px;
            font-weight:bold;
            display:inline-block;
        }

        .edit{
            text-decoration:none;
            background:#2563eb;
            color:white;
            padding:8px 14px;
            border-radius:8px;
            margin-right:5px;
            transition:0.3s;
        }

        .edit:hover{
            background:#1d4ed8;
        }

        .delete{
            text-decoration:none;
            background:#ef4444;
            color:white;
            padding:8px 14px;
            border-radius:8px;
            transition:0.3s;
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
                gap:15px;
                text-align:center;
            }

            table{
                font-size:13px;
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

    <h2>📊 Sales List</h2>

    <div class="header-buttons">

        <a href="../dashboard.php" class="dashboard-btn">
            🏠 Dashboard
        </a>

        <a href="add_sale.php" class="add-btn">
            ➕ Add New Sale
        </a>

    </div>

</div>

    <div class="table-box">

        <table>

            <tr>
                <th>Invoice</th>
                <th>Customer</th>
                <th>Product ID</th>
                <th>Date</th>
                <th>Items</th>
                <th>Payment</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while($row=mysqli_fetch_assoc($result)){ ?>

            <tr>

                <td>
                    <strong><?php echo $row['invoice_no']; ?></strong>
                </td>

                <td>
                    <?php echo $row['customer_name']; ?>
                </td>

                <td>
                    <?php echo $row['product_id']; ?>
                </td>

                <td>
                    <?php echo date('d-m-Y', strtotime($row['sale_date'])); ?>
                </td>

                <td>
                    <?php echo $row['item_count']; ?>
                </td>

                <td>
                    <?php echo $row['payment_method']; ?>
                </td>

                <td class="amount">
                    ₹<?php echo number_format($row['amount'],2); ?>
                </td>

                <td>
                    <span class="<?php echo strtolower($row['status']); ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>

                <td>

                    <a class="edit"
                       href="edit_sale.php?id=<?php echo $row['id']; ?>">
                       ✏ Edit
                    </a>

                    <a class="delete"
                       onclick="return confirm('Delete this sale?')"
                       href="delete_sale.php?id=<?php echo $row['id']; ?>">
                       🗑 Delete
                    </a>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>