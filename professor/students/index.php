<?php
// ============================================
// Professor - Enrolled Students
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


$professor_id = $_SESSION["user_id"];


// Get students enrolled in professor courses

$sql = "SELECT
            users.id,
            users.name,
            users.email,
            courses.title AS course_title,
            enrollments.enrolled_at
        FROM enrollments
        INNER JOIN users
            ON enrollments.student_id = users.id
        INNER JOIN courses
            ON enrollments.course_id = courses.id
        WHERE courses.professor_id = ?
        ORDER BY enrollments.enrolled_at DESC";


$stmt = mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $professor_id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);


include "../../includes/header.php";

?>


<div class="container py-5">


<div class="d-flex justify-content-between align-items-center mb-4">


<h2>

<i class="bi bi-people"></i>

Students

</h2>


<a href="../dashboard.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Dashboard

</a>


</div>




<div class="card shadow-sm">


<div class="card-body p-0">


<table class="table table-hover align-middle mb-0">


<thead class="table-dark">


<tr>

<th>#</th>

<th>Name</th>

<th>Email</th>

<th>Course</th>

<th>Joined</th>

<th>Action</th>

</tr>


</thead>



<tbody>



<?php if(mysqli_num_rows($result)>0): ?>


<?php

$i=1;

while($row=mysqli_fetch_assoc($result)):

?>


<tr>


<td>

<?php echo $i++; ?>

</td>


<td>

<?php echo htmlspecialchars($row["name"]); ?>

</td>


<td>

<?php echo htmlspecialchars($row["email"]); ?>

</td>


<td>

<?php echo htmlspecialchars($row["course_title"]); ?>

</td>


<td>

<?php

echo date(
"d M Y",
strtotime($row["enrolled_at"])
);

?>

</td>


<td>


<a href="view.php?id=<?php echo $row["id"]; ?>"
class="btn btn-sm btn-primary">


<i class="bi bi-eye"></i>

View


</a>


</td>


</tr>


<?php endwhile; ?>


<?php else: ?>


<tr>


<td colspan="6" class="text-center py-5">


<i class="bi bi-person-x display-4 text-secondary"></i>


<h5 class="mt-3">

No students enrolled yet.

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