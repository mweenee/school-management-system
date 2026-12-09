<?php
require "../config/auth.php";
require "../config/db.php";


if (!isset($_GET['id'])) {
    header("Location: view_payments.php");
    exit();
}


$id = $_GET['id'];

$stmt = $db->prepare("
    SELECT 
        payments.*,
        students.fullname,
        students.student_no,
        students.grade
    FROM payments
    JOIN students 
    ON payments.student_id = students.id
    WHERE payments.id = ?
");


$stmt->execute([$id]);

$payment = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$payment) {
    die("Payment not found");
}


// calculate balance

$stmt = $db->prepare("
    SELECT 
        students.fee_amount,
        IFNULL(SUM(payments.amount),0) AS paid
    FROM students
    LEFT JOIN payments
    ON students.id = payments.student_id
    WHERE students.id = ?
    GROUP BY students.id
");


$stmt->execute([$payment['student_id']]);

$balance = $stmt->fetch(PDO::FETCH_ASSOC);


$remaining = 
$balance['fee_amount'] - $balance['paid'];

?>


<!DOCTYPE html>
<html>

<head>

<title>Payment Receipt</title>

<style>

body{
    font-family: Arial;
}

.receipt{

    width:600px;
    margin:auto;
    border:1px solid black;
    padding:30px;

}


h1,h2{
    text-align:center;
}


table{

    width:100%;
    border-collapse:collapse;

}


td{

    padding:8px;

}


.print{

    margin-top:20px;
    text-align:center;

}


</style>

</head>


<body>


<div class="receipt">


<h1>School Management System</h1>

<h2>Payment Receipt</h2>


<hr>


<table>


<tr>
<td>Receipt No:</td>
<td><?= $payment['id'] ?></td>
</tr>


<tr>
<td>Student:</td>
<td><?= $payment['fullname'] ?></td>
</tr>


<tr>
<td>Student Number:</td>
<td><?= $payment['student_no'] ?></td>
</tr>


<tr>
<td>Grade:</td>
<td><?= $payment['grade'] ?></td>
</tr>


<tr>
<td>Term:</td>
<td><?= $payment['term'] ?></td>
</tr>


<tr>
<td>Date:</td>
<td><?= $payment['payment_date'] ?></td>
</tr>


<tr>
<td>Amount Paid:</td>
<td>
K<?= number_format($payment['amount'],2) ?>
</td>
</tr>


<tr>
<td>Description:</td>
<td><?= $payment['description'] ?></td>
</tr>


<tr>
<td>Balance Remaining:</td>
<td>
K<?= number_format($remaining,2) ?>
</td>
</tr>


</table>


<hr>


<p style="text-align:center;">
Thank you for your payment.
</p>


<div class="print">

<button onclick="window.print()">
Print Receipt
</button>

</div>


</div>


</body>

</html>