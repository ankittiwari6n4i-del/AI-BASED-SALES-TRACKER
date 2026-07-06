<?php
include '../includes/auth.php';
include '../includes/db.php';

/* Total Payments */
$total_payment = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT IFNULL(SUM(amount),0) AS total
     FROM payments
     WHERE status='Paid'")
);

/* Pending Payments */
$pending_payment = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT IFNULL(SUM(amount),0) AS total
     FROM payments
     WHERE status='Pending'")
);

/* Partial Payments */
$partial_payment = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT IFNULL(SUM(amount),0) AS total
     FROM payments
     WHERE status='Partial'")
);

/* Total Transactions */
$total_transactions = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS total
     FROM payments")
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Dashboard</title>

    <style>

        body{
            margin:0;
            font-family:Arial,sans-serif;
            background:#f4f6fb;
        }

        .container{
            width:90%;
            margin:40px auto;
        }

        .header{
            background:linear-gradient(135deg,#10b981,#2563eb);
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
            margin-left:10px;
        }

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
        }

        .card{
            color:white;
            padding:30px;
            border-radius:20px;
            text-align:center;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        .card h3{
            margin:0 0 10px;
        }

        .card h2{
            margin:0;
            font-size:32px;
        }

        .green{
            background:linear-gradient(135deg,#22c55e,#16a34a);
        }

        .orange{
            background:linear-gradient(135deg,#f59e0b,#ea580c);
        }

        .purple{
            background:linear-gradient(135deg,#8b5cf6,#6d28d9);
        }

        .blue{
            background:linear-gradient(135deg,#3b82f6,#2563eb);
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

        .add{
            background:#10b981;
        }

        .view{
            background:#2563eb;
        }

        .report{
            background:#8b5cf6;
        }

    </style>
</head>

<body>

<div class="container">

    <div class="header">

        <h1>💳 Payment Dashboard</h1>

        <div>

            <a href="../dashboard.php" class="btn">
                ← Dashboard
            </a>

        </div>

    </div>


    <div class="cards">

        <div class="card green">
            <h3>Total Received</h3>
            <h2>
                ₹<?php echo number_format($total_payment['total'],2); ?>
            </h2>
        </div>

        <div class="card orange">
            <h3>Pending Payments</h3>
            <h2>
                ₹<?php echo number_format($pending_payment['total'],2); ?>
            </h2>
        </div>

        <div class="card purple">
            <h3>Partial Payments</h3>
            <h2>
                ₹<?php echo number_format($partial_payment['total'],2); ?>
            </h2>
        </div>

        <div class="card blue">
            <h3>Total Transactions</h3>
            <h2>
                <?php echo $total_transactions['total']; ?>
            </h2>
        </div>

    </div>


    <div class="actions">

        <a href="add_payment.php"
           class="action-btn add">
            ➕ Add Payment
        </a>

        <a href="view_payments.php"
           class="action-btn view">
            📋 View Payments
        </a>

        <a href="payment_report.php"
           class="action-btn report">
            📊 Payment Report
        </a>

    </div>

</div>

</body>
</html>