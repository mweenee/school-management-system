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



// Prevent deleting yourself

if($id == $_SESSION['user_id']){

    die("You cannot delete your own account.");

}



// Delete only teachers

$stmt = $db->prepare("

    DELETE FROM users

    WHERE id = ?

    AND role = 'Teacher'

");


$stmt->execute([$id]);



header("Location: view.php");

exit();

?>