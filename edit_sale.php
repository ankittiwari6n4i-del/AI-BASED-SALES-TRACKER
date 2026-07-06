<?php
include '../includes/auth.php';
include '../includes/db.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM sales WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $customer_name = $_POST['customer_name'];
    $product_id = $_POST['product_id'];
    $sale_date = $_POST['sale_date'];
    $item_count = $_POST['item_count'];
    $payment_method = $_POST['payment_method'];
    $amount = $_POST['amount'];
    $status = $_POST['status'];

    $sql = "UPDATE sales SET
            customer_name='$customer_name',
            product_id='$product_id',
            sale_date='$sale_date',
            item_count='$item_count',
            payment_method='$payment_method',
            amount='$amount',
            status='$status'
            WHERE id='$id'";

    if(mysqli_query($conn,$sql)){
        $_SESSION['success_message'] = "Sale Updated Successfully!";
        header("Location: view_sales.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Sale</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:linear-gradient(135deg,#667eea,#764ba2);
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
            color:#4f46e5;
            margin-bottom:25px;
        }

        label{
            font-weight:600;
            color:#444;
            display:block;
            margin-top:15px;
        }

        input,
        select{
            width:100%;
            padding:12px;
            border:1px solid #ddd;
            border-radius:10px;
            margin-top:8px;
            box-sizing:border-box;
            font-size:15px;
        }

        input:focus,
        select:focus{
            outline:none;
            border-color:#4f46e5;
        }

        .btn{
            width:100%;
            padding:14px;
            border:none;
            border-radius:10px;
            font-size:16px;
            cursor:pointer;
            margin-top:20px;
            color:white;
            background:linear-gradient(135deg,#2563eb,#4f46e5);
        }

        .btn:hover{
            opacity:0.9;
        }

        .back-btn{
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

.back-btn:hover{
    background:#059669;
}
        

    </style>
</head>

<body>

<div class="container">

    <h2>✏️ Edit Sale</h2>

    <form method="POST">

        <label>Customer Name</label>

        <input type="text"
               name="customer_name"
               value="<?php echo $row['customer_name']; ?>"
               required>


        <label>Product</label>

        <select name="product_id"
                id="product"
                onchange="updatePrice()"
                required>

            <?php
            $products = mysqli_query($conn,
            "SELECT * FROM products");

            while($product = mysqli_fetch_assoc($products)){
            ?>

            <option value="<?php echo $product['id']; ?>"
                    data-price="<?php echo $product['price']; ?>"

                <?php
                if($product['id']==$row['product_id'])
                    echo "selected";
                ?>>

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
               value="<?php echo $row['sale_date']; ?>"
               required>


        <label>Item Count</label>

        <input type="number"
               id="item_count"
               name="item_count"
               value="<?php echo $row['item_count']; ?>"
               onkeyup="calculateAmount()"
               required>


        <label>Product Price</label>

        <input type="number"
               step="0.01"
               id="price"
               readonly>


        <label>Payment Method</label>

        <select name="payment_method">

            <option value="Cash"
            <?php if($row['payment_method']=="Cash") echo "selected"; ?>>
            Cash
            </option>

            <option value="UPI"
            <?php if($row['payment_method']=="UPI") echo "selected"; ?>>
            UPI
            </option>

            <option value="Card"
            <?php if($row['payment_method']=="Card") echo "selected"; ?>>
            Card
            </option>

            <option value="Bank"
            <?php if($row['payment_method']=="Bank") echo "selected"; ?>>
            Bank
            </option>

        </select>


        <label>Total Amount</label>

        <input type="number"
               step="0.01"
               id="amount"
               name="amount"
               value="<?php echo $row['amount']; ?>"
               readonly>


        <label>Status</label>

        <select name="status">

            <option value="Completed"
            <?php if($row['status']=="Completed") echo "selected"; ?>>
            Completed
            </option>

            <option value="Pending"
            <?php if($row['status']=="Pending") echo "selected"; ?>>
            Pending
            </option>

        </select>


        <button class="btn"
                type="submit"
                name="update">

            Update Sale

        </button>

    </form>

    <a href="view_sales.php"
       class="back-btn">

       ← Back to Sales

    </a>

</div>


<script>

function updatePrice(){

    var product =
        document.getElementById("product");

    var price =
        product.options[
        product.selectedIndex
        ].getAttribute("data-price");

    document.getElementById("price").value =
        price;

    calculateAmount();
}

function calculateAmount(){

    var qty =
        document.getElementById("item_count").value;

    var price =
        document.getElementById("price").value;

    document.getElementById("amount").value =
        qty * price;
}

window.onload = updatePrice;

</script>

</body>
</html>