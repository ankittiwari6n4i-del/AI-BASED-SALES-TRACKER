<?php
include '../includes/auth.php';
include '../includes/db.php';

/* Date Filter */
$where = "";

if(isset($_GET['from']) && isset($_GET['to']) &&
   $_GET['from'] != "" && $_GET['to'] != "")
{
    $from = $_GET['from'];
    $to   = $_GET['to'];

    $where = "WHERE expense_date BETWEEN '$from' AND '$to'";
}

/* Summary Cards */

$total_expense = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT SUM(amount) AS total FROM expenses $where")
);

$total_count = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM expenses $where")
);

$cash_count = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS total
     FROM expenses
     ".($where=="" ?
        "WHERE payment_method='Cash'"
        :
        "$where AND payment_method='Cash'")
    )
);

$bank_count = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS total
     FROM expenses
     ".($where=="" ?
        "WHERE payment_method='Bank'"
        :
        "$where AND payment_method='Bank'")
    )
);

/* Expense Data */

$result = mysqli_query($conn,
"SELECT * FROM expenses
 $where
 ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Expense Report</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#f4f6fb;
    padding:30px;
}

.container{
    max-width:1400px;
    margin:auto;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    margin-bottom:30px;
}

.header h1{
    color:#ea580c;
}

.nav-buttons a{
    text-decoration:none;
    padding:12px 18px;
    border-radius:10px;
    color:white;
    margin-left:10px;
    font-weight:bold;
}

.reports{
    background:#7c3aed;
}

.dashboard{
    background:#2563eb;
}

.print{
    background:#16a34a;
}

.excel{
    background:#ea580c;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
    text-align:center;
}

.card h3{
    color:#64748b;
    margin-bottom:10px;
}

.card p{
    font-size:28px;
    font-weight:bold;
    color:#ea580c;
}

.filter-box{
    background:white;
    padding:20px;
    border-radius:20px;
    margin-bottom:30px;
}

.filter-box input{
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
}

.filter-box button{
    padding:10px 18px;
    border:none;
    border-radius:8px;
    color:white;
    background:#ea580c;
    cursor:pointer;
}

.table-box{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#ea580c;
    color:white;
    padding:15px;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#fff7ed;
}

.amount{
    color:#dc2626;
    font-weight:bold;
}

@media(max-width:768px){

    .header{
        flex-direction:column;
        gap:20px;
    }

    .nav-buttons{
        display:flex;
        flex-wrap:wrap;
        gap:10px;
    }
}

</style>

</head>

<body>

<div class="container">

<div class="header">

<h1>💸 Expense Report</h1>

<div class="nav-buttons">

<a href="view_reports.php" class="reports">
← Reports
</a>

<a href="../dashboard.php" class="dashboard">
🏠 Dashboard
</a>

<a href="#" onclick="window.print()" class="print">
🖨 Print
</a>

<a href="export_expense_excel.php" class="excel">
📥 Excel
</a>

</div>

</div>

<div class="cards">

<div class="card">
<h3>Total Expenses</h3>
<p>
₹<?php echo number_format($total_expense['total'] ?? 0,2); ?>
</p>
</div>

<div class="card">
<h3>Total Entries</h3>
<p><?php echo $total_count['total']; ?></p>
</div>

<div class="card">
<h3>Cash Expenses</h3>
<p><?php echo $cash_count['total']; ?></p>
</div>

<div class="card">
<h3>Bank Expenses</h3>
<p><?php echo $bank_count['total']; ?></p>
</div>

</div>

<div class="filter-box">

<form method="GET">

From:
<input type="date"
       name="from"
       value="<?php echo $_GET['from'] ?? ''; ?>">

To:
<input type="date"
       name="to"
       value="<?php echo $_GET['to'] ?? ''; ?>">

<button type="submit">
Filter
</button>

</form>

</div>

<div class="table-box">

<table>

<tr>
    <th>ID</th>
    <th>Expense Name</th>
    <th>Date</th>
    <th>Payment</th>
    <th>Amount</th>
    <th>Note</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['expense_Name']; ?></td>

<td>
<?php echo date('d-m-Y',
strtotime($row['expense_date'])); ?>
</td>

<td><?php echo $row['payment_method']; ?></td>

<td class="amount">
₹<?php echo number_format($row['amount'],2); ?>
</td>

<td><?php echo $row['note']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>