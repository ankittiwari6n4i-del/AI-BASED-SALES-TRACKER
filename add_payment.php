<?php
include '../includes/auth.php';
include '../includes/db.php';

if(isset($_POST['save'])){

    $invoice_no      = $_POST['invoice_no'];
    $customer_name   = $_POST['customer_name'];
    $payment_date    = $_POST['payment_date'];
    $payment_method  = $_POST['payment_method'];
    $amount          = $_POST['amount'];
    $status          = $_POST['status'];
    $notes           = mysqli_real_escape_string($conn,$_POST['notes']);

    $sql = "INSERT INTO payments
            (
                invoice_no,
                customer_name,
                payment_date,
                payment_method,
                amount,
                status,
                notes
            )
            VALUES
            (
                '$invoice_no',
                '$customer_name',
                '$payment_date',
                '$payment_method',
                '$amount',
                '$status',
                '$notes'
            )";

    if(mysqli_query($conn,$sql)){

        $_SESSION['success_message'] =
        "Payment Added Successfully!";

        header("Location:view_payments.php");
        exit();

    }else{
        $error = mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Payment</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:linear-gradient(135deg,#10b981,#2563eb);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    width:500px;
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    color:#2563eb;
    margin-bottom:25px;
}

label{
    font-weight:bold;
    color:#444;
}

input,
select,
textarea{
    width:100%;
    padding:12px;
    margin-top:8px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:10px;
    box-sizing:border-box;
}

input:focus,
select:focus,
textarea:focus{
    outline:none;
    border-color:#2563eb;
}

button{
    width:100%;
    padding:14px;
    background:#10b981;
    color:white;
    border:none;
    border-radius:10px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#059669;
}

.actions{
    display:flex;
    gap:10px;
    margin-top:15px;
}

.back-btn{
    flex:1;
    text-align:center;
    padding:12px;
    text-decoration:none;
    border-radius:10px;
    color:white;
    font-weight:bold;
}

.view{
    background:#2563eb;
}

.dashboard{
    background:#6b7280;
}

.error{
    color:red;
    margin-bottom:15px;
}

</style>
</head>

<body>

<div class="container">

<h2>💳 Add Payment</h2>

<?php
if(isset($error)){
    echo "<p class='error'>".$error."</p>";
}
?>

<form method="POST">

<label>Invoice Number</label>

<select name="invoice_no"
        id="invoice_no"
        onchange="fillDetails()"
        required>

<option value="">Select Invoice</option>

<?php
$sales = mysqli_query($conn,
"SELECT invoice_no,
        customer_name,
        amount
 FROM sales");

while($sale=mysqli_fetch_assoc($sales)){
?>

<option
value="<?php echo $sale['invoice_no']; ?>"
data-customer="<?php echo $sale['customer_name']; ?>"
data-amount="<?php echo $sale['amount']; ?>">

<?php echo $sale['invoice_no']; ?>

</option>

<?php } ?>

</select>


<label>Customer Name</label>

<input type="text"
       name="customer_name"
       id="customer_name"
       readonly
       required>


<label>Payment Date</label>

<input type="date"
       name="payment_date"
       value="<?php echo date('Y-m-d'); ?>"
       required>


<label>Payment Method</label>

<select name="payment_method" required>

    <option value="Cash">Cash</option>
    <option value="UPI">UPI</option>
    <option value="Card">Card</option>
    <option value="Bank">Bank</option>

</select>


<label>Amount</label>

<input type="number"
       step="0.01"
       name="amount"
       id="amount"
       readonly
       required>


<label>Status</label>

<select name="status">

    <option value="Paid">Paid</option>
    <option value="Pending">Pending</option>
    <option value="Partial">Partial</option>

</select>


<label>Notes</label>

<textarea name="notes"
          rows="4"></textarea>


<button type="submit" name="save">
    Save Payment
</button>

</form>


<div class="actions">

<a href="view_payments.php"
   class="back-btn view">

   📋 View Payments

</a>

<a href="payment_dashboard.php"
   class="back-btn dashboard">

   ← Dashboard

</a>

</div>

</div>


<script>

function fillDetails(){

    let invoice =
    document.getElementById("invoice_no");

    let selected =
    invoice.options[invoice.selectedIndex];

    document.getElementById("customer_name").value =
    selected.getAttribute("data-customer") || "";

    document.getElementById("amount").value =
    selected.getAttribute("data-amount") || "";
}

</script>

</body>
</html>