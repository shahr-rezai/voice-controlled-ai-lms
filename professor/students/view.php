<?php
// ============================================
// Professor - Student Details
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


$student_id = (int)$_GET["id"];

$professor_id = $_SESSION["user_id"];


// Get Student Information

$sql = "SELECT
            users.id,
            users.name,
            users.email,
            users.created_at
        FROM users
        INNER JOIN enrollments
            ON users.id = enrollments.student_id
        INNER JOIN courses
            ON enrollments.course_id = courses.id
        WHERE users.id = ?
        AND courses.professor_id = ?
        LIMIT 1";


$stmt = mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $student_id,
    $professor_id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);



if(mysqli_num_rows($result)==0){

    header("Location:index.php");

    exit();

}



$student = mysqli_fetch_assoc($result);


mysqli_stmt_close($stmt);



// Get Enrolled Courses

$sql = "SELECT
            courses.title,
            courses.join_code,
            enrollments.enrolled_at
        FROM enrollments
        INNER JOIN courses
            ON enrollments.course_id = courses.id
        WHERE enrollments.student_id = ?
        AND courses.professor_id = ?";


$stmt=mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $student_id,
    $professor_id
);


mysqli_stmt_execute($stmt);


$courses=mysqli_stmt_get_result($stmt);



include "../../includes/header.php";

?>


<div class="container py-5">


<div class="d-flex justify-content-between align-items-center mb-4">


<h2>

<i class="bi bi-person"></i>

Student Profile

</h2>


<a href="index.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Back

</a>


</div>




<div class="row g-4">


<div class="col-md-5">


<div class="card shadow-sm">


<div class="card-header bg-primary text-white">

Student Information

</div>


<div class="card-body">


<h4>

<?php echo htmlspecialchars($student["name"]); ?>

</h4>


<p>

<strong>Email:</strong><br>

<?php echo htmlspecialchars($student["email"]); ?>

</p>


<p>

<strong>Account Created:</strong><br>

<?php

echo date(
"d M Y",
strtotime($student["created_at"])
);

?>

</p>


</div>


</div>


</div>





<div class="col-md-7">


<div class="card shadow-sm">


<div class="card-header bg-success text-white">

Courses Enrolled

</div>


<div class="card-body p-0">


<table class="table mb-0">


<thead class="table-dark">


<tr>

<th>Course</th>

<th>Join Code</th>

<th>Date Joined</th>

</tr>


</thead>


<tbody>


<?php while($course=mysqli_fetch_assoc($courses)): ?>


<tr>


<td>

<?php echo htmlspecialchars($course["title"]); ?>

</td>


<td>

<span class="badge bg-success">

<?php echo htmlspecialchars($course["join_code"]); ?>

</span>

</td>


<td>

<?php

echo date(
"d M Y",
strtotime($course["enrolled_at"])
);

?>

</td>


</tr>


<?php endwhile; ?>


</tbody>


</table>


</div>


</div>


</div>


</div>


</div>



<?php include "../../includes/footer.php"; ?>