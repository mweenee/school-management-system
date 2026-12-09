<?php
require "../config/auth.php";
require "../config/db.php";

$students = $db->query("
SELECT
    s.*,
    IFNULL(SUM(p.amount),0) AS paid,
    s.fee_amount - IFNULL(SUM(p.amount),0) AS balance
FROM students s
LEFT JOIN payments p
ON s.id = p.student_id
GROUP BY s.id
ORDER BY s.fullname
")->fetchAll(PDO::FETCH_ASSOC);?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="main">

<h2>Students</h2>

<p>
    <a href="add.php">Add Student</a>
</p>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Student No</th>
    <th>Name</th>
    <th>Grade</th>
    <th>Phone</th>
    <th>Actions</th>
    <th>School Fee</th>
    <th>Paid</th>
    <th>Balance</th>
</tr>

<?php foreach($students as $student): ?>

<tr>
    <td><?= $student['id']; ?></td>
    <td><?= $student['student_no']; ?></td>
    <td><?= $student['fullname']; ?></td>
    <td><?= $student['grade']; ?></td>
    <td><?= $student['phone']; ?></td>
    <td>
        <a href="edit.php?id=<?= $student['id']; ?>">Edit</a>

        |

        <a href="delete.php?id=<?= $student['id']; ?>"
           onclick="return confirm('Delete this student?')">
           Delete
        </a>
    </td>
    <td>k<?= number_format($student['fee_amount'], 2) ?></td>
    <td>K<?= number_format($student['paid'], 2) ?></td>
    <td>K<?= number_format($student['balance'], 2) ?></td>
</tr>

<?php endforeach; ?>

</table>

</div>