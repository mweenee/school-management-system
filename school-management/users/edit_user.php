<?php

require "../config/auth.php";

if($_SESSION['role'] != "Admin"){

    header("Location: ../login.php");
    exit();

}


require "../config/db.php";


if(!isset($_GET['id'])){

    header("Location: view_users.php");
    exit();

}


$id = $_GET['id'];



// GET USER

$stmt = $db->prepare("
    SELECT *
    FROM users
    WHERE id = ?
");

$stmt->execute([$id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);



if(!$user){

    echo "User not found";
    exit();

}




// UPDATE USER

if(isset($_POST['update'])){


    $username = $_POST['username'];
    $role = $_POST['role'];
    $password = $_POST['password'];



    if(!empty($password)){


        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );


        $stmt = $db->prepare("

            UPDATE users

            SET username=?,
                password=?,
                role=?

            WHERE id=?

        ");



        $stmt->execute([

            $username,
            $hashedPassword,
            $role,
            $id

        ]);


    }
    else{


        $stmt = $db->prepare("

            UPDATE users

            SET username=?,
                role=?

            WHERE id=?

        ");



        $stmt->execute([

            $username,
            $role,
            $id

        ]);

    }



    header("Location: view_users.php");
    exit();


}

?>



<?php include "../includes/header.php"; ?>

<?php include "../includes/sidebar.php"; ?>



<main class="col-md-10 ms-sm-auto px-md-4">


<h2 class="mb-4">

Edit User

</h2>




<div class="card p-4">



<form method="POST">



<label>
Username
</label>


<input type="text"

name="username"

class="form-control"

value="<?= htmlspecialchars($user['username']) ?>"

required>



<br>




<label>
New Password
</label>


<input type="password"

name="password"

class="form-control"


placeholder="Leave empty to keep old password">



<br>




<label>
Role
</label>


<select name="role"

class="form-control">



<option

<?= $user['role']=="Admin" ? "selected":"" ?>

>

Admin

</option>



<option

<?= $user['role']=="Teacher" ? "selected":"" ?>

>

Teacher

</option>



<option

<?= $user['role']=="Accountant" ? "selected":"" ?>

>

Accountant

</option>



</select>



<br>




<button name="update"

class="btn btn-success">

Update User

</button>



<a href="view_users.php"

class="btn btn-secondary">

Cancel

</a>



</form>



</div>



</main>



<?php include "../includes/footer.php"; ?>