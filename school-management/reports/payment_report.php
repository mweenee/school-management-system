<?php
require "../config/auth.php";
require "../config/db.php";

$term = $_GET['term'] ?? '';
$class_id = $_GET['class_id'] ?? '';
$search = $_GET['search'] ?? '';

/*
|--------------------------------------------------------------------------
| Load Classes
|--------------------------------------------------------------------------
*/

$classes = $db->query("
    SELECT id, class_name
    FROM classes
    ORDER BY class_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Build Payment Report Query
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT
        s.id,
        s.student_no,
        s.fullname,
        s.fee_amount,
        c.class_name,
        IFNULL(SUM(p.amount), 0) AS paid,
        s.fee_amount - IFNULL(SUM(p.amount), 0) AS balance
    FROM students s

    LEFT JOIN classes c
        ON s.class_id = c.id

    LEFT JOIN payments p
        ON s.id = p.student_id
";

$params = [];

$conditions = [];

/*
|--------------------------------------------------------------------------
| Term Filter
|--------------------------------------------------------------------------
*/

if ($term != '') {
    $conditions[] = "p.term = ?";
    $params[] = $term;
}

/*
|--------------------------------------------------------------------------
| Class Filter
|--------------------------------------------------------------------------
*/

if ($class_id != '') {
    $conditions[] = "s.class_id = ?";
    $params[] = $class_id;
}

/*
|--------------------------------------------------------------------------
| Search Filter
|--------------------------------------------------------------------------
*/

if ($search != '') {
    $conditions[] = "
        (
            s.fullname LIKE ?
            OR s.student_no LIKE ?
        )
    ";

    $params[] = "%$search%";
    $params[] = "%$search%";
}

/*
|--------------------------------------------------------------------------
| Add WHERE Clause
|--------------------------------------------------------------------------
*/

if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

/*
|--------------------------------------------------------------------------
| Group Results
|--------------------------------------------------------------------------
*/

$sql .= "
    GROUP BY s.id
    ORDER BY s.fullname ASC
";

$stmt = $db->prepare($sql);
$stmt->execute($params);

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Calculate Summary
|--------------------------------------------------------------------------
*/

$totalStudents = count($students);
$totalFees = 0;
$totalPaid = 0;
$totalBalance = 0;

foreach ($students as $student) {
    $totalFees += $student['fee_amount'];
    $totalPaid += $student['paid'];
    $totalBalance += $student['balance'];
}

if ($totalFees > 0) {
    $collectionPercentage = ($totalPaid / $totalFees) * 100;
} else {
    $collectionPercentage = 0;
}

?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="main">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2>
                <i class="bi bi-cash-stack"></i>
                Payment Report
            </h2>

            <p class="text-muted mb-0">
                Student fee payments and outstanding balances
            </p>
        </div>

        <?php if ($totalStudents > 0): ?>
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="bi bi-printer"></i>
                Print Report
            </button>
        <?php endif; ?>

    </div>


    <!-- Filters -->
    <div class="card p-4 mb-4">

        <h5 class="mb-3">
            <i class="bi bi-funnel"></i>
            Report Filters
        </h5>

        <form method="GET">

            <div class="row g-3">

                <!-- Search -->
                <div class="col-md-4">

                    <label class="form-label">
                        Student
                    </label>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Name or student number"
                        value="<?= htmlspecialchars($search) ?>"
                    >

                </div>


                <!-- Class -->
                <div class="col-md-3">

                    <label class="form-label">
                        Class
                    </label>

                    <select name="class_id" class="form-select">

                        <option value="">
                            All Classes
                        </option>

                        <?php foreach ($classes as $class): ?>

                            <option
                                value="<?= $class['id'] ?>"
                                <?= $class_id == $class['id'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($class['class_name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- Term -->
                <div class="col-md-3">

                    <label class="form-label">
                        Term
                    </label>

                    <select name="term" class="form-select">

                        <option value="">
                            All Terms
                        </option>

                        <option
                            value="Term 1"
                            <?= $term == "Term 1" ? "selected" : "" ?>
                        >
                            Term 1
                        </option>

                        <option
                            value="Term 2"
                            <?= $term == "Term 2" ? "selected" : "" ?>
                        >
                            Term 2
                        </option>

                        <option
                            value="Term 3"
                            <?= $term == "Term 3" ? "selected" : "" ?>
                        >
                            Term 3
                        </option>

                    </select>

                </div>


                <!-- Button -->
                <div class="col-md-2 d-flex align-items-end">

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >
                        <i class="bi bi-search"></i>
                        View
                    </button>

                </div>

            </div>


            <!-- Clear -->
            <?php if ($term != '' || $class_id != '' || $search != ''): ?>

                <div class="mt-3">

                    <a
                        href="payment_report.php"
                        class="btn btn-secondary btn-sm"
                    >
                        <i class="bi bi-x-circle"></i>
                        Clear Filters
                    </a>

                </div>

            <?php endif; ?>

        </form>

    </div>


    <!-- Summary Cards -->
    <div class="row g-4 mb-4">

        <!-- Students -->
        <div class="col-md-3">

            <div class="card p-4">

                <h6 class="text-muted">
                    Students
                </h6>

                <h2>
                    <?= $totalStudents ?>
                </h2>

            </div>

        </div>


        <!-- Expected -->
        <div class="col-md-3">

            <div class="card p-4">

                <h6 class="text-muted">
                    Total Fees
                </h6>

                <h2>
                    K<?= number_format($totalFees, 2) ?>
                </h2>

            </div>

        </div>


        <!-- Paid -->
        <div class="col-md-3">

            <div class="card p-4">

                <h6 class="text-muted">
                    Total Paid
                </h6>

                <h2 class="text-success">
                    K<?= number_format($totalPaid, 2) ?>
                </h2>

            </div>

        </div>


        <!-- Balance -->
        <div class="col-md-3">

            <div class="card p-4">

                <h6 class="text-muted">
                    Total Balance
                </h6>

                <h2 class="text-danger">
                    K<?= number_format($totalBalance, 2) ?>
                </h2>

            </div>

        </div>

    </div>


    <!-- Collection Progress -->
    <div class="card p-4 mb-4">

        <div class="d-flex justify-content-between">

            <strong>
                Collection Progress
            </strong>

            <strong>
                <?= number_format($collectionPercentage, 1) ?>%
            </strong>

        </div>

        <div class="progress mt-2" style="height: 20px;">

            <div
                class="progress-bar bg-success"
                role="progressbar"
                style="width: <?= min($collectionPercentage, 100) ?>%;"
            >
                <?= number_format($collectionPercentage, 1) ?>%
            </div>

        </div>

    </div>


    <!-- Report Table -->
    <div class="card p-4">

        <div class="mb-4">

            <h3>
                Payment Report
            </h3>

            <p class="mb-1">
                <strong>Class:</strong>

                <?php

                if ($class_id != '') {

                    foreach ($classes as $class) {

                        if ($class['id'] == $class_id) {

                            echo htmlspecialchars($class['class_name']);
                            break;

                        }

                    }

                } else {

                    echo "All Classes";

                }

                ?>
            </p>

            <p class="mb-0">

                <strong>Term:</strong>

                <?= $term != ''
                    ? htmlspecialchars($term)
                    : 'All Terms'
                ?>

            </p>

        </div>


        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover align-middle">

                <thead class="table-primary">

                    <tr>

                        <th>#</th>

                        <th>Student No</th>

                        <th>Student</th>

                        <th>Class</th>

                        <th>Fee</th>

                        <th>Paid</th>

                        <th>Balance</th>

                        <th>Status</th>

                    </tr>

                </thead>


                <tbody>

                    <?php if (count($students) > 0): ?>

                        <?php $number = 1; ?>

                        <?php foreach ($students as $student): ?>

                            <tr>

                                <td>
                                    <?= $number++ ?>
                                </td>


                                <td>
                                    <?= htmlspecialchars($student['student_no']) ?>
                                </td>


                                <td>
                                    <strong>
                                        <?= htmlspecialchars($student['fullname']) ?>
                                    </strong>
                                </td>


                                <td>

                                    <?php if (!empty($student['class_name'])): ?>

                                        <span class="badge bg-info text-dark">
                                            <?= htmlspecialchars($student['class_name']) ?>
                                        </span>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            Not Assigned
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td>
                                    K<?= number_format($student['fee_amount'], 2) ?>
                                </td>


                                <td class="text-success fw-bold">
                                    K<?= number_format($student['paid'], 2) ?>
                                </td>


                                <td>

                                    <?php if ($student['balance'] > 0): ?>

                                        <span class="text-danger fw-bold">
                                            K<?= number_format($student['balance'], 2) ?>
                                        </span>

                                    <?php else: ?>

                                        <span class="text-success fw-bold">
                                            K0.00
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <?php if ($student['paid'] >= $student['fee_amount']): ?>

                                        <span class="badge bg-success">
                                            Paid
                                        </span>

                                    <?php elseif ($student['paid'] > 0): ?>

                                        <span class="badge bg-warning text-dark">
                                            Partial
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-danger">
                                            Not Paid
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="8"
                                class="text-center text-muted py-4"
                            >
                                No payment records found.
                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>


                <?php if (count($students) > 0): ?>

                    <tfoot>

                        <tr class="table-light fw-bold">

                            <td colspan="4">
                                TOTAL
                            </td>

                            <td>
                                K<?= number_format($totalFees, 2) ?>
                            </td>

                            <td class="text-success">
                                K<?= number_format($totalPaid, 2) ?>
                            </td>

                            <td class="text-danger">
                                K<?= number_format($totalBalance, 2) ?>
                            </td>

                            <td>
                                <?= number_format($collectionPercentage, 1) ?>%
                            </td>

                        </tr>

                    </tfoot>

                <?php endif; ?>

            </table>

        </div>

    </div>

</div>


<!-- Print Styling -->
<style>

@media print {

    body {
        background: white !important;
        padding-top: 0 !important;
    }

    .navbar,
    .sidebar,
    button,
    form {
        display: none !important;
    }

    .main {
        margin-left: 0 !important;
        padding: 0 !important;
    }

    .card {
        box-shadow: none !important;
        border: none !important;
    }

    table {
        font-size: 11px;
    }

    h2 {
        margin-top: 0;
    }

}

</style>


<?php include "../includes/footer.php"; ?>