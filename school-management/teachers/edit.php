<?php

require "../config/auth.php";
require "../config/db.php";


if($_SESSION['role'] != "Admin"){

    header("Location: ../login.php");
    exit();

}


$id = $_GET['id'] ?? null;


if(!$id){

    header("Location: view.php");
    exit();

}



// Get teacher

$stmt = $db->prepare("

    SELECT *

    FROM users

    WHERE id = ?

    AND role = 'Teacher'

");


$stmt->execute([$id]);


$teacher = $stmt->fetch(PDO::FETCH_ASSOC);



if(!$teacher){

    die("Teacher not found.");

}



$error = "";



if(isset($_POST['update'])){


    $username = trim($_POST['username']);

    $password = $_POST['password'];



    // Check duplicate username

    $check = $db->prepare("

        SELECT COUNT(*)

        FROM users

        WHERE username = ?

        AND id != ?

    ");


    $check->execute([

        $username,

        $id

    ]);



    if($check->fetchColumn() > 0){


        $error = "Username already exists.";


    }

    else{


        if(!empty($password)){


            $hashed = password_hash(

                $password,

                PASSWORD_DEFAULT

            );


            $stmt = $db->prepare("

                UPDATE users

                SET username=?, password=?

                WHERE id=?

                AND role='Teacher'

            ");


            $stmt->execute([

                $username,

                $hashed,

                $id

            ]);


        }

        else{


            $stmt = $db->prepare("

                UPDATE users

                SET username=?

                WHERE id=?

                AND role='Teacher'

            ");


            $stmt->execute([

                $username,

                $id

            ]);


        }



        header("Location: view.php");

        exit();


    }


}

?>


<?php include "../includes/header.php"; ?>

<?php include "../includes/sidebar.php"; ?>


<div class="main">


<h2 class="mb-4">

Edit Teacher

</h2>



<div class="card p-4">


<?php if($error): ?>

<div class="alert alert-danger">

<?= htmlspecialchars($error) ?>

</div>

<?php endif; ?>



<form method="POST">


<label class="form-label">

Username

</label>


<input

type="text"

name="username"

class="form-control"

value="<?= htmlspecialchars($teacher['username']) ?>"

required>



<br>



<label class="form-label">

New Password

</label>


<input

type="password"

name="password"

class="form-control"

placeholder="Leave empty to keep current password">



<br>



<button

name="update"

class="btn btn-success">

Update Teacher

</button>


<a href="view.php"

class="btn btn-secondary">

Cancel

</a>



</form>


</div>


</div>


<?php include "../includes/footer.php"; ?>