<?php

require "../config/auth.php";
require "../config/db.php";


if(!isset($_GET['id'])){

    header("Location: ../payments/view_payments.php");
    exit();

}


$id = $_GET['id'];



// GET PAYMENT DETAILS

$stmt = $db->prepare("

SELECT 
payments.*,
students.fullname

FROM payments

JOIN students

ON payments.student_id = students.id

WHERE payments.id = ?

");


$stmt->execute([$id]);


$payment = $stmt->fetch(PDO::FETCH_ASSOC);



if(!$payment){

    echo "Receipt not found";
    exit();

}


?>



<?php include "../includes/header.php"; ?>

<?php include "../includes/sidebar.php"; ?>



<main class="col-md-10 ms-sm-auto px-md-4">



<div class="card p-5 text-center">



<h2>
🎓 School Management System
</h2>


<h3>
PAYMENT RECEIPT
</h3>


<hr>




<h5>
Receipt No:
REC<?= str_pad($payment['id'],5,'0',STR_PAD_LEFT) ?>
</h5>



<hr>




<div class="text-start">


<p>

<strong>Student:</strong>

<?= htmlspecialchars($payment['fullname']) ?>

</p>



<p>

<strong>Amount Paid:</strong>

K<?= number_format($payment['amount'],2) ?>

</p>



<p>

<strong>Term:</strong>

<?= $payment['term'] ?>

</p>



<p>

<strong>Date:</strong>

<?= $payment['payment_date'] ?>

</p>



<p>

<strong>Description:</strong>

<?= $payment['description'] ?>

</p>



</div>



<hr>



<h4>
Thank you for your payment
</h4>




<button onclick="window.print()"
class="btn btn-primary">

<i class="bi bi-printer"></i>

Print Receipt

</button>



</div>



</main>



<?php include "../includes/footer.php"; ?>