<?php

require "../config/auth.php";
require "../config/db.php";

if (!isset($_GET['id'])) {
    header("Location: ../students/view.php");
    exit();
}

$student_id = $_GET['id'];

// Get student
$stmt = $db->prepare("
    SELECT *
    FROM students
    WHERE id = ?
");

$stmt->execute([$student_id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found.");
}

// Get results
$stmt = $db->prepare("
    SELECT subject, score, term
    FROM results
    WHERE student_id = ?
    ORDER BY term, subject
");

$stmt->execute([$student_id]);

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Grade function
function getGrade($score)
{
    if ($score >= 80) {
        return "A";
    } elseif ($score >= 70) {
        return "B";
    } elseif ($score >= 60) {
        return "C";
    } elseif ($score >= 50) {
        return "D";
    } else {
        return "F";
    }
}


// Calculate average
$total = 0;
$count = count($results);

foreach ($results as $r) {
    $total += $r['score'];
}

$average = $count > 0 ? $total / $count : 0;


// Performance comment
if ($average >= 80) {

    $comment = "Excellent performance. Keep up the outstanding work.";

} elseif ($average >= 70) {

    $comment = "Very good performance. Continue working hard.";

} elseif ($average >= 60) {

    $comment = "Good performance. There is room for further improvement.";

} elseif ($average >= 50) {

    $comment = "Satisfactory performance. More effort is needed to improve.";

} else {

    $comment = "Performance requires attention. Additional study and support are recommended.";

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>
Student Report - <?= htmlspecialchars($student['fullname']) ?>
</title>


<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">


<style>

body {

    background: #f5f7fb;

    font-family: Arial, sans-serif;

}


.report {

    max-width: 850px;

    margin: 30px auto;

    background: white;

    padding: 45px;

    box-shadow: 0 3px 15px rgba(0,0,0,.10);

}


.school-header {

    text-align: center;

    border-bottom: 3px solid #0d6efd;

    padding-bottom: 20px;

    margin-bottom: 30px;

}


.school-header h1 {

    margin: 0;

    color: #0d6efd;

    font-weight: bold;

}


.school-header p {

    margin: 5px 0;

}


.report-title {

    text-align: center;

    margin-bottom: 30px;

}


.student-details {

    background: #f8f9fa;

    padding: 20px;

    border-radius: 8px;

    margin-bottom: 25px;

}


.performance {

    margin-top: 25px;

    padding: 20px;

    border: 1px solid #dee2e6;

    border-radius: 8px;

}


.signature-section {

    margin-top: 70px;

    display: flex;

    justify-content: space-between;

}


@media print {

    body {

        background: white;

    }

    .report {

        margin: 0;

        max-width: none;

        box-shadow: none;

        padding: 25px;

    }

    .no-print {

        display: none !important;

    }

}

</style>

</head>


<body>


<div class="report">


<!-- SCHOOL HEADER -->

<div class="school-header">

    <h1>
        School Management System
    </h1>

    <p>
        Academic Administration
    </p>

    <p>
        Student Academic Report
    </p>

</div>


<!-- REPORT TITLE -->

<div class="report-title">

    <h2>
        Student Report Card
    </h2>

    <p>
        Report Date:
        <?= date("d F Y") ?>
    </p>

</div>


<!-- STUDENT DETAILS -->

<div class="student-details">

    <div class="row">

        <div class="col-md-6">

            <strong>Student Name:</strong><br>

            <?= htmlspecialchars($student['fullname']) ?>

        </div>


        <div class="col-md-6">

            <strong>Student ID:</strong><br>

            <?= htmlspecialchars($student['id']) ?>

        </div>

    </div>

</div>


<!-- RESULTS -->

<h4 class="mb-3">
    Academic Results
</h4>


<table class="table table-bordered">

<thead class="table-primary">

<tr>

<th>Subject</th>

<th>Score</th>

<th>Grade</th>

<th>Term</th>

</tr>

</thead>


<tbody>

<?php if (count($results) > 0): ?>

    <?php foreach ($results as $r): ?>

    <tr>

        <td>
            <?= htmlspecialchars($r['subject']) ?>
        </td>

        <td>
            <?= htmlspecialchars($r['score']) ?>%
        </td>

        <td>

            <strong>
                <?= getGrade($r['score']) ?>
            </strong>

        </td>

        <td>
            <?= htmlspecialchars($r['term']) ?>
        </td>

    </tr>

    <?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="4" class="text-center">

No results have been entered for this student.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>


<!-- PERFORMANCE -->

<div class="performance">

    <h4>
        Overall Performance
    </h4>

    <p>

        <strong>
            Average Score:
        </strong>

        <?= number_format($average, 2) ?>%

    </p>


    <p>

        <strong>
            Performance Comment:
        </strong>

        <?= htmlspecialchars($comment) ?>

    </p>

</div>


<!-- SIGNATURES -->

<div class="signature-section">

    <div>

        __________________________

        <br>

        Class Teacher

    </div>


    <div>

        __________________________

        <br>

        School Administrator

    </div>

</div>


<br><br>


<!-- PRINT BUTTON -->

<div class="text-center no-print">

    <button
        onclick="window.print()"
        class="btn btn-primary">

        <i class="bi bi-printer"></i>

        Print Report

    </button>


    <button
        onclick="window.close()"
        class="btn btn-secondary">

        Close

    </button>

</div>


</div>

</body>

</html>