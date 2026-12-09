<?php

require "config/auth.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "Teacher") {
    header("Location: login.php");
    exit();
}

require __DIR__ . "/config/db.php";

// Dashboard Statistics

$studentCount = $db->query("
    SELECT COUNT(*)
    FROM students
")->fetchColumn();

$stmt = $db->prepare("
    SELECT COUNT(*)
    FROM results
    WHERE teacher_id = ?
");

$stmt->execute([
    $_SESSION['user_id']
]);

$resultCount = $stmt->fetchColumn();

?>

<?php include "includes/header.php"; ?>
<?php include "includes/sidebar.php"; ?>

<main class="col-md-10 ms-sm-auto px-md-4">

<h2 class="mb-4">
    Teacher Dashboard
</h2>

<div class="row g-4">

    <div class="col-md-6">

        <div class="card p-4">

            <h5>
                <i class="bi bi-people-fill text-primary"></i>
                Students
            </h5>

            <h1><?= $studentCount ?></h1>

            <p>
                Registered students
            </p>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card p-4">

            <h5>
                <i class="bi bi-journal-check text-success"></i>
                Results
            </h5>

            <h1><?= $resultCount ?></h1>

            <p>
                Results entered
            </p>

        </div>

    </div>

</div>

<h3 class="mt-5">
    Quick Actions
</h3>

<div class="mb-4">

    <a
        href="reports/class_performance.php"
        class="btn btn-info">

        <i class="bi bi-bar-chart"></i>
        Class Performance

    </a>

</div><div class="row g-4">

    <div class="col-md-4">

        <div class="card p-4">

            <h4>
                <i class="bi bi-people"></i>
                Students
            </h4>

            <p>
                View all registered students.
            </p>

            <a href="students/view.php"
               class="btn btn-primary">

                Open

            </a>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card p-4">

            <h4>
                <i class="bi bi-pencil-square"></i>
                Enter Results
            </h4>

            <p>
                Add examination results.
            </p>

            <a href="results/add_result.php"
               class="btn btn-success">

                Open

            </a>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card p-4">

            <h4>
                <i class="bi bi-table"></i>
                View Results
            </h4>

            <p>
                View and edit results.
            </p>

            <a href="results/view_results.php"
               class="btn btn-warning">

                Open

            </a>
            
        </div>

    </div>

</div>

</main>

<?php include "includes/footer.php"; ?>