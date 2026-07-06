<?php
include '../includes/auth.php';
include '../includes/db.php';

/* Total Customers */
$total_customers = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM customers")
);

/* Latest Customers */
$latest = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS total
     FROM customers
     WHERE DATE(created_at)=CURDATE()")
);

/* Customer Data */
$result = mysqli_query($conn,
"SELECT * FROM customers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Customer Report</title>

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
    color:#06b6d4;
}

.nav-buttons a{
    text-decoration:none;
    color:white;
    padding:12px 18px;
    border-radius:10px;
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
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.card h3{
    color:#64748b;
    margin-bottom:10px;
}

.card p{
    color:#06b6d4;
    font-size:30px;
    font-weight:bold;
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
    background:#06b6d4;
    color:white;
    padding:15px;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f0fdff;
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

<h1>👥 Customer Report</h1>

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

<a href="export_customer_excel.php" class="excel">
📥 Excel
</a>

</div>

</div>

<div class="cards">

<div class="card">
    <h3>Total Customers</h3>
    <p><?php echo $total_customers['total']; ?></p>
</div>

<div class="card">
    <h3>Today's Added</h3>
    <p><?php echo $latest['total']; ?></p>
</div>

</div>

<div class="table-box">

<table>

<tr>
    <th>ID</th>
    <th>Customer Name</th>
    <th>Mobile</th>
    <th>Address</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['customer_name']; ?></td>

<td><?php echo $row['mobile']; ?></td>

<td><?php echo $row['address']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>