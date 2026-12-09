<?php

require "../config/auth.php";
require "../config/db.php";


if(!isset($_GET['id'])){

    header("Location: view_results.php");
    exit();

}



$id = $_GET['id'];



$stmt = $db->prepare("

DELETE FROM results

WHERE id = ?

AND teacher_id = ?

");



$stmt->execute([

    $id,

    $_SESSION['user_id']

]);



header("Location: view_results.php");

exit();

?>