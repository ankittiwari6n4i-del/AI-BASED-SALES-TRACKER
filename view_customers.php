<?php
include '../includes/auth.php';
include '../includes/db.php';

$result = mysqli_query($conn,
"SELECT * FROM customers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Customers</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial,sans-serif;
        }

        body{
            background:#f4f7fe;
            padding:40px;
        }

        .container{
            max-width:1200px;
            margin:auto;
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
        }

        .header{
            background:linear-gradient(135deg,#2563eb,#7c3aed);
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

        .header-buttons{
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        .btn{
            text-decoration:none;
            padding:12px 18px;
            border-radius:10px;
            font-weight:bold;
            transition:0.3s;
        }

        .dashboard-btn{
            background:white;
            color:#2563eb;
        }

        .dashboard-btn:hover{
            background:#eff6ff;
        }

        .add-btn{
            background:#10b981;
            color:white;
        }

        .add-btn:hover{
            background:#059669;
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
            outline:none;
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

        .edit{
            background:#2563eb;
            color:white;
            text-decoration:none;
            padding:8px 14px;
            border-radius:8px;
        }

        .delete{
            background:#ef4444;
            color:white;
            text-decoration:none;
            padding:8px 14px;
            border-radius:8px;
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

            .edit,
            .delete{
                display:block;
                margin:5px 0;
            }
        }

    </style>

</head>

<body>

<div class="container">

    <div class="header">

        <h2>👥 Customers List</h2>

        <div class="header-buttons">

            <a href="../dashboard.php"
               class="btn dashboard-btn">

               🏠 Dashboard

            </a>

            <a href="add_customer.php"
               class="btn add-btn">

               ➕ Add Customer

            </a>

        </div>

    </div>

    <div class="content">

        <?php
        if(isset($_SESSION['success_message'])){
            echo "<div class='success'>"
            .$_SESSION['success_message'].
            "</div>";

            unset($_SESSION['success_message']);
        }
        ?>

        <div class="search-box">

            <input type="text"
                   id="search"
                   placeholder="🔍 Search Customer..."
                   onkeyup="searchCustomer()">

        </div>

        <table id="customerTable">

            <tr>

                <th>ID</th>
                <th>Name</th>
                <th>Mobile</th>
                <th>Address</th>
                <th>Joined</th>
                <th>Action</th>

            </tr>

            <?php while($row=mysqli_fetch_assoc($result)){ ?>

            <tr>

                <td><?php echo $row['id']; ?></td>

                <td>
                    <?php echo $row['customer_name']; ?>
                </td>

                <td>
                    <?php echo $row['mobile']; ?>
                </td>

                <td>
                    <?php echo $row['address']; ?>
                </td>

                <td>
                    <?php echo date('d-m-Y',
                    strtotime($row['created_at'])); ?>
                </td>

                <td>

                    <a class="edit"
                       href="edit_customer.php?id=<?php echo $row['id']; ?>">

                       ✏ Edit

                    </a>

                    <a class="delete"
                       href="delete_customer.php?id=<?php echo $row['id']; ?>"
                       onclick="return confirm('Delete this customer?')">

                       🗑 Delete

                    </a>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

<script>

function searchCustomer(){

    let input =
    document.getElementById("search")
    .value.toUpperCase();

    let table =
    document.getElementById("customerTable");

    let tr =
    table.getElementsByTagName("tr");

    for(let i=1;i<tr.length;i++){

        let td =
        tr[i].getElementsByTagName("td")[1];

        if(td){

            let txt =
            td.textContent || td.innerText;

            tr[i].style.display =
            txt.toUpperCase().indexOf(input)>-1
            ? ""
            : "none";
        }
    }
}

</script>

</body>
</html>