<?php
include 'includes/auth.php';
include 'includes/db.php';

/* Total Sales */
$sales_query = mysqli_query($conn,
"SELECT SUM(amount) AS total_sales FROM sales");
$total_sales = mysqli_fetch_assoc($sales_query)['total_sales'] ?? 0;

/* Total Expenses */
$expense_query = mysqli_query($conn,
"SELECT SUM(amount) AS total_expenses FROM expenses");
$total_expenses = mysqli_fetch_assoc($expense_query)['total_expenses'] ?? 0;

/* Net Profit */
$net_profit = $total_sales - $total_expenses;

/* Total Orders */
$order_query = mysqli_query($conn,
"SELECT COUNT(*) AS total_orders FROM sales");
$total_orders = mysqli_fetch_assoc($order_query)['total_orders'] ?? 0;

/* Total Products */
$product_query = mysqli_query($conn,
"SELECT COUNT(*) AS total_products FROM products");
$total_products = mysqli_fetch_assoc($product_query)['total_products'] ?? 0;

/* Total Customers */
$customer_query = mysqli_query($conn,
"SELECT COUNT(*) AS total_customers FROM customers");
$total_customers = mysqli_fetch_assoc($customer_query)['total_customers'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Sales Tracker</title>

    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main-content">

    <?php include 'includes/header.php'; ?>

    <!-- Success Message -->
    <?php
    if(isset($_GET['success'])){
        echo "
        <div style='
            background:#dcfce7;
            color:#166534;
            padding:12px;
            margin-bottom:20px;
            border-radius:8px;
        '>
            ".htmlspecialchars($_GET['success'])."
        </div>";
    }
    ?>

    <!-- Dashboard Cards -->

    <div class="cards">

        <div class="card sales">
            <h3>💰 Total Sales</h3>
            <p>₹<?php echo number_format($total_sales,2); ?></p>
        </div>

        <div class="card expense">
            <h3>💸 Total Expenses</h3>
            <p>₹<?php echo number_format($total_expenses,2); ?></p>
        </div>

        <div class="card profit">
            <h3>📈 Net Profit</h3>
            <p>₹<?php echo number_format($net_profit,2); ?></p>
        </div>

        <div class="card order">
            <h3>🛒 Total Orders</h3>
            <p><?php echo $total_orders; ?></p>
        </div>

        <div class="card product">
            <h3>📦 Total Products</h3>
            <p><?php echo $total_products; ?></p>
        </div>

        <div class="card customer">
            <h3>👥 Total Customers</h3>
            <p><?php echo $total_customers; ?></p>
        </div>

    </div>


    <!-- Recent Sales -->

    <div class="table-section">

        <h3>🕒 Recent Sales</h3>

        <table>

            <tr>
                <th>Invoice</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>

            <?php
            $recent_sales = mysqli_query($conn,
            "SELECT * FROM sales
             ORDER BY id DESC
             LIMIT 5");

            while($row = mysqli_fetch_assoc($recent_sales)){
            ?>

            <tr>

                <td>
                    <?php echo $row['invoice_no']; ?>
                </td>

                <td>
                    <?php echo $row['customer_name']; ?>
                </td>

                <td>
                    <?php
                    echo date(
                        'd/m/Y',
                        strtotime($row['sale_date'])
                    );
                    ?>
                </td>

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

</body>
</html>