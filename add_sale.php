<?php
include '../includes/auth.php';
include '../includes/db.php';

if(isset($_POST['save'])){

    // Auto Generate Invoice Number
    $result = mysqli_query($conn,
    "SELECT id FROM sales ORDER BY id DESC LIMIT 1");

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        $invoice_no = "INV".str_pad($row['id'] + 1, 3, "0", STR_PAD_LEFT);
    }else{
        $invoice_no = "INV001";
    }

    $customer_name  = $_POST['customer_name'];
    $product_id     = $_POST['product_id'];
    $sale_date      = $_POST['sale_date'];
    $item_count     = $_POST['item_count'];
    $payment_method = $_POST['payment_method'];
    $amount         = $_POST['amount'];
    $status         = $_POST['status'];

    // Check Product Stock
    $stock_result = mysqli_query($conn,
    "SELECT stock FROM products WHERE id='$product_id'");

    $stock_data = mysqli_fetch_assoc($stock_result);

    if($item_count > $stock_data['stock']){

        echo "<script>
                alert('Insufficient Stock Available!');
                window.history.back();
              </script>";
        exit();
    }

    // Insert Sale
    $sql = "INSERT INTO sales
    (
        invoice_no,
        customer_name,
        product_id,
        sale_date,
        item_count,
        payment_method,
        amount,
        status
    )
    VALUES
    (
        '$invoice_no',
        '$customer_name',
        '$product_id',
        '$sale_date',
        '$item_count',
        '$payment_method',
        '$amount',
        '$status'
    )";

    if(mysqli_query($conn,$sql)){

        // Reduce Product Stock
        mysqli_query($conn,
        "UPDATE products
         SET stock = stock - '$item_count'
         WHERE id='$product_id'");

        // Success Message
        $_SESSION['success_message'] =
        "Sale Added Successfully! Invoice No: ".$invoice_no;

        // Redirect Dashboard
        header("Location: ../dashboard.php");
        exit();

    }else{

        echo "Error : ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Sale</title>

<style>

body{
    font-family:Arial;
    background:#f4f7fe;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.container{
    width:500px;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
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
select{
    width:100%;
    padding:12px;
    margin-top:8px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:10px;
    font-size:15px;
}

button{
    width:100%;
    padding:14px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:10px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#1d4ed8;
}
.return-btn{
    display:block;
    text-align:center;
    margin-top:15px;
    padding:12px;
    background:#10b981;
    color:white;
    text-decoration:none;
    border-radius:10px;
    font-weight:bold;
    transition:0.3s;
}

.return-btn:hover{
    background:#059669;
}

</style>

</head>

<body>

<div class="container">

<h2>Add New Sale</h2>

<form method="POST">

<label>Customer Name</label>
<input type="text"
       name="customer_name"
       required>

<label>Product</label>

<select name="product_id"
        id="product_id"
        required>

<option value="">
Select Product
</option>

<?php
$products = mysqli_query($conn,
"SELECT * FROM products WHERE stock > 0");

while($product=mysqli_fetch_assoc($products)){
?>

<option
value="<?php echo $product['id']; ?>"
data-price="<?php echo $product['price']; ?>">

<?php
echo $product['product_name']
." (Stock: ".$product['stock'].")";
?>

</option>

<?php } ?>

</select>

<label>Sale Date</label>
<input type="date"
       name="sale_date"
       required>

<label>Item Count</label>
<input type="number"
       id="item_count"
       name="item_count"
       required>

<label>Product Price</label>
<input type="number"
       id="price"
       readonly>

<label>Payment Method</label>

<select name="payment_method" required>

<option value="Cash">Cash</option>
<option value="UPI">UPI</option>
<option value="Card">Card</option>
<option value="Bank">Bank</option>

</select>

<label>Total Amount</label>
<input type="number"
       step="0.01"
       id="amount"
       name="amount"
       readonly>

<label>Status</label>

<select name="status">

<option value="Completed">
Completed
</option>

<option value="Pending">
Pending
</option>

</select>

<button type="submit" name="save">
Save Sale
</button>

</form>

<a href="view_sales.php" class="return-btn">
    ⬅ Return to View Sales
</a>

</div>

<script>

const product =
document.getElementById('product_id');

const price =
document.getElementById('price');

const quantity =
document.getElementById('item_count');

const amount =
document.getElementById('amount');

product.addEventListener('change',function(){

    let selected =
    this.options[this.selectedIndex];

    let productPrice =
    selected.getAttribute('data-price');

    price.value = productPrice;

    calculateAmount();
});

quantity.addEventListener('input',
calculateAmount);

function calculateAmount(){

    let p = parseFloat(price.value) || 0;

    let q = parseInt(quantity.value) || 0;

    amount.value = (p * q).toFixed(2);
}

</script>

</body>
</html>