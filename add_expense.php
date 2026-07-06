<?php
include '../includes/auth.php';
include '../includes/db.php';

if(isset($_POST['save'])){

    $expense_Name = mysqli_real_escape_string($conn, $_POST['expense_Name']);
    $expense_date = $_POST['expense_date'];
    $payment_method = $_POST['payment_method'];
    $amount = $_POST['amount'];
    $note = mysqli_real_escape_string($conn, $_POST['note']);

    $sql = "INSERT INTO expenses
            (expense_Name, expense_date, payment_method, amount, note)
            VALUES
            ('$expense_Name', '$expense_date', '$payment_method', '$amount', '$note')";

    if(mysqli_query($conn, $sql)){

        header("Location: view_expenses.php");
        exit();

    }else{
        $error = "Error : " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Expense</title>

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
            background:linear-gradient(135deg,#ef4444,#f97316);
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
            border-color:#ef4444;
            box-shadow:0 0 10px rgba(239,68,68,0.2);
        }

        textarea{
            resize:none;
        }

        .error{
            background:#fee2e2;
            color:#b91c1c;
            padding:12px;
            border-radius:10px;
            margin-bottom:20px;
        }

        .btn-group{
            display:flex;
            gap:15px;
            margin-top:10px;
        }

        .save-btn{
            flex:1;
            background:linear-gradient(135deg,#ef4444,#f97316);
            color:white;
            border:none;
            padding:14px;
            border-radius:12px;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
        }

        .save-btn:hover{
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
        <h2>💸 Add New Expense</h2>
    </div>

    <div class="form-box">

        <?php
        if(isset($error)){
            echo "<div class='error'>$error</div>";
        }
        ?>

        <form method="POST">

            <label>Expense Name</label>
            <input type="text"
                   name="expense_Name"
                   placeholder="Enter Expense Name"
                   required>

            <label>Expense Date</label>
            <input type="date"
                   name="expense_date"
                   value="<?php echo date('Y-m-d'); ?>"
                   required>

            <label>Payment Method</label>

            <select name="payment_method" required>

                <option value="">Select Method</option>

                <option value="Cash">💵 Cash</option>

                <option value="UPI">📱 UPI</option>

                <option value="Card">💳 Card</option>

                <option value="Bank">🏦 Bank</option>

            </select>

            <label>Amount</label>

            <input type="number"
                   step="0.01"
                   name="amount"
                   placeholder="Enter Amount"
                   required>

            <label>Note</label>

            <textarea name="note"
                      rows="4"
                      placeholder="Write additional notes..."></textarea>

            <div class="btn-group">

                <button type="submit"
                        name="save"
                        class="save-btn">
                    💾 Save Expense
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