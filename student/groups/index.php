<?php
// ============================================
// Student - My Groups
// ============================================

session_start();

require_once "../../config.php";


if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "student") {

    header("Location: ../../login.php");
    exit();

}


$student_id = $_SESSION["user_id"];


// Get student groups

$sql = "SELECT
            student_groups.id,
            student_groups.name,
            courses.title AS course_title,
            users.name AS professor_name
        FROM group_members
        INNER JOIN student_groups
            ON group_members.group_id = student_groups.id
        INNER JOIN courses
            ON student_groups.course_id = courses.id
        INNER JOIN users
            ON courses.professor_id = users.id
        WHERE group_members.student_id = ?
        ORDER BY courses.title";


$stmt = mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $student_id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);


include "../../includes/header.php";

?>


<div class="container py-5">


<div class="d-flex justify-content-between align-items-center mb-4">


<h2>

<i class="bi bi-people"></i>

My Groups

</h2>


<a href="../dashboard.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Dashboard

</a>


</div>




<div class="row g-4">



<?php if(mysqli_num_rows($result)>0): ?>


<?php while($group=mysqli_fetch_assoc($result)): ?>



<div class="col-md-6 col-lg-4">


<div class="card shadow-sm h-100">


<div class="card-body">


<h5>

<?php echo htmlspecialchars($group["name"]); ?>

</h5>



<p>

<strong>Course:</strong>

<br>

<?php echo htmlspecialchars($group["course_title"]); ?>

</p>



<p>

<strong>Professor:</strong>

<br>

<?php echo htmlspecialchars($group["professor_name"]); ?>

</p>




<a href="view.php?id=<?php echo $group["id"]; ?>"
class="btn btn-primary w-100">


<i class="bi bi-eye"></i>

View Group


</a>


</div>


</div>


</div>



<?php endwhile; ?>



<?php else: ?>


<div class="col-12">


<div class="card shadow-sm">


<div class="card-body text-center py-5">


<i class="bi bi-people display-4 text-secondary"></i>


<h5 class="mt-3">

You are not assigned to any group yet.

</h5>


</div>


</div>


</div>



<?php endif; ?>



</div>


</div>



<?php include "../../includes/footer.php"; ?>