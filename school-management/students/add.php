<?php
require "../config/auth.php";
require "../config/db.php";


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
| SAVE STUDENT
|--------------------------------------------------------------------------
*/

if(isset($_POST['save'])){

    $student_no = $_POST['student_no'];
    $fullname = $_POST['fullname'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $grade = $_POST['grade'];
    $class_id = $_POST['class_id'];
    $fee_amount = $_POST['fee_amount'];
    $parent_name = $_POST['parent_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];


    $stmt = $db->prepare("
        INSERT INTO students
        (
            student_no,
            fullname,
            gender,
            dob,
            grade,
            class_id,
            fee_amount,
            parent_name,
            phone,
            address
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");


    $stmt->execute([
        $student_no,
        $fullname,
        $gender,
        $dob,
        $grade,
        $class_id,
        $fee_amount,
        $parent_name,
        $phone,
        $address
    ]);


    header("Location: view.php");
    exit();
}

?>

<?php include "../includes/header.php"; ?>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<h2 class="mb-4">
    Add Student
</h2>

<div class="card p-4">

<form method="POST">

```
<div class="mb-3">

    <label class="form-label">
        Student Number
    </label>

    <input
        type="text"
        name="student_no"
        class="form-control"
        required>

</div>


<div class="mb-3">

    <label class="form-label">
        Full Name
    </label>

    <input
        type="text"
        name="fullname"
        class="form-control"
        required>

</div>


<div class="mb-3">

    <label class="form-label">
        Gender
    </label>

    <select
        name="gender"
        class="form-select">

        <option value="Male">
            Male
        </option>

        <option value="Female">
            Female
        </option>

    </select>

</div>


<div class="mb-3">

    <label class="form-label">
        Date of Birth
    </label>

    <input
        type="date"
        name="dob"
        class="form-control">

</div>


<div class="mb-3">

    <label class="form-label">
        Grade
    </label>

    <input
        type="text"
        name="grade"
        class="form-control">

</div>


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

        <?php foreach($classes as $class): ?>

            <option value="<?= $class['id'] ?>">

                <?= htmlspecialchars($class['class_name']) ?>

            </option>

        <?php endforeach; ?>

    </select>

</div>


<div class="mb-3">

    <label class="form-label">
        Parent Name
    </label>

    <input
        type="text"
        name="parent_name"
        class="form-control">

</div>


<div class="mb-3">

    <label class="form-label">
        Phone Number
    </label>

    <input
        type="text"
        name="phone"
        class="form-control">

</div>


<div class="mb-3">

    <label class="form-label">
        Address
    </label>

    <textarea
        name="address"
        class="form-control"></textarea>

</div>


<div class="mb-3">

    <label class="form-label">
        Fee Amount
    </label>

    <input
        type="number"
        name="fee_amount"
        class="form-control"
        step="0.01"
        required>

</div>


<button
    type="submit"
    name="save"
    class="btn btn-primary">

    <i class="bi bi-person-plus"></i>
    Save Student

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
