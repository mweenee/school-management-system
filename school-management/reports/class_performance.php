<?php

require "../config/auth.php";
require "../config/db.php";


/*
|--------------------------------------------------------------------------
| GET CLASSES
|--------------------------------------------------------------------------
*/

$classes = $db->query("
    SELECT id, class_name
    FROM classes
    ORDER BY class_name ASC
")->fetchAll(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| FILTERS
|--------------------------------------------------------------------------
*/

$class_id = $_GET['class_id'] ?? '';
$term = $_GET['term'] ?? '';


$students = [];

$classAverage = 0;
$totalStudents = 0;


/*
|--------------------------------------------------------------------------
| SUBJECTS
|--------------------------------------------------------------------------
*/

$subjects = [
    "Mathematics",
    "English",
    "Science",
    "Social Studies",
    "Computer Studies",
    "Civic Education",
    "Religious Education"
];


/*
|--------------------------------------------------------------------------
| GET CLASS PERFORMANCE
|--------------------------------------------------------------------------
*/

if ($class_id != '') {

    $sql = "
        SELECT
            s.id,
            s.student_no,
            s.fullname,
            c.class_name
        FROM students s

        INNER JOIN classes c
            ON s.class_id = c.id

        WHERE s.class_id = ?

        ORDER BY s.fullname ASC
    ";


    $stmt = $db->prepare($sql);

    $stmt->execute([
        $class_id
    ]);

    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);


    /*
    |--------------------------------------------------------------------------
    | GET RESULTS FOR EACH STUDENT
    |--------------------------------------------------------------------------
    */

    foreach ($students as &$student) {

        $student['results'] = [];

        $student['total'] = 0;

        $student['count'] = 0;


        $sql = "
            SELECT subject, score
            FROM results
            WHERE student_id = ?
        ";

        $params = [
            $student['id']
        ];


        if ($term != '') {

            $sql .= "
                AND term = ?
            ";

            $params[] = $term;

        }


        $stmt = $db->prepare($sql);

        $stmt->execute($params);


        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);


        foreach ($results as $result) {

            $student['results'][$result['subject']] =
                $result['score'];

            $student['total'] += $result['score'];

            $student['count']++;

        }


        if ($student['count'] > 0) {

            $student['average'] =
                $student['total'] / $student['count'];

        } else {

            $student['average'] = 0;

        }


        /*
        |--------------------------------------------------------------------------
        | GRADE
        |--------------------------------------------------------------------------
        */

        if ($student['average'] >= 80) {

            $student['grade'] = "A";

        } elseif ($student['average'] >= 70) {

            $student['grade'] = "B";

        } elseif ($student['average'] >= 60) {

            $student['grade'] = "C";

        } elseif ($student['average'] >= 50) {

            $student['grade'] = "D";

        } else {

            $student['grade'] = "F";

        }

    }

    unset($student);


    /*
    |--------------------------------------------------------------------------
    | CLASS AVERAGE
    |--------------------------------------------------------------------------
    */

    if (count($students) > 0) {

        $totalAverage = 0;

        $studentsWithResults = 0;


        foreach ($students as $student) {

            if ($student['count'] > 0) {

                $totalAverage += $student['average'];

                $studentsWithResults++;

            }

        }


        if ($studentsWithResults > 0) {

            $classAverage =
                $totalAverage / $studentsWithResults;

        }

    }


    $totalStudents = count($students);

}

?>

<?php include "../includes/header.php"; ?>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

