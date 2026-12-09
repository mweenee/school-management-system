<?php

require "../config/auth.php";
require "../config/db.php";


$students = $db->query("
    SELECT id, fullname 
    FROM students
    ORDER BY fullname
")->fetchAll(PDO::FETCH_ASSOC);


$error = "";


if(isset($_POST['save'])){


    $student_id = $_POST['student_id'];
    $subject = $_POST['subject'];
    $score = $_POST['score'];
    $term = $_POST['term'];



    /*
    |--------------------------------------------------------------------------
    | CHECK DUPLICATE RESULT
    |--------------------------------------------------------------------------
    */


    $check = $db->prepare("

SELECT COUNT(*)

FROM results

WHERE student_id = ?

AND teacher_id = ?

AND subject = ?

AND term = ?

");


    $check->execute([

        $student_id,
        $_SESSION['user_id'],
        $subject,
        $term

    ]);



    $exists = $check->fetchColumn();



    if($exists > 0){


        $error = "This student already has a result for this subject and term.";


    }

    else{


        $stmt = $db->prepare("

            INSERT INTO results

            (student_id, teacher_id, subject, score, term)

            VALUES(?,?,?,?,?)

        ");



        $stmt->execute([

            $student_id,
            $_SESSION['user_id'],
            $subject,
            $score,
            $term

        ]);



        header("Location: view_results.php");

        exit();


    }

}


?>



<?php include "../includes/header.php"; ?>

<?php include "../includes/sidebar.php"; ?>


<div class="main">


<h2>Add Result</h2>



<div class="card p-4">



<?php if($error): ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php endif; ?>



<form method="POST">



<label>
Student
</label>


<select name="student_id"
class="form-select"
required>


<option value="">
Select Student
</option>


<?php foreach($students as $s): ?>


<option value="<?= $s['id'] ?>">

<?= htmlspecialchars($s['fullname']) ?>

</option>


<?php endforeach; ?>


</select>



<br>



<label>
Subject
</label>


<select name="subject"
class="form-select"
required>


<option>Mathematics</option>

<option>English</option>

<option>Science</option>

<option>Social Studies</option>

<option>Computer Studies</option>

<option>Civic Education</option>

<option>Religious Education</option>


</select>



<br>



<label>
Score
</label>


<input type="number"
name="score"
class="form-control"
min="0"
max="100"
required>



<br>



<label>
Term
</label>


<select name="term"
class="form-select"
required>


<option>Term 1</option>

<option>Term 2</option>

<option>Term 3</option>


</select>



<br>



<button name="save"
class="btn btn-primary">

Save Result

</button>


<a href="view_results.php"
class="btn btn-secondary">

Cancel

</a>



</form>



</div>


</div>


<?php include "../includes/footer.php"; ?>