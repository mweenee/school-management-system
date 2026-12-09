<?php

require "../config/auth.php";
require "../config/db.php";

if($_SESSION['role'] != "Admin"){
    header("Location: ../login.php");
    exit();
}

$search = $_GET['search'] ?? "";

$sql = "

SELECT id, username, role

FROM users

WHERE role='Teacher'

";

$params = [];

if($search != ""){

    $sql .= " AND username LIKE ? ";

    $params[] = "%$search%";

}

$sql .= " ORDER BY username ASC ";

$stmt = $db->prepare($sql);

$stmt->execute($params);

$teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="main">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>
Teachers
</h2>

<a href="add.php" class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Add Teacher

</a>

</div>



<div class="card p-4 mb-4">

<form method="GET">

<div class="row">

<div class="col-md-10">

<input
type="text"
name="search"
class="form-control"
placeholder="Search teacher..."

value="<?= htmlspecialchars($search) ?>">

</div>

<div class="col-md-2">

<button class="btn btn-success w-100">

Search

</button>

</div>

</div>

</form>

</div>



<div class="card p-4">

<div class="table-responsive">

<table class="table table-striped table-hover">

<thead class="table-primary">

<tr>

<th>ID</th>

<th>Username</th>

<th>Role</th>

<th width="170">
Actions
</th>

</tr>

</thead>

<tbody>

<?php foreach($teachers as $teacher): ?>

<tr>

<td>

<?= $teacher['id'] ?>

</td>

<td>

<?= htmlspecialchars($teacher['username']) ?>

</td>

<td>

<span class="badge bg-success">

<?= $teacher['role'] ?>

</span>

</td>

<td>

<a
href="edit.php?id=<?= $teacher['id'] ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

</a>

<a
href="delete.php?id=<?= $teacher['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this teacher?')">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>