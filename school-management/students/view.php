<?php

require "../config/auth.php";
require "../config/db.php";


/*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/

$search = $_GET['search'] ?? '';


/*
|--------------------------------------------------------------------------
| GET STUDENTS
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT
        s.*,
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


if ($search != '') {

    $sql .= "
        WHERE s.fullname LIKE ?
        OR s.student_no LIKE ?
    ";

    $params[] = "%$search%";
    $params[] = "%$search%";

}


$sql .= "
    GROUP BY s.id
    ORDER BY s.fullname
";


$stmt = $db->prepare($sql);

$stmt->execute($params);

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);


$totalStudents = count($students);

?>

<?php include "../includes/header.php"; ?>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

```
<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        Students
    </h2>

    <a
        href="add.php"
        class="btn btn-primary">

        <i class="bi bi-person-plus"></i>
        Add Student

    </a>

</div>


<!-- Student Count -->

<div class="card p-3 mb-4">

    <strong>
        Total Students:
    </strong>

    <?= $totalStudents ?>

</div>


<!-- Search -->

<div class="card p-4 mb-4">

    <form method="GET">

        <div class="row g-2">

            <div class="col-md-10">

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search by student name or student number..."
                    value="<?= htmlspecialchars($search) ?>">

            </div>


            <div class="col-md-2">

                <button
                    type="submit"
                    class="btn btn-success w-100">

                    <i class="bi bi-search"></i>
                    Search

                </button>

            </div>

        </div>


        <?php if ($search != ''): ?>

            <div class="mt-3">

                <a
                    href="view.php"
                    class="btn btn-secondary btn-sm">

                    <i class="bi bi-x-circle"></i>
                    Clear Search

                </a>

            </div>

        <?php endif; ?>

    </form>

</div>


<!-- Students Table -->

<div class="card p-4">

    <div class="table-responsive">

        <table class="table table-striped table-hover align-middle">

            <thead class="table-primary">

                <tr>

                    <th>ID</th>

                    <th>Student No</th>

                    <th>Name</th>

                    <th>Grade</th>

                    <th>Class</th>

                    <th>Fee</th>

                    <th>Paid</th>

                    <th>Balance</th>

                    <th>Actions</th>

                </tr>

            </thead>


            <tbody>


            <?php if (count($students) > 0): ?>


                <?php foreach ($students as $student): ?>

                    <tr>


                        <td>
                            <?= $student['id'] ?>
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
                            <?= htmlspecialchars($student['grade']) ?>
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


                        <td>
                            K<?= number_format($student['paid'], 2) ?>
                        </td>


                        <td>

                            <?php if ($student['balance'] > 0): ?>

                                <span class="text-danger fw-bold">

                                    K<?= number_format($student['balance'], 2) ?>

                                </span>

                            <?php else: ?>

                                <span class="text-success fw-bold">

                                    Paid

                                </span>

                            <?php endif; ?>

                        </td>


                        <td>

                            <div class="d-flex gap-1 flex-wrap">


                                <a
                                    href="edit.php?id=<?= $student['id'] ?>"
                                    class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil"></i>
                                    Edit

                                </a>


                                <a
                                    href="delete.php?id=<?= $student['id'] ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete student?')">

                                    <i class="bi bi-trash"></i>
                                    Delete

                                </a>


                                <a
                                    href="../reports/student_report.php?id=<?= $student['id'] ?>"
                                    class="btn btn-success btn-sm"
                                    target="_blank">

                                    <i class="bi bi-file-earmark-text"></i>
                                    Report

                                </a>


                            </div>

                        </td>


                    </tr>

                <?php endforeach; ?>


            <?php else: ?>

                <tr>

                    <td
                        colspan="9"
                        class="text-center text-muted py-4">

                        No students found.

                    </td>

                </tr>

            <?php endif; ?>


            </tbody>

        </table>

    </div>

</div>
```

</div>

<?php include "../includes/footer.php"; ?>