```
<!-- HEADER -->

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>

        <i class="bi bi-bar-chart"></i>
        Class Performance

    </h2>


    <?php if ($class_id != ''): ?>

        <button
            onclick="window.print()"
            class="btn btn-secondary">

            <i class="bi bi-printer"></i>
            Print

        </button>

    <?php endif; ?>

</div>


<!-- FILTER -->

<div class="card p-4 mb-4">

    <form method="GET">

        <div class="row g-3">


            <div class="col-md-5">

                <label class="form-label">

                    Class

                </label>


                <select
                    name="class_id"
                    class="form-select"
                    required>

                    <option value="">

                        Select Class

                    </option>


                    <?php foreach ($classes as $class): ?>

                        <option
                            value="<?= $class['id'] ?>"
                            <?= $class_id == $class['id']
                                ? 'selected'
                                : '' ?>>

                            <?= htmlspecialchars(
                                $class['class_name']
                            ) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <div class="col-md-5">

                <label class="form-label">

                    Term

                </label>


                <select
                    name="term"
                    class="form-select">

                    <option value="">

                        All Terms

                    </option>


                    <option
                        value="Term 1"
                        <?= $term == "Term 1"
                            ? "selected"
                            : "" ?>>

                        Term 1

                    </option>


                    <option
                        value="Term 2"
                        <?= $term == "Term 2"
                            ? "selected"
                            : "" ?>>

                        Term 2

                    </option>


                    <option
                        value="Term 3"
                        <?= $term == "Term 3"
                            ? "selected"
                            : "" ?>>

                        Term 3

                    </option>

                </select>

            </div>


            <div class="col-md-2 d-flex align-items-end">

                <button
                    type="submit"
                    class="btn btn-primary w-100">

                    <i class="bi bi-search"></i>
                    View

                </button>

            </div>


        </div>

    </form>

</div>


<?php if ($class_id != ''): ?>


    <!-- SUMMARY -->

    <div class="row g-4 mb-4">


        <div class="col-md-6">

            <div class="card p-4">

                <h6 class="text-muted">

                    Students

                </h6>

                <h2>

                    <?= $totalStudents ?>

                </h2>

            </div>

        </div>


        <div class="col-md-6">

            <div class="card p-4">

                <h6 class="text-muted">

                    Class Average

                </h6>

                <h2>

                    <?= number_format(
                        $classAverage,
                        1
                    ) ?>%

                </h2>

            </div>

        </div>


    </div>


    <!-- REPORT -->

    <div class="card p-4">


        <div class="mb-4">

            <h3>

                Class Performance Report

            </h3>


            <p class="mb-1">

                <strong>Class:</strong>

                <?php

                foreach ($classes as $class) {

                    if ($class['id'] == $class_id) {

                        echo htmlspecialchars(
                            $class['class_name']
                        );

                        break;

                    }

                }

                ?>

            </p>


            <p>

                <strong>Term:</strong>

                <?= $term != ''
                    ? htmlspecialchars($term)
                    : 'All Terms' ?>

            </p>

        </div>


        <div class="table-responsive">


            <table
                class="table table-bordered table-striped table-hover align-middle">


                <thead class="table-primary">

                    <tr>

                        <th>#</th>

                        <th>Student No</th>

                        <th>Student</th>


                        <?php foreach ($subjects as $subject): ?>

                            <th>
                                <?= htmlspecialchars($subject) ?>
                            </th>

                        <?php endforeach; ?>


                        <th>Average</th>

                        <th>Grade</th>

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

                                <?= htmlspecialchars(
                                    $student['student_no']
                                ) ?>

                            </td>


                            <td>

                                <strong>

                                    <?= htmlspecialchars(
                                        $student['fullname']
                                    ) ?>

                                </strong>

                            </td>


                            <?php foreach ($subjects as $subject): ?>

                                <td>

                                    <?php

                                    if (
                                        isset(
                                            $student['results'][$subject]
                                        )
                                    ) {

                                        echo $student['results'][$subject];

                                    } else {

                                        echo '<span class="text-muted">—</span>';

                                    }

                                    ?>

                                </td>

                            <?php endforeach; ?>


                            <td>

                                <?php if ($student['count'] > 0): ?>

                                    <strong>

                                        <?= number_format(
                                            $student['average'],
                                            1
                                        ) ?>%

                                    </strong>

                                <?php else: ?>

                                    <span class="text-muted">

                                        No results

                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <?php if ($student['count'] > 0): ?>

                                    <?php

                                    $badgeClass = "bg-danger";


                                    if ($student['grade'] == "A") {

                                        $badgeClass = "bg-success";

                                    } elseif (
                                        $student['grade'] == "B"
                                    ) {

                                        $badgeClass = "bg-primary";

                                    } elseif (
                                        $student['grade'] == "C"
                                    ) {

                                        $badgeClass = "bg-info text-dark";

                                    } elseif (
                                        $student['grade'] == "D"
                                    ) {

                                        $badgeClass = "bg-warning text-dark";

                                    }

                                    ?>


                                    <span
                                        class="badge <?= $badgeClass ?>">

                                        <?= $student['grade'] ?>

                                    </span>

                                <?php else: ?>

                                    —

                                <?php endif; ?>

                            </td>


                        </tr>

                    <?php endforeach; ?>


                <?php else: ?>

                    <tr>

                        <td
                            colspan="<?= count($subjects) + 6 ?>"
                            class="text-center py-4 text-muted">

                            No students found in this class.

                        </td>

                    </tr>

                <?php endif; ?>


                </tbody>


            </table>

        </div>


    </div>


<?php else: ?>


    <div class="card p-5 text-center">

        <i
            class="bi bi-bar-chart-line"
            style="font-size:50px;">
        </i>


        <h4 class="mt-3">

            Select a class to view performance

        </h4>


        <p class="text-muted">

            Choose a class and term above to generate
            the class performance report.

        </p>

    </div>


<?php endif; ?>
```

</div>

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

}

</style>

<?php include "../includes/footer.php"; ?>
