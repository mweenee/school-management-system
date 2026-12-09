<?php
require "../config/auth.php";
require "../config/db.php";

$id = $_GET['id'];

$stmt = $db->prepare(
    "DELETE FROM students WHERE id=?"
);

$stmt->execute([$id]);

header("Location: view.php");
exit();
?>