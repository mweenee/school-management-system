<?php
require "../config/auth.php";
require "../config/db.php";


$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
}


$stmt = $db->prepare("
    SELECT 
        payments.*,
        students.fullname
    FROM payments
    JOIN students 
    ON payments.student_id = students.id
    WHERE students.fullname LIKE ?
    ORDER BY payments.id DESC
");


$stmt->execute([
    "%$search%"
]);


$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>


<div class="main">

<?php if(isset($_GET['deleted'])): ?>

<div style="
    background:#d4edda;
    color:#155724;
    padding:10px;
    margin-bottom:15px;
    border:1px solid #c3e6cb;
">
    Payment deleted successfully.
</div>

<?php endif; ?>

<h2>Payments</h2>


<a href="add_payment.php">
    Add Payment
</a>


<br><br>


<form method="GET">

<input 
type="text" 
name="search"
placeholder="Search student name"
value="<?= $search ?>"
>


<button>
Search
</button>


</form>


<br>


<table border="1" cellpadding="10">


<tr>

<th>ID</th>
<th>Student</th>
<th>Amount</th>
<th>Term</th>
<th>Date</th>
<th>Description</th>
<th>Action</th>

</tr>


<?php foreach($payments as $payment): ?>


<tr>

<td><?= $payment['id'] ?></td>

<td><?= $payment['fullname'] ?></td>

<td>
K<?= number_format($payment['amount'],2) ?>
</td>

<td>
<?= $payment['term'] ?>
</td>

<td>
<?= $payment['payment_date'] ?>
</td>

<td>
<?= $payment['description'] ?>
</td>


<td>

<a href="edit_payment.php?id=<?= $payment['id'] ?>">
Edit
</a>


|

<a href="../receipts/view_receipt.php?id=<?= $payment['id'] ?>"
class="btn btn-success btn-sm">

<i class="bi bi-receipt"></i>

Receipt

</a>



<a href="delete_payment.php?id=<?= $payment['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete payment?')">

Delete

</a>


|

<a href="receipt.php?id=<?= $payment['id'] ?>">
Receipt
</a>


</td>


</tr>


<?php endforeach; ?>


</table>


</div>