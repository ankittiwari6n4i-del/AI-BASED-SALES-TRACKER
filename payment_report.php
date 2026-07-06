<?php
include '../includes/auth.php';
include '../includes/db.php';

/* Summary Cards */

$total_payment = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT SUM(amount) AS total FROM payments"));

$paid = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT SUM(amount) AS total
FROM payments
WHERE status='Paid'"));

$pending = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) AS total
FROM payments
WHERE status='Pending'"));

$partial = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) AS total
FROM payments
WHERE status='Partial'"));

$result = mysqli_query($conn,
"SELECT * FROM payments ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Payment Report</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#f4f7fe;
    padding:30px;
}

.container{
    max-width:1300px;
    margin:auto;
}

.header{
    background:linear-gradient(135deg,#2563eb,#10b981);
    color:white;
    padding:25px;
    border-radius:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
}

.header h2{
    font-size:30px;
}

.btn{
    background:white;
    color:#2563eb;
    text-decoration:none;
    padding:12px 18px;
    border-radius:10px;
    font-weight:bold;
    margin:5px;
}

.btn:hover{
    background:#eff6ff;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    margin:30px 0;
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
}

.card p{
    margin-top:10px;
    font-size:28px;
    font-weight:bold;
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
}

.table-box{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#eff6ff;
    padding:15px;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #eee;
}

tr:hover{
    background:#f8fafc;
}

.paid{
    background:#dcfce7;
    color:#166534;
    padding:6px 12px;
    border-radius:20px;
}

.pending{
    background:#fef3c7;
    color:#92400e;
    padding:6px 12px;
    border-radius:20px;
}

.partial{
    background:#dbeafe;
    color:#1d4ed8;
    padding:6px 12px;
    border-radius:20px;
}

@media(max-width:768px){

    body{
        padding:15px;
    }

    .header{
        text-align:center;
        justify-content:center;
    }
}

</style>
</head>

<body>

<div class="container">

<div class="header">

    <h2>💳 Payment Report</h2>

    <div>

        <a href="payment_dashboard.php" class="btn">
            🏠 Dashboard
        </a>

        <a href="#" onclick="window.print()" class="btn">
            🖨 Print
        </a>

        <a href="export_payment_csv.php" class="btn">
            📥 Export CSV
        </a>

    </div>

</div>
<div class="cards">

<div class="card">
    <h3>Total Payments</h3>
    <p>
        ₹<?php echo number_format($total_payment['total'] ?? 0,2); ?>
    </p>
</div>

<div class="card">
    <h3>Paid Amount</h3>
    <p>
        ₹<?php echo number_format($paid['total'] ?? 0,2); ?>
    </p>
</div>

<div class="card">
    <h3>Pending Payments</h3>
    <p>
        <?php echo $pending['total']; ?>
    </p>
</div>

<div class="card">
    <h3>Partial Payments</h3>
    <p>
        <?php echo $partial['total']; ?>
    </p>
</div>

</div>
<div class="search-box">

<input type="text"
       id="search"
       placeholder="🔍 Search Invoice or Customer"
       onkeyup="searchPayment()">

</div>

<div class="table-box">

<table id="paymentTable">

<tr>
    <th>Invoice</th>
    <th>Customer</th>
    <th>Date</th>
    <th>Method</th>
    <th>Amount</th>
    <th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['invoice_no']; ?></td>

<td><?php echo $row['customer_name']; ?></td>

<td>
<?php echo date('d-m-Y',
strtotime($row['payment_date'])); ?>
</td>

<td><?php echo $row['payment_method']; ?></td>

<td>
₹<?php echo number_format($row['amount'],2); ?>
</td>

<td>
<span class="<?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</span>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>
<script>

function searchPayment(){

    let input =
    document.getElementById("search")
    .value.toUpperCase();

    let table =
    document.getElementById("paymentTable");

    let tr =
    table.getElementsByTagName("tr");

    for(let i=1;i<tr.length;i++){

        let invoice =
        tr[i].getElementsByTagName("td")[0];

        let customer =
        tr[i].getElementsByTagName("td")[1];

        if(invoice && customer){

            let text =
            invoice.innerText +
            customer.innerText;

            tr[i].style.display =
            text.toUpperCase().indexOf(input)>-1
            ? ""
            : "none";
        }
    }
}

</script>

</body>
</html>