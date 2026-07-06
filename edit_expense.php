<?php
include '../includes/auth.php';
include '../includes/db.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM expenses WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $expense_Name = mysqli_real_escape_string($conn,$_POST['expense_Name']);
    $expense_date = $_POST['expense_date'];
    $payment_method = $_POST['payment_method'];
    $amount = $_POST['amount'];
    $note = mysqli_real_escape_string($conn,$_POST['note']);

    mysqli_query($conn,

    "UPDATE expenses SET

    expense_Name='$expense_Name',
    expense_date='$expense_date',
    payment_method='$payment_method',
    amount='$amount',
    note='$note'

    WHERE id='$id'");

    header("Location:view_expenses.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Expense</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial,sans-serif;
        }

        body{
            background:#f4f7fe;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:30px;
        }

        .container{
            width:100%;
            max-width:550px;
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
        }

        .header{
            background:linear-gradient(135deg,#f97316,#ef4444);
            color:white;
            padding:25px;
            text-align:center;
        }

        .header h2{
            font-size:30px;
        }

        .form-box{
            padding:30px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
            color:#374151;
        }

        input,
        select,
        textarea{
            width:100%;
            padding:14px;
            margin-bottom:20px;
            border:1px solid #d1d5db;
            border-radius:12px;
            font-size:15px;
            transition:0.3s;
        }

        input:focus,
        select:focus,
        textarea:focus{
            outline:none;
            border-color:#f97316;
            box-shadow:0 0 10px rgba(249,115,22,0.2);
        }

        textarea{
            resize:none;
        }

        .btn-group{
            display:flex;
            gap:15px;
            margin-top:10px;
        }

        .update-btn{
            flex:1;
            background:linear-gradient(135deg,#f97316,#ef4444);
            color:white;
            border:none;
            padding:14px;
            border-radius:12px;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
        }

        .update-btn:hover{
            transform:translateY(-2px);
            opacity:0.9;
        }

        .back-btn{
            flex:1;
            text-align:center;
            text-decoration:none;
            background:#e5e7eb;
            color:#374151;
            padding:14px;
            border-radius:12px;
            font-weight:bold;
            transition:0.3s;
        }

        .back-btn:hover{
            background:#d1d5db;
        }

        @media(max-width:600px){

            .btn-group{
                flex-direction:column;
            }

            .header h2{
                font-size:24px;
            }
        }

    </style>

</head>

<body>

<div class="container">

    <div class="header">
        <h2>✏️ Edit Expense</h2>
    </div>

    <div class="form-box">

        <form method="POST">

            <label>Expense Name</label>

            <input type="text"
                   name="expense_Name"
                   value="<?php echo htmlspecialchars($row['expense_Name']); ?>"
                   required>

            <label>Expense Date</label>

            <input type="date"
                   name="expense_date"
                   value="<?php echo $row['expense_date']; ?>"
                   required>

            <label>Payment Method</label>

            <select name="payment_method" required>

                <option value="Cash"
                <?php if($row['payment_method']=="Cash") echo "selected"; ?>>
                💵 Cash
                </option>

                <option value="UPI"
                <?php if($row['payment_method']=="UPI") echo "selected"; ?>>
                📱 UPI
                </option>

                <option value="Card"
                <?php if($row['payment_method']=="Card") echo "selected"; ?>>
                💳 Card
                </option>

                <option value="Bank"
                <?php if($row['payment_method']=="Bank") echo "selected"; ?>>
                🏦 Bank
                </option>

            </select>

            <label>Amount</label>

            <input type="number"
                   step="0.01"
                   name="amount"
                   value="<?php echo $row['amount']; ?>"
                   required>

            <label>Note</label>

            <textarea name="note"
                      rows="4"><?php echo htmlspecialchars($row['note']); ?></textarea>

            <div class="btn-group">

                <button type="submit"
                        name="update"
                        class="update-btn">
                    💾 Update Expense
                </button>

                <a href="view_expenses.php"
                   class="back-btn">
                    🔙 Return to View
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>