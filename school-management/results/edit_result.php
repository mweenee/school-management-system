<?php

require "../config/auth.php";
require "../config/db.php";


$id = $_GET['id'] ?? null;


if(!$id){

    header("Location: view_results.php");
    exit();

}



// Get result belonging to logged-in teacher

$stmt = $db->prepare("

    SELECT *

    FROM results

    WHERE id = ?

    AND teacher_id = ?

");


$stmt->execute([

    $id,

    $_SESSION['user_id']

]);


$result = $stmt->fetch(PDO::FETCH_ASSOC);



if(!$result){

    die("Result not found or you are not allowed to edit this result.");

}



// Get students

$students = $db->query("

    SELECT id, fullname

    FROM students

    ORDER BY fullname

")->fetchAll(PDO::FETCH_ASSOC);



$error = "";



if(isset($_POST['update'])){


    $student_id = $_POST['student_id'];

    $subject = $_POST['subject'];

    $score = $_POST['score'];

    $term = $_POST['term'];



    // Validate score

    if($score < 0 || $score > 100){

        $error = "Score must be between 0 and 100.";

    }

    else{


        // Check duplicate

        $check = $db->prepare("

            SELECT COUNT(*)

            FROM results

            WHERE student_id = ?

            AND subject = ?

            AND term = ?

            AND teacher_id = ?

            AND id != ?

        ");



        $check->execute([

            $student_id,

            $subject,

            $term,

            $_SESSION['user_id'],

            $id

        ]);



        $exists = $check->fetchColumn();



        if($exists > 0){


            $error = "This student already has a result for this subject and term.";


        }

        else{


            $stmt = $db->prepare("

                UPDATE results

                SET

                student_id=?,

                subject=?,

                score=?,

                term=?


                WHERE id=?

                AND teacher_id=?

            ");



            $stmt->execute([

                $student_id,

                $subject,

                $score,

                $term,

                $id,

                $_SESSION['user_id']

            ]);



            header("Location: view_results.php");

            exit();


        }

    }

}


?>



<?php include "../includes/header.php"; ?>

<?php include "../includes/sidebar.php"; ?>


<div class="main">


<h2 class="mb-4">

Edit Result

</h2>



<div class="card p-4">



<?php if($error): ?>

<div class="alert alert-danger">

<?= htmlspecialchars($error) ?>

</div>

<?php endif; ?>



<form method="POST">



<label class="form-label">

Student

</label>


<select name="student_id"

class="form-select"

required>



<?php foreach($students as $student): ?>


<option

value="<?= $student['id'] ?>"

<?= $student['id']==$result['student_id'] ? "selected":"" ?> >


<?= htmlspecialchars($student['fullname']) ?>


</option>


<?php endforeach; ?>


</select>




<br>



<label class="form-label">

Subject

</label>



<select name="subject"

class="form-select"

required>


<?php


$subjects = [

"Mathematics",

"English",

"Science",

"Social Studies",

"Computer Studies",

"Civic Education",

"Religious Education"

];



foreach($subjects as $subject):

?>


<option

value="<?= $subject ?>"

<?= $result['subject']==$subject ? "selected":"" ?>

>

<?= $subject ?>


</option>


<?php endforeach; ?>


</select>




<br>



<label class="form-label">

Score

</label>



<input

type="number"

name="score"

class="form-control"

min="0"

max="100"

required

value="<?= htmlspecialchars($result['score']) ?>">



<br>



<label class="form-label">

Term

</label>



<select name="term"

class="form-select"

required>


<option <?= $result['term']=="Term 1"?"selected":"" ?>>

Term 1

</option>


<option <?= $result['term']=="Term 2"?"selected":"" ?>>

Term 2

</option>


<option <?= $result['term']=="Term 3"?"selected":"" ?>>

Term 3

</option>


</select>




<br>



<button

name="update"

class="btn btn-success">

Update Result

</button>



<a href="view_results.php"

class="btn btn-secondary">

Cancel

</a>



</form>


</div>


</div>


<?php include "../includes/footer.php"; ?>