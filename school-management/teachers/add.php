<?php

require "../config/auth.php";
require "../config/db.php";


if($_SESSION['role'] != "Admin"){

    header("Location: ../login.php");
    exit();

}



$error = "";



if(isset($_POST['save'])){


    $username = trim($_POST['username']);

    $password = $_POST['password'];



    // Check if username exists

    $check = $db->prepare("

        SELECT COUNT(*)

        FROM users

        WHERE username = ?

    ");


    $check->execute([$username]);


    if($check->fetchColumn() > 0){


        $error = "Username already exists.";


    }

    else{


        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );


        $stmt = $db->prepare("

            INSERT INTO users
            (username,password,role)

            VALUES(?,?,?)

        ");


        $stmt->execute([

            $username,

            $hashedPassword,

            "Teacher"

        ]);



        header("Location: view.php");

        exit();

    }


}

?>


<?php include "../includes/header.php"; ?>

<?php include "../includes/sidebar.php"; ?>


<div class="main">


<h2 class="mb-4">

Add Teacher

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

required>



<br>



<label class="form-label">

Password

</label>


<input

type="password"

name="password"

class="form-control"

required>



<br>



<button

name="save"

class="btn btn-primary">

Save Teacher

</button>



<a href="view.php"

class="btn btn-secondary">

Cancel

</a>



</form>


</div>


</div>


<?php include "../includes/footer.php"; ?>