<?php
include '../includes/auth.php';
include '../includes/db.php';

$result = mysqli_query($conn,
"SELECT * FROM payments ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Payments</title>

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
    background:white;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
    overflow:hidden;
}

.header{
    background:linear-gradient(135deg,#10b981,#2563eb);
    color:white;
    padding:25px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:15px;
}

.header h2{
    font-size:30px;
}

.top-buttons{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.btn{
    text-decoration:none;
    background:white;
    color:#2563eb;
    padding:12px 18px;
    border-radius:10px;
    font-weight:bold;
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-2px);
    background:#eff6ff;
}

.content{
    padding:30px;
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
    font-size:15px;
}

.search-box input:focus{
    outline:none;
    border-color:#2563eb;
}

.table-box{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#eff6ff;
    color:#1e293b;
    padding:15px;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #e5e7eb;
}

tr:hover{
    background:#f8fafc;
}

.amount{
    color:#16a34a;
    font-weight:bold;
}

.paid{
    background:#dcfce7;
    color:#166534;
    padding:6px 12px;
    border-radius:20px;
    font-weight:bold;
}

.pending{
    background:#fef3c7;
    color:#92400e;
    padding:6px 12px;
    border-radius:20px;
    font-weight:bold;
}

.partial{
    background:#dbeafe;
    color:#1d4ed8;
    padding:6px 12px;
    border-radius:20px;
    font-weight:bold;
}

.edit{
    background:#2563eb;
    color:white;
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
    margin-right:5px;
}

.delete{
    background:#ef4444;
    color:white;
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
}

.edit:hover{
    background:#1d4ed8;
}

.delete:hover{
    background:#dc2626;
}

.success{
    background:#dcfce7;
    color:#166534;
    padding:12px;
    border-radius:10px;
    margin-bottom:20px;
}

@media(max-width:768px){

    body{
        padding:15px;
    }

    .header{
        flex-direction:column;
        text-align:center;
    }

    .top-buttons{
        justify-content:center;
    }
}

</style>
</head>

<body>

<div class="container">

    <div class="header">

        <h2>💳 Payment History</h2>

        <div class="top-buttons">

            <a href="add_payment.php" class="btn">
                ➕ Add Payment
            </a>

            <a href="payment_dashboard.php" class="btn">
                📊 Dashboard
            </a>

        </div>

    </div>

    <div class="content">

        <?php
        if(isset($_SESSION['success_message'])){
            echo "<div class='success'>
                    ".$_SESSION['success_message']."
                  </div>";

            unset($_SESSION['success_message']);
        }
        ?>

        <div class="search-box">

            <input type="text"
                   id="search"
                   placeholder="🔍 Search Invoice or Customer..."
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
                    <th>Actions</th>
                </tr>

                <?php while($row=mysqli_fetch_assoc($result)){ ?>

                <tr>

                    <td>
                        <?php echo $row['invoice_no']; ?>
                    </td>

                    <td>
                        <?php echo $row['customer_name']; ?>
                    </td>

                    <td>
                        <?php echo date('d-m-Y',
                        strtotime($row['payment_date'])); ?>
                    </td>

                    <td>
                        <?php echo $row['payment_method']; ?>
                    </td>

                    <td class="amount">
                        ₹<?php echo number_format($row['amount'],2); ?>
                    </td>

                    <td>
                        <span class="<?php echo strtolower($row['status']); ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>

                    <td>

                        <a href="edit_payment.php?id=<?php echo $row['id']; ?>"
                           class="edit">
                            ✏ Edit
                        </a>

                        <a href="delete_payment.php?id=<?php echo $row['id']; ?>"
                           class="delete"
                           onclick="return confirm('Delete this payment?')">
                            🗑 Delete
                        </a>

                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

<script>

function searchPayment(){

    let input =
    document.getElementById("search").value.toUpperCase();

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
            invoice.innerText + customer.innerText;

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