<?php
require "../config/auth.php";
require "../config/db.php";

$id = $_GET['id'] ?? null;

if(!$id){
    header("Location: view.php");
    exit();
}

// student
$stmt = $db->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// payments
$stmt = $db->prepare("SELECT * FROM payments WHERE student_id=?");
$stmt->execute([$id]);
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// total paid
$stmt = $db->prepare("SELECT IFNULL(SUM(amount),0) FROM payments WHERE student_id=?");
$stmt->execute([$id]);
$paid = $stmt->fetchColumn();

$balance = $student['fee_amount'] - $paid;
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="main">

<h2>Student Statement</h2>

<h3><?= htmlspecialchars($student['fullname']) ?></h3>

<p>
Fee: K<?= number_format($student['fee_amount'],2) ?><br>
Paid: K<?= number_format($paid,2) ?><br>

<?php if($balance > 0): ?>
<span style="color:red;">Balance: K<?= number_format($balance,2) ?></span>
<?php else: ?>
<span style="color:green;">Fully Paid</span>
<?php endif; ?>
</p>

<hr>

<h3>Payments</h3>

<table border="1" cellpadding="10">
<tr>
    <th>Date</th>
    <th>Amount</th>
    <th>Term</th>
</tr>

<?php foreach($payments as $p): ?>
<tr>
    <td><?= $p['payment_date'] ?></td>
    <td>K<?= number_format($p['amount'],2) ?></td>
    <td><?= $p['term'] ?></td>
</tr>
<?php endforeach; ?>
</table>

</div>