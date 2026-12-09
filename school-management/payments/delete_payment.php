<?php
require "../config/auth.php";
require "../config/db.php";

// Check if an ID was provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view_payments.php");
    exit();
}

$id = (int) $_GET['id'];

// Check that the payment exists
$stmt = $db->prepare("
    SELECT id
    FROM payments
    WHERE id = ?
");

$stmt->execute([$id]);

if (!$stmt->fetch()) {
    header("Location: view_payments.php");
    exit();
}

// Delete the payment
$stmt = $db->prepare("
    DELETE FROM payments
    WHERE id = ?
");

$stmt->execute([$id]);

header("Location: view_payments.php?deleted=1");
exit();