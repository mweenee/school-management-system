<?php
require "../config/auth.php";
require "../config/db.php";


if (!isset($_GET['id'])) {
    header("Location: view_payments.php");
    exit();
}


$id = $_GET['id'];


// get payment details
$stmt = $db->prepare("
    SELECT *
    FROM payments
    WHERE id = ?
");

$stmt->execute([$id]);

$payment = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$payment) {
    die("Payment not found");
}


// get students
$students = $db->query(
    "SELECT id, fullname FROM students ORDER BY fullname"
)->fetchAll(PDO::FETCH_ASSOC);



if(isset($_POST['update'])) {


    $stmt = $db->prepare("
        UPDATE payments
        SET 
            student_id = ?,
            amount = ?,
            term = ?,
            payment_date = ?,
            description = ?
        WHERE id = ?
    ");


    $stmt->execute([

        $_POST['student_id'],
        $_POST['amount'],
        $_POST['term'],
        $_POST['payment_date'],
        $_POST['description'],
        $id

    ]);


    header("Location: view_payments.php");
    exit();

}

?>


<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>


<div class="main">


<h2>Edit Payment</h2>


<form method="POST">


Student:

<br>

<select name="student_id">


<?php foreach($students as $student): ?>

<option 
value="<?= $student['id'] ?>"
<?= $student['id'] == $payment['student_id'] ? "selected" : "" ?>
>

<?= $student['fullname'] ?>

</option>


<?php endforeach; ?>


</select>


<br><br>


Amount:

<br>

<input 
type="number"
step="0.01"
name="amount"
value="<?= $payment['amount'] ?>"
required
>


<br><br>


Term:

<br>

<select name="term">

<option <?= $payment['term']=="Term 1"?"selected":"" ?>>
Term 1
</option>

<option <?= $payment['term']=="Term 2"?"selected":"" ?>>
Term 2
</option>

<option <?= $payment['term']=="Term 3"?"selected":"" ?>>
Term 3
</option>

</select>


<br><br>


Payment Date:

<br>

<input 
type="date"
name="payment_date"
value="<?= $payment['payment_date'] ?>"
>


<br><br>


Description:

<br>

<textarea name="description"><?= $payment['description'] ?></textarea>


<br><br>


<button type="submit" name="update">
Update Payment
</button>


</form>


</div>