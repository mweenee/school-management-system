<?php

require "../config/auth.php";

if($_SESSION['role'] != "Admin"){

    header("Location: ../login.php");
    exit();

}


require "../config/db.php";


if(isset($_POST['save'])){


    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];



    // CHECK IF USER EXISTS

    $check = $db->prepare("
        SELECT *
        FROM users
        WHERE username = ?
    ");

    $check->execute([$username]);



    if($check->fetch()){

        $error = "Username already exists";

    }

    else{


        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );



        $stmt = $db->prepare("

            INSERT INTO users
            (username,password,role)

            VALUES (?,?,?)

        ");



        $stmt->execute([

            $username,
            $hashedPassword,
            $role

        ]);



        header("Location: view_users.php");
        exit();


    }


}


?>


<?php include "../includes/header.php"; ?>

<?php include "../includes/sidebar.php"; ?>



<main class="col-md-10 ms-sm-auto px-md-4">


<h2 class="mb-4">

Add User

</h2>



<div class="card p-4">



<?php if(isset($error)): ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php endif; ?>




<form method="POST">



<label>
Username
</label>


<input type="text"

name="username"

class="form-control"

required>


<br>



<label>
Password
</label>


<input type="password"

name="password"

class="form-control"

required>


<br>



<label>
Role
</label>


<select name="role"

class="form-control"

required>


<option value="Teacher">

Teacher

</option>


<option value="Accountant">

Accountant

</option>


<option value="Admin">

Admin

</option>


</select>



<br>



<button name="save"

class="btn btn-primary">

Save User

</button>



<a href="view_users.php"

class="btn btn-secondary">

Cancel

</a>



</form>



</div>



</main>



<?php include "../includes/footer.php"; ?>