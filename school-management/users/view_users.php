<?php

require "../config/auth.php";

if($_SESSION['role'] != "Admin"){

    header("Location: ../login.php");
    exit();

}


require "../config/db.php";



$users = $db->query("

SELECT *

FROM users

ORDER BY id DESC

")->fetchAll(PDO::FETCH_ASSOC);


?>


<?php include "../includes/header.php"; ?>

<?php include "../includes/sidebar.php"; ?>



<main class="col-md-10 ms-sm-auto px-md-4">



<h2 class="mb-4">

User Management

</h2>



<a href="add_user.php"

class="btn btn-primary mb-3">

<i class="bi bi-person-plus"></i>

Add User

</a>




<div class="card p-4">


<table class="table table-striped">


<tr>

<th>ID</th>

<th>Username</th>

<th>Role</th>

<th>Action</th>

</tr>




<?php foreach($users as $u): ?>


<tr>


<td>
<?= $u['id'] ?>
</td>


<td>
<?= htmlspecialchars($u['username']) ?>
</td>


<td>

<span class="badge bg-primary">

<?= $u['role'] ?>

</span>

</td>



<td>


<a href="edit_user.php?id=<?= $u['id'] ?>"

class="btn btn-warning btn-sm">

Edit

</a>



<a href="delete_user.php?id=<?= $u['id'] ?>"

onclick="return confirm('Delete user?')"

class="btn btn-danger btn-sm">

Delete

</a>



</td>


</tr>


<?php endforeach; ?>


</table>


</div>



</main>



<?php include "../includes/footer.php"; ?>