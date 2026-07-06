<?php
include '../includes/db.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=payment_report.csv');

$output = fopen("php://output", "w");

fputcsv($output,
['Invoice','Customer','Date','Method','Amount','Status']);

$result = mysqli_query($conn,
"SELECT * FROM payments");

while($row=mysqli_fetch_assoc($result)){

    fputcsv($output,[
        $row['invoice_no'],
        $row['customer_name'],
        $row['payment_date'],
        $row['payment_method'],
        $row['amount'],
        $row['status']
    ]);
}

fclose($output);
exit();
?>