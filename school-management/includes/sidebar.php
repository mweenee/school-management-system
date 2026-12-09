<?php

$base = "/school-management";

$dashboard = "";

switch ($_SESSION['role']) {

    case "Admin":
        $dashboard = "$base/admin_dashboard.php";
        break;

    case "Teacher":
        $dashboard = "$base/teacher_dashboard.php";
        break;

    case "Accountant":
        $dashboard = "$base/accountant_dashboard.php";
        break;

}

?>

<!-- ==============================
     DESKTOP SIDEBAR
     ============================== -->

<nav class="sidebar">

    <div class="sidebar-inner">

        <h4 class="text-white text-center mb-4">
            Menu
        </h4>


        <a href="<?= $dashboard ?>">

            <i class="bi bi-speedometer2"></i>

            Dashboard

        </a>


        <a href="<?= $base ?>/students/view.php">

            <i class="bi bi-people-fill"></i>

            Students

        </a>


        <a href="<?= $base ?>/payments/view_payments.php">

            <i class="bi bi-cash-stack"></i>

            Payments

        </a>


        <a href="<?= $base ?>/reports/payment_report.php">

            <i class="bi bi-file-earmark-bar-graph"></i>

            Payment Report

        </a>


        <a href="<?= $base ?>/results/view_results.php">

            <i class="bi bi-journal-check"></i>

            Results

        </a>


        <?php if ($_SESSION['role'] == "Admin"): ?>

            <a href="<?= $base ?>/teachers/view.php">

                <i class="bi bi-person-workspace"></i>

                Teachers

            </a>

        <?php endif; ?>


        <a href="<?= $base ?>/logout.php">

            <i class="bi bi-box-arrow-right"></i>

            Logout

        </a>

    </div>

</nav>