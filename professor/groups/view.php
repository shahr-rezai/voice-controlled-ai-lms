<?php
// ============================================
// Professor - View Group Members
// ============================================

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../login.php");
    exit();
}

require_once "../../config.php";

if ($_SESSION["role"] != "professor") {
    header("Location: ../../index.php");
    exit();
}


if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit();
}


$group_id = (int)$_GET["id"];

$professor_id = $_SESSION["user_id"];


// Load group information

$sql = "SELECT
            student_groups.*,
            courses.title AS course_title
        FROM student_groups
        INNER JOIN courses
            ON student_groups.course_id = courses.id
        WHERE student_groups.id = ?
        AND courses.professor_id = ?";


$stmt = mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $group_id,
    $professor_id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);



if(mysqli_num_rows($result)==0){

    header("Location:index.php");

    exit();

}



$group=mysqli_fetch_assoc($result);



mysqli_stmt_close($stmt);



// Load members

$sql = "SELECT
            users.id,
            users.name,
            users.email
        FROM group_members
        INNER JOIN users
            ON group_members.student_id = users.id
        WHERE group_members.group_id = ?
        ORDER BY users.name";


$stmt=mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $group_id
);


mysqli_stmt_execute($stmt);


$members=mysqli_stmt_get_result($stmt);


mysqli_stmt_close($stmt);



include "../../includes/header.php";

?>


<div class="container py-5">


<div class="d-flex justify-content-between align-items-center mb-4">


<div>

<h2>

<i class="bi bi-people"></i>

<?php echo htmlspecialchars($group["name"]); ?>

</h2>


<p class="text-muted mb-0">

Course:
<?php echo htmlspecialchars($group["course_title"]); ?>

</p>

</div>



<a href="index.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Back

</a>


</div>



<div class="card shadow-sm">


<div class="card-header bg-primary text-white">


<h5 class="mb-0">

Group Members

</h5>


</div>


<div class="card-body p-0">


<table class="table table-hover mb-0">


<thead class="table-dark">


<tr>

<th>#</th>

<th>Name</th>

<th>Email</th>

</tr>


</thead>


<tbody>
    <?php if(mysqli_num_rows($members)>0): ?>


<?php

$i=1;

while($member=mysqli_fetch_assoc($members)):

?>


<tr>


<td>

<?php echo $i++; ?>

</td>


<td>

<?php echo htmlspecialchars($member["name"]); ?>

</td>


<td>

<?php echo htmlspecialchars($member["email"]); ?>

</td>


</tr>



<?php endwhile; ?>



<?php else: ?>


<tr>


<td colspan="3" class="text-center py-5">


<i class="bi bi-person-x display-4 text-secondary"></i>


<h5 class="mt-3">

No students added to this group.

</h5>



</td>


</tr>



<?php endif; ?>


</tbody>


</table>


</div>


</div>


</div>



<?php include "../../includes/footer.php"; ?>