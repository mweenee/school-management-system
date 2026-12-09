<?php
require "../config/auth.php";
require "../config/db.php";

$students = $db->query(
    "SELECT id, fullname FROM students ORDER BY fullname"
)->fetchAll(PDO::FETCH_ASSOC);

if(isset($_POST['save'])) {

    $stmt = $db->prepare("
        INSERT INTO payments
        (student_id, amount, term, payment_date, description)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $_POST['student_id'],
        $_POST['amount'],
        $_POST['term'],
        $_POST['payment_date'],
        $_POST['description']
    ]);

    header("Location: view_payments.php");
    exit();
}
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="main">

<h2>Add Payment</h2>

<form method="POST">

Student:<br>
<select name="student_id" required>
    <option value="">Select Student</option>

    <?php foreach($students as $student): ?>
        <option value="<?= $student['id'] ?>">
            <?= $student['fullname'] ?>
        </option>
    <?php endforeach; ?>

</select>

<br><br>

Amount:<br>
<input type="number" name="amount" step="0.01" min="1" required>

<br><br>

Term:<br>
<select name="term" required>

<option value="">Select Term</option>

<option value="Term 1">Term 1</option>

<option value="Term 2">Term 2</option>

<option value="Term 3">Term 3</option>

</select>

<br><br>

Payment Date:<br>
<input type="date" name="payment_date" required>

<br><br>

Description:<br>
<textarea name="description"></textarea>

<br><br>

<button type="submit" name="save">
    Save Payment
</button>

</form>

</div>