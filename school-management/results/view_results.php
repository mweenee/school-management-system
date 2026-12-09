<?php

require "../config/auth.php";
require "../config/db.php";


// Grade Function

function getGrade($score)
{

    if($score >= 80){
        return "A";
    }
    elseif($score >= 70){
        return "B";
    }
    elseif($score >= 60){
        return "C";
    }
    elseif($score >= 50){
        return "D";
    }
    else{
        return "F";
    }

}



// Search values

$search = $_GET['search'] ?? "";

$subject = $_GET['subject'] ?? "";

$term = $_GET['term'] ?? "";




// Build Query

$sql = "

SELECT results.*, students.fullname

FROM results

JOIN students

ON students.id = results.student_id

WHERE results.teacher_id = ?

";


$params = [

    $_SESSION['user_id']

];



if(!empty($search)){

    $sql .= "

    AND students.fullname LIKE ?

    ";

    $params[] = "%$search%";

}



if(!empty($subject)){

    $sql .= "

    AND results.subject = ?

    ";

    $params[] = $subject;

}



if(!empty($term)){

    $sql .= "

    AND results.term = ?

    ";

    $params[] = $term;

}



$sql .= "

ORDER BY results.id DESC

";



$stmt = $db->prepare($sql);


$stmt->execute($params);


$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<?php include "../includes/header.php"; ?>

<?php include "../includes/sidebar.php"; ?>


<div class="main">


<div class="d-flex justify-content-between align-items-center mb-4">


<h2>
Results
</h2>


<a href="add_result.php"
class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Add Result

</a>


</div>




<!-- SEARCH AREA -->


<div class="card p-4 mb-4">


<form method="GET">


<div class="row g-3">



<div class="col-md-4">


<label>
Student Search
</label>


<input type="text"

name="search"

class="form-control"

placeholder="Search student name..."

value="<?= htmlspecialchars($search) ?>">


</div>




<div class="col-md-3">


<label>
Subject
</label>


<select name="subject"

class="form-select">


<option value="">
All Subjects
</option>


<option <?= $subject=="Mathematics"?"selected":"" ?>>
Mathematics
</option>


<option <?= $subject=="English"?"selected":"" ?>>
English
</option>


<option <?= $subject=="Science"?"selected":"" ?>>
Science
</option>


<option <?= $subject=="Social Studies"?"selected":"" ?>>
Social Studies
</option>


<option <?= $subject=="Computer Studies"?"selected":"" ?>>
Computer Studies
</option>


<option <?= $subject=="Civic Education"?"selected":"" ?>>
Civic Education
</option>


<option <?= $subject=="Religious Education"?"selected":"" ?>>
Religious Education
</option>


</select>


</div>




<div class="col-md-3">


<label>
Term
</label>


<select name="term"

class="form-select">


<option value="">
All Terms
</option>


<option <?= $term=="Term 1"?"selected":"" ?>>
Term 1
</option>


<option <?= $term=="Term 2"?"selected":"" ?>>
Term 2
</option>


<option <?= $term=="Term 3"?"selected":"" ?>>
Term 3
</option>


</select>


</div>




<div class="col-md-2 d-flex align-items-end">


<button class="btn btn-success w-100">

<i class="bi bi-search"></i>

Search

</button>


</div>



</div>


</form>


</div>






<!-- RESULTS TABLE -->


<div class="card p-4">


<div class="table-responsive">


<table class="table table-striped table-hover">


<thead class="table-primary">


<tr>

<th>
Student
</th>


<th>
Subject
</th>


<th>
Score
</th>


<th>
Grade
</th>


<th>
Term
</th>


<th>
Actions
</th>


</tr>


</thead>



<tbody>


<?php foreach($results as $r): ?>


<?php

$grade = getGrade($r['score']);


switch($grade){

case "A":
$colour="success";
break;


case "B":
$colour="primary";
break;


case "C":
$colour="info";
break;


case "D":
$colour="warning";
break;


default:
$colour="danger";

}

?>


<tr>


<td>
<?= htmlspecialchars($r['fullname']) ?>
</td>


<td>
<?= htmlspecialchars($r['subject']) ?>
</td>


<td>
<?= $r['score'] ?>
</td>


<td>

<span class="badge bg-<?= $colour ?>">

<?= $grade ?>

</span>


</td>


<td>
<?= htmlspecialchars($r['term']) ?>
</td>


<td>


<a href="edit_result.php?id=<?= $r['id'] ?>"

class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

</a>



<a href="delete_result.php?id=<?= $r['id'] ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Delete result?')">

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