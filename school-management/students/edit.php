<?php

require "../config/auth.php";
require "../config/db.php";


$id = $_GET['id'] ?? null;


if (!$id) {

    header("Location: view.php");
    exit();

}


/*
|--------------------------------------------------------------------------
| GET STUDENT
|--------------------------------------------------------------------------
*/

$stmt = $db->prepare("
    SELECT *
    FROM students
    WHERE id = ?
");

$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$student) {

    header("Location: view.php");
    exit();

}


/*
|--------------------------------------------------------------------------
| LOAD CLASSES
|--------------------------------------------------------------------------
*/

$classes = $db->query("
    SELECT id, class_name
    FROM classes
    ORDER BY class_name ASC
")->fetchAll(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| UPDATE STUDENT
|--------------------------------------------------------------------------
*/

if (isset($_POST['update'])) {

    $stmt = $db->prepare("
        UPDATE students SET

        student_no = ?,
        fullname = ?,
        gender = ?,
        dob = ?,
        grade = ?,
        class_id = ?,
        parent_name = ?,
        fee_amount = ?,
        phone = ?,
        address = ?

        WHERE id = ?
    ");


    $stmt->execute([

        $_POST['student_no'],
        $_POST['fullname'],
        $_POST['gender'],
        $_POST['dob'],
        $_POST['grade'],
        $_POST['class_id'],
        $_POST['parent_name'],
        $_POST['fee_amount'],
        $_POST['phone'],
        $_POST['address'],
        $id

    ]);


    header("Location: view.php");
    exit();

}

?>

<?php include "../includes/header.php"; ?>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<h2 class="mb-4">
    Edit Student
</h2>

<div class="card p-4">

<form method="POST">

```
<!-- Student Number -->

<div class="mb-3">

    <label class="form-label">
        Student Number
    </label>

    <input
        type="text"
        name="student_no"
        class="form-control"
        value="<?= htmlspecialchars($student['student_no']) ?>"
        required>

</div>


<!-- Full Name -->

<div class="mb-3">

    <label class="form-label">
        Full Name
    </label>

    <input
        type="text"
        name="fullname"
        class="form-control"
        value="<?= htmlspecialchars($student['fullname']) ?>"
        required>

</div>


<!-- Gender -->

<div class="mb-3">

    <label class="form-label">
        Gender
    </label>

    <select
        name="gender"
        class="form-select">

        <option
            value="Male"
            <?= $student['gender'] == "Male" ? "selected" : "" ?>>

            Male

        </option>

        <option
            value="Female"
            <?= $student['gender'] == "Female" ? "selected" : "" ?>>

            Female

        </option>

    </select>

</div>


<!-- Date of Birth -->

<div class="mb-3">

    <label class="form-label">
        Date of Birth
    </label>

    <input
        type="date"
        name="dob"
        class="form-control"
        value="<?= htmlspecialchars($student['dob']) ?>">

</div>


<!-- Grade -->

<div class="mb-3">

    <label class="form-label">
        Grade
    </label>

    <input
        type="text"
        name="grade"
        class="form-control"
        value="<?= htmlspecialchars($student['grade']) ?>">

</div>


<!-- Class -->

<div class="mb-3">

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
                <?= $student['class_id'] == $class['id'] ? "selected" : "" ?>>

                <?= htmlspecialchars($class['class_name']) ?>

            </option>

        <?php endforeach; ?>

    </select>

</div>


<!-- Parent Name -->

<div class="mb-3">

    <label class="form-label">
        Parent Name
    </label>

    <input
        type="text"
        name="parent_name"
        class="form-control"
        value="<?= htmlspecialchars($student['parent_name']) ?>">

</div>


<!-- Phone -->

<div class="mb-3">

    <label class="form-label">
        Phone Number
    </label>

    <input
        type="text"
        name="phone"
        class="form-control"
        value="<?= htmlspecialchars($student['phone']) ?>">

</div>


<!-- Address -->

<div class="mb-3">

    <label class="form-label">
        Address
    </label>

    <textarea
        name="address"
        class="form-control"
        rows="3"><?= htmlspecialchars($student['address']) ?></textarea>

</div>


<!-- Fee -->

<div class="mb-3">

    <label class="form-label">
        Fee Amount
    </label>

    <input
        type="number"
        name="fee_amount"
        class="form-control"
        step="0.01"
        value="<?= htmlspecialchars($student['fee_amount']) ?>"
        required>

</div>


<button
    type="submit"
    name="update"
    class="btn btn-success">

    <i class="bi bi-check-circle"></i>
    Update Student

</button>


<a
    href="view.php"
    class="btn btn-secondary">

    Cancel

</a>
```

</form>

</div>

</div>

<?php include "../includes/footer.php"; ?>
