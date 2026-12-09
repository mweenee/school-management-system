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



// PREVENT DELETING YOUR OWN ACCOUNT

if($id == $_SESSION['user_id']){

    echo "
    <script>
    alert('You cannot delete your own account.');
    window.location='view_users.php';
    </script>
    ";

    exit();

}



// DELETE USER

$stmt = $db->prepare("

DELETE FROM users

WHERE id = ?

");


$stmt->execute([$id]);



header("Location: view_users.php");

exit();

?>