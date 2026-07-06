<?php
include '../includes/auth.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports Dashboard</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial,sans-serif;
        }

        body{
            background:#f4f6fb;
            min-height:100vh;
            padding:40px;
        }

        .container{
            max-width:1200px;
            margin:auto;
        }

        .header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:40px;
        }

        .header h1{
            color:#2563eb;
            font-size:36px;
        }

        .dashboard-btn{
            text-decoration:none;
            background:#2563eb;
            color:white;
            padding:12px 22px;
            border-radius:10px;
            font-weight:bold;
            transition:0.3s;
        }

        .dashboard-btn:hover{
            background:#1d4ed8;
            transform:translateY(-2px);
        }

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:30px;
        }

        .card{
            text-decoration:none;
            color:white;
            padding:35px;
            border-radius:25px;
            box-shadow:0 10px 25px rgba(0,0,0,0.15);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-8px);
        }

        .sales{
            background:linear-gradient(135deg,#3b82f6,#4f46e5);
        }

        .expense{
            background:linear-gradient(135deg,#f97316,#ea580c);
        }

        .customer{
            background:linear-gradient(135deg,#06b6d4,#2563eb);
        }

        .profit{
            background:linear-gradient(135deg,#10b981,#059669);
        }

        .icon{
            font-size:50px;
            margin-bottom:20px;
        }

        .card h2{
            margin-bottom:15px;
            font-size:28px;
        }

        .card p{
            font-size:15px;
            line-height:25px;
        }

        @media(max-width:768px){

            .header{
                flex-direction:column;
                gap:20px;
            }

            .header h1{
                text-align:center;
            }
        }

    </style>

</head>

<body>

<div class="container">

    <div class="header">

        <h1>📊 Reports Dashboard</h1>

        <a href="../dashboard.php" class="dashboard-btn">
            ← Return Dashboard
        </a>

    </div>

    <div class="cards">

        <a href="sales_report.php" class="card sales">

            <div class="icon">📈</div>

            <h2>Sales Report</h2>

            <p>
                View all sales records,
                total revenue and payment details.
            </p>

        </a>

        <a href="expense_report.php" class="card expense">

            <div class="icon">💸</div>

            <h2>Expense Report</h2>

            <p>
                Track all business expenses
                with filters and summaries.
            </p>

        </a>

        <a href="customer_report.php" class="card customer">

            <div class="icon">👥</div>

            <h2>Customer Report</h2>

            <p>
                View customer records,
                contact details and statistics.
            </p>

        </a>

        <a href="profit_report.php" class="card profit">

            <div class="icon">💰</div>

            <h2>Profit Report</h2>

            <p>
                Analyze profit and loss
                of your business.
            </p>

        </a>

    </div>

</div>

</body>
</html>