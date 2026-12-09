<?php

require "../config/auth.php";
require "../config/db.php";


if(!isset($_GET['id'])){

    header("Location: ../accountant_dashboard.php");
    exit();

}


$student_id = $_GET['id'];


// GET STUDENT DETAILS

$stmt = $db->prepare("
    SELECT *
    FROM students
    WHERE id = ?
");

$stmt->execute([$student_id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);



if(!$student){

    echo "Student not found";
    exit();

}




// GET PAYMENTS

$stmt = $db->prepare("
    SELECT *
    FROM payments
    WHERE student_id = ?

    ORDER BY payment_date ASC
");


$stmt->execute([$student_id]);


$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);



// TOTAL PAID

$totalPaid = 0;


foreach($payments as $p){

    $totalPaid += $p['amount'];

}



$balance = $student['fee_amount'] - $totalPaid;


?>


<?php include "../includes/header.php"; ?>

<?php include "../includes/sidebar.php"; ?>



<main class="col-md-10 ms-sm-auto px-md-4">



<div class="card p-4">


<h2>
Student Fee Statement
</h2>


<hr>



<h4>

<?= htmlspecialchars($student['fullname']) ?>

</h4>


<p>

<strong>Total Fee:</strong>

K<?= number_format($student['fee_amount'],2) ?>

</p>



<hr>



<h4>
Payment History
</h4>



<table class="table table-striped">


<tr>

<th>
Date
</th>


<th>
Term
</th>


<th>
Amount
</th>


<th>
Description
</th>


</tr>



<?php foreach($payments as $p): ?>


<tr>


<td>
<?= $p['payment_date'] ?>
</td>


<td>
<?= $p['term'] ?>
</td>


<td>
K<?= number_format($p['amount'],2) ?>
</td>


<td>
<?= $p['description'] ?>
</td>


</tr>


<?php endforeach; ?>


</table>




<hr>



<h4>
Total Paid:

K<?= number_format($totalPaid,2) ?>

</h4>



<h3 class="<?= $balance > 0 ? 'text-danger':'text-success' ?>">

Balance:

K<?= number_format($balance,2) ?>

</h3>



<button onclick="window.print()"
class="btn btn-primary">

<i class="bi bi-printer"></i>

Print Statement

</button>



</div>



</main>



<?php include "../includes/footer.php"; ?>