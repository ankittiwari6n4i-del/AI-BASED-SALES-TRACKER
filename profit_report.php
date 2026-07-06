<?php
include '../includes/auth.php';
include '../includes/db.php';

/* Total Sales */
$sales_query = mysqli_query($conn,
"SELECT IFNULL(SUM(amount),0) AS total_sales
 FROM sales
 WHERE status='Completed'");

$total_sales = mysqli_fetch_assoc($sales_query)['total_sales'];

/* Total Expenses */
$expense_query = mysqli_query($conn,
"SELECT IFNULL(SUM(amount),0) AS total_expenses
 FROM expenses");

$total_expenses = mysqli_fetch_assoc($expense_query)['total_expenses'];

/* Profit */
$net_profit = $total_sales - $total_expenses;

$status = ($net_profit >= 0) ? "PROFIT" : "LOSS";
?>
<!DOCTYPE html>
<html>
<head>
<title>Profit Report</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#f5f7fb;
    padding:40px;
}

.container{
    max-width:1200px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:linear-gradient(135deg,#2563eb,#4f46e5);
    color:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:30px;
}

.header h2{
    font-size:36px;
}

.btn-group{
    display:flex;
    gap:15px;
}

.btn{
    background:white;
    color:#4f46e5;
    text-decoration:none;
    padding:12px 20px;
    border-radius:10px;
    font-weight:bold;
}

.btn:hover{
    opacity:0.9;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.card{
    color:white;
    padding:30px;
    border-radius:20px;
    text-align:center;
}

.sales{
    background:linear-gradient(135deg,#3b82f6,#06b6d4);
}

.expense{
    background:linear-gradient(135deg,#ef4444,#f97316);
}

.profit{
    background:linear-gradient(135deg,#10b981,#22c55e);
}

.loss{
    background:linear-gradient(135deg,#dc2626,#ef4444);
}

.card h3{
    margin-bottom:15px;
}

.card p{
    font-size:32px;
    font-weight:bold;
}

.status-box{
    margin-top:40px;
    text-align:center;
    padding:30px;
    background:#f8fafc;
    border-radius:20px;
}

.status-box h3{
    margin-bottom:15px;
    color:#444;
}

.status-text{
    font-size:42px;
    font-weight:bold;
}

.profit-text{
    color:#16a34a;
}

.loss-text{
    color:#dc2626;
}

</style>

</head>

<body>

<div class="container">

    <div class="header">

        <h2>💰 Profit Report</h2>

        <div class="btn-group">

            <a href="view_reports.php" class="btn">
                📊 View Reports
            </a>

            <a href="../dashboard.php" class="btn">
                ← Dashboard
            </a>

        </div>

    </div>


    <div class="cards">

        <div class="card sales">
            <h3>Total Sales</h3>
            <p>
                ₹<?php echo number_format($total_sales,2); ?>
            </p>
        </div>


        <div class="card expense">
            <h3>Total Expenses</h3>
            <p>
                ₹<?php echo number_format($total_expenses,2); ?>
            </p>
        </div>


        <div class="card <?php echo ($net_profit>=0)?'profit':'loss'; ?>">

            <h3>
                <?php echo ($net_profit>=0) ? 'Net Profit' : 'Net Loss'; ?>
            </h3>

            <p>
                ₹<?php echo number_format(abs($net_profit),2); ?>
            </p>

        </div>

    </div>


    <div class="status-box">

        <h3>Business Status</h3>

        <div class="status-text
             <?php echo ($net_profit>=0)
             ? 'profit-text'
             : 'loss-text'; ?>">

            <?php echo $status; ?>

        </div>

    </div>

</div>

</body>
</html>