<?php
include '../includes/auth.php';
include '../includes/db.php';

$id = $_GET['id'];

$result = mysqli_query($conn,
"SELECT * FROM payments WHERE id='$id'");

$payment = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $invoice_no     = $_POST['invoice_no'];
    $customer_name  = $_POST['customer_name'];
    $payment_date   = $_POST['payment_date'];
    $payment_method = $_POST['payment_method'];
    $amount         = $_POST['amount'];
    $status         = $_POST['status'];
    $notes          = mysqli_real_escape_string($conn,$_POST['notes']);

    $sql = "UPDATE payments SET

            invoice_no='$invoice_no',
            customer_name='$customer_name',
            payment_date='$payment_date',
            payment_method='$payment_method',
            amount='$amount',
            status='$status',
            notes='$notes'

            WHERE id='$id'";

    if(mysqli_query($conn,$sql)){

        $_SESSION['success_message'] =
        "Payment Updated Successfully!";

        header("Location:view_payments.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Payment</title>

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

.update-btn{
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

.update-btn:hover{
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

</style>
</head>

<body>

<div class="container">

<h2>✏️ Edit Payment</h2>

<form method="POST">

<label>Invoice Number</label>

<select name="invoice_no"
        id="invoice_no"
        onchange="fillDetails()"
        required>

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
data-amount="<?php echo $sale['amount']; ?>"

<?php
if($sale['invoice_no']==$payment['invoice_no'])
echo "selected";
?>>

<?php echo $sale['invoice_no']; ?>

</option>

<?php } ?>

</select>


<label>Customer Name</label>

<input type="text"
       name="customer_name"
       id="customer_name"
       value="<?php echo $payment['customer_name']; ?>"
       readonly>


<label>Payment Date</label>

<input type="date"
       name="payment_date"
       value="<?php echo $payment['payment_date']; ?>"
       required>


<label>Payment Method</label>

<select name="payment_method">

<option value="Cash"
<?php if($payment['payment_method']=="Cash") echo "selected"; ?>>
Cash
</option>

<option value="UPI"
<?php if($payment['payment_method']=="UPI") echo "selected"; ?>>
UPI
</option>

<option value="Card"
<?php if($payment['payment_method']=="Card") echo "selected"; ?>>
Card
</option>

<option value="Bank"
<?php if($payment['payment_method']=="Bank") echo "selected"; ?>>
Bank
</option>

</select>


<label>Amount</label>

<input type="number"
       step="0.01"
       name="amount"
       id="amount"
       value="<?php echo $payment['amount']; ?>"
       readonly>


<label>Status</label>

<select name="status">

<option value="Paid"
<?php if($payment['status']=="Paid") echo "selected"; ?>>
Paid
</option>

<option value="Pending"
<?php if($payment['status']=="Pending") echo "selected"; ?>>
Pending
</option>

<option value="Partial"
<?php if($payment['status']=="Partial") echo "selected"; ?>>
Partial
</option>

</select>


<label>Notes</label>

<textarea name="notes"
          rows="4"><?php echo $payment['notes']; ?></textarea>


<button type="submit"
        name="update"
        class="update-btn">

    Update Payment

</button>

</form>

<div class="actions">

    <a href="view_payments.php"
       class="back-btn view">

       📋 View Payments

    </a>

    <a href="payment_dashboard.php"
       class="back-btn dashboard">

       🏠 Dashboard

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
    selected.getAttribute("data-customer");

    document.getElementById("amount").value =
    selected.getAttribute("data-amount");
}

window.onload = fillDetails;

</script>

</body>
</html>