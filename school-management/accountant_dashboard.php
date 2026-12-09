<?php

require "config/auth.php";

if ($_SESSION['role'] != "Accountant") {
    header("Location: /login.php");
    exit();
}

require __DIR__ . "/config/db.php";


// TOTAL PAID

$totalPaid = $db->query("
    SELECT IFNULL(SUM(amount),0)
    FROM payments
")->fetchColumn();


// TOTAL EXPECTED FEES

$totalExpected = $db->query("
    SELECT IFNULL(SUM(fee_amount),0)
    FROM students
")->fetchColumn();


// TOTAL BALANCE

$totalBalance = $totalExpected - $totalPaid;


// COLLECTION PERCENTAGE

$collectionPercentage = 0;

if($totalExpected > 0){

    $collectionPercentage = ($totalPaid / $totalExpected) * 100;

}


// TOTAL STUDENTS

$totalStudents = $db->query("
    SELECT COUNT(*) FROM students
")->fetchColumn();



// STUDENT BALANCES

$studentBalances = $db->query("
    SELECT 
        s.id,
        s.fullname,
        s.fee_amount,
        IFNULL(SUM(p.amount),0) AS paid,
        (s.fee_amount - IFNULL(SUM(p.amount),0)) AS balance

    FROM students s

    LEFT JOIN payments p 
    ON s.id = p.student_id

    GROUP BY s.id

    ORDER BY balance DESC

")->fetchAll(PDO::FETCH_ASSOC);




// MONTHLY PAYMENTS

$monthlyPayments = $db->query("
    SELECT 
        DATE_FORMAT(payment_date, '%Y-%m') AS month,
        SUM(amount) AS total

    FROM payments

    GROUP BY month

    ORDER BY month ASC

")->fetchAll(PDO::FETCH_ASSOC);



$months = [];
$totals = [];


foreach($monthlyPayments as $m){

    $months[] = $m['month'];
    $totals[] = $m['total'];

}




// TERM PAYMENTS

$termPayments = $db->query("
    SELECT 
        term,
        SUM(amount) AS total

    FROM payments

    GROUP BY term

    ORDER BY term ASC

")->fetchAll(PDO::FETCH_ASSOC);



$terms = [];
$termTotals = [];


foreach($termPayments as $t){

    $terms[] = $t['term'];
    $termTotals[] = $t['total'];

}

?>



<?php include "includes/header.php"; ?>

<?php include "includes/sidebar.php"; ?>



<main class="col-md-10 ms-sm-auto px-md-4">


<h2 class="mb-4">
    Accountant Dashboard
</h2>



<!-- SUMMARY CARDS -->

<div class="row g-4 mb-4">


<div class="col-md-3">

<div class="card p-3">

<h5>
<i class="bi bi-people-fill text-primary"></i>
Students
</h5>

<h2>
<?= $totalStudents ?>
</h2>

<p>
Registered students
</p>

</div>

</div>





<div class="col-md-3">

<div class="card p-3">

<h5>
<i class="bi bi-cash-stack text-success"></i>
Collected
</h5>

<h2>
K<?= number_format($totalPaid,2) ?>
</h2>

<p>
Total payments received
</p>

</div>

</div>





<div class="col-md-3">

<div class="card p-3">

<h5>
<i class="bi bi-wallet2 text-info"></i>
Expected
</h5>

<h2>
K<?= number_format($totalExpected,2) ?>
</h2>

<p>
Expected school fees
</p>

</div>

</div>





<div class="col-md-3">

<div class="card p-3">

<h5>
<i class="bi bi-exclamation-circle text-danger"></i>
Balance
</h5>

<h2 class="text-danger">
K<?= number_format($totalBalance,2) ?>
</h2>

<p>
Outstanding fees
</p>

</div>

</div>


</div>






<!-- COLLECTION PROGRESS -->


<div class="card p-4 mb-4">


<h3>
Fee Collection Progress
</h3>



<div class="d-flex justify-content-between mb-2">

<span>
Collected:
K<?= number_format($totalPaid,2) ?>
</span>


<span>
Expected:
K<?= number_format($totalExpected,2) ?>
</span>


</div>




<div class="progress" style="height:30px;">


<div class="progress-bar bg-success"

style="width: <?= $collectionPercentage ?>%;">

<?= number_format($collectionPercentage,1) ?>%

</div>


</div>


</div>






<!-- CHARTS -->


<div class="row g-4 mb-4">



<div class="col-md-6">


<div class="card p-4">


<h3>
Monthly Income
</h3>


<canvas id="incomeChart"></canvas>


</div>


</div>






<div class="col-md-6">


<div class="card p-4">


<h3>
Payments By Term
</h3>


<canvas id="termChart"></canvas>


</div>


</div>



</div>








<!-- STUDENT BALANCES -->


<div class="card p-4">


<div class="d-flex justify-content-between align-items-center">


<h3>
Student Balances
</h3>


<div>


<button class="btn btn-primary"
onclick="filterStudents('all')">

All Students

</button>



<button class="btn btn-danger"
onclick="filterStudents('owing')">

Students Owing Fees

</button>


</div>


</div>



<div class="table-responsive">


<table class="table table-striped">


<thead>

<tr>

<th>
Student
</th>

<th>
Fee
</th>

<th>
Paid
</th>

<th>
Balance
</th>

</tr>

</thead>



<tbody>



<?php foreach($studentBalances as $s): ?>


<tr class="student-row"
data-balance="<?= $s['balance'] ?>">


<td>

<a href="statements/view_statement.php?id=<?= $s['id'] ?>">

<?= htmlspecialchars($s['fullname']) ?>

</a>

</td>

<td>
K<?= number_format($s['fee_amount'],2) ?>
</td>


<td>
K<?= number_format($s['paid'],2) ?>
</td>


<td class="<?= $s['balance'] > 0 ? 'text-danger':'text-success' ?>">

K<?= number_format($s['balance'],2) ?>

</td>


</tr>



<?php endforeach; ?>



</tbody>


</table>


</div>


</div>


</main>






<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



<script>


const ctx = document.getElementById('incomeChart');


new Chart(ctx, {

type:'bar',

data:{

labels: <?= json_encode($months) ?>,


datasets:[{

label:'Monthly Income (K)',

data: <?= json_encode($totals) ?>,

borderWidth:1

}]

},


options:{

responsive:true,


scales:{

y:{

beginAtZero:true

}

}

}

});






const termCtx = document.getElementById('termChart');


new Chart(termCtx, {


type:'pie',


data:{


labels: <?= json_encode($terms) ?>,


datasets:[{


label:'Payments by Term',

data: <?= json_encode($termTotals) ?>,

borderWidth:1


}]


},



options:{


responsive:true


}


});



</script>

<script>

function filterStudents(type){

    let rows = document.querySelectorAll(".student-row");


    rows.forEach(function(row){

        let balance = parseFloat(row.dataset.balance);


        if(type === "owing"){

            if(balance > 0){

                row.style.display = "";

            }
            else{

                row.style.display = "none";

            }

        }


        else{

            row.style.display = "";

        }


    });


}

</script>


<?php include "includes/footer.php"; ?>