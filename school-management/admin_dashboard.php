<?php

require "config/auth.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "Admin") {
    header("Location: login.php");
    exit();
}

require __DIR__ . "/config/db.php";


// Dashboard statistics

$studentCount = $db->query(
    "SELECT COUNT(*) FROM students"
)->fetchColumn();


$userCount = $db->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();


$teacherCount = $db->query(
    "SELECT COUNT(*) FROM users WHERE role='Teacher'"
)->fetchColumn();


$accountantCount = $db->query(
    "SELECT COUNT(*) FROM users WHERE role='Accountant'"
)->fetchColumn();

?>


<?php include "includes/header.php"; ?>

<?php include "includes/sidebar.php"; ?>


<main class="col-md-10 ms-sm-auto px-md-4">


<h2 class="mb-4">
    Admin Dashboard
</h2>



<!-- Statistics Cards -->

<div class="row g-4">


<div class="col-md-3">

<div class="card p-3">


<div class="d-flex justify-content-between">


<div>

<h5>
Total Students
</h5>


<h1>
<?= $studentCount ?>
</h1>


<p>
Registered students
</p>


</div>


<i class="bi bi-people-fill fs-1 text-primary"></i>


</div>


</div>

</div>





<div class="col-md-3">

<div class="card p-3">


<div class="d-flex justify-content-between">


<div>

<h5>
Total Users
</h5>


<h1>
<?= $userCount ?>
</h1>


<p>
System users
</p>


</div>


<i class="bi bi-person-badge-fill fs-1 text-success"></i>


</div>


</div>

</div>





<div class="col-md-3">

<div class="card p-3">


<div class="d-flex justify-content-between">


<div>

<h5>
Teachers
</h5>


<h1>
<?= $teacherCount ?>
</h1>


<p>
Teacher accounts
</p>


</div>


<i class="bi bi-person-workspace fs-1 text-warning"></i>


</div>


</div>

</div>





<div class="col-md-3">

<div class="card p-3">


<div class="d-flex justify-content-between">


<div>

<h5>
Accountants
</h5>


<h1>
<?= $accountantCount ?>
</h1>


<p>
Accountant accounts
</p>


</div>


<i class="bi bi-cash-coin fs-1 text-danger"></i>


</div>


</div>

</div>



</div>





<!-- Quick Actions -->

<h3 class="mt-5 mb-3">
Quick Actions
</h3>


<div class="row g-4">



<div class="col-md-4">


<div class="card p-4">


<h4>

<i class="bi bi-person-plus"></i>

Add Student

</h4>


<p>
Register a new student into the system.
</p>


<a href="students/add.php"
class="btn btn-primary">

Open

</a>


</div>


</div>





<div class="col-md-4">


<div class="card p-4">


<h4>

<i class="bi bi-credit-card"></i>

Manage Payments

</h4>


<p>
View and manage school payments.
</p>


<a href="payments/view_payments.php"
class="btn btn-primary">

Open

</a>


</div>


</div>





<div class="col-md-4">


<div class="card p-4">


<h4>

<i class="bi bi-journal-check"></i>

Manage Results

</h4>


<p>
View student academic results.
</p>


<a href="results/view_results.php"
class="btn btn-primary">

Open

</a>


</div>


</div>



</div>



</main>



<?php include "includes/footer.php"; ?>