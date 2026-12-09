<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>School Management System</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="/school-management/assets/css/style.css"
    >

</head>


<body>


<!-- ==============================
     TOP NAVBAR
     ============================== -->

<nav class="navbar navbar-dark bg-primary fixed-top shadow">

    <div class="container-fluid">

        <!-- Sidebar Toggle -->
        <button
            class="btn btn-light me-3"
            id="sidebarToggle"
            type="button"
        >
            <i class="bi bi-list"></i>
        </button>


        <!-- Brand -->
        <span class="navbar-brand fw-bold">

            🎓 School Management System

        </span>


        <!-- User -->
        <div class="text-white ms-auto">

            <?php if (isset($_SESSION['username'])): ?>

                Welcome,
                <strong>
                    <?= htmlspecialchars($_SESSION['username']) ?>
                </strong>

                (<?= htmlspecialchars($_SESSION['role']) ?>)

            <?php endif; ?>

        </div>

    </div>

</nav>


<!-- ==============================
     PAGE CONTAINER
     ============================== -->

<div class="page-wrapper">