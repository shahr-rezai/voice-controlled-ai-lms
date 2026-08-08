m<?php
// ============================================
// Professor - View Assignment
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

$assignment_id = (int)$_GET["id"];
$professor_id = $_SESSION["user_id"];


// Get Assignment
$sql = "SELECT
            assignments.*,
            courses.title AS course_title
        FROM assignments
        INNER JOIN courses
            ON assignments.course_id = courses.id
        WHERE assignments.id = ?
        AND courses.professor_id = ?";


$stmt = mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $assignment_id,
    $professor_id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);


if(mysqli_num_rows($result)==0){

    mysqli_stmt_close($stmt);

    header("Location:index.php");
    exit();

}


$assignment=mysqli_fetch_assoc($result);


mysqli_stmt_close($stmt);



// Count submissions
$sql="SELECT COUNT(*) AS total
      FROM submissions
      WHERE assignment_id=?";


$stmt=mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $assignment_id
);


mysqli_stmt_execute($stmt);


$result=mysqli_stmt_get_result($stmt);


$submission=mysqli_fetch_assoc($result);


mysqli_stmt_close($stmt);



include "../../includes/header.php";

?>

<div class="container py-5">


<div class="d-flex justify-content-between align-items-center mb-4">


<h2>

<i class="bi bi-journal-text"></i>

<?php echo htmlspecialchars($assignment["title"]); ?>

</h2>


<a href="index.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Back

</a>


</div>



<div class="row g-4">


<div class="col-lg-8">


<div class="card shadow-sm">


<div class="card-header bg-primary text-white">

Assignment Details

</div>


<div class="card-body">


<h5>

Course:

</h5>


<p>

<?php echo htmlspecialchars($assignment["course_title"]); ?>

</p>


<hr>


<h5>

Description

</h5>


<p>

<?php

echo !empty($assignment["description"])

?

nl2br(htmlspecialchars($assignment["description"]))

:

"<em>No description provided.</em>";

?>

</p>
<hr>


<h5>

Due Date

</h5>


<p>

<?php

echo !empty($assignment["due_date"])

?

date(
    "F d, Y h:i A",
    strtotime($assignment["due_date"])
)

:

"No due date";

?>

</p>


<hr>


<h5>

Created At

</h5>


<p>

<?php

echo date(
    "F d, Y h:i A",
    strtotime($assignment["created_at"])
);

?>

</p>


</div>


</div>


</div>



<div class="col-lg-4">


<div class="card shadow-sm mb-4">


<div class="card-header bg-success text-white">

Statistics

</div>


<div class="card-body">


<div class="d-flex justify-content-between">


<span>

<i class="bi bi-upload"></i>

Submissions

</span>


<strong>

<?php echo $submission["total"]; ?>

</strong>


</div>


</div>


</div>




<div class="card shadow-sm">


<div class="card-header bg-dark text-white">

Actions

</div>


<div class="card-body d-grid gap-2">


<a
href="edit.php?id=<?php echo $assignment["id"]; ?>"
class="btn btn-warning">


<i class="bi bi-pencil-square"></i>

Edit Assignment


</a>



<a
href="delete.php?id=<?php echo $assignment["id"]; ?>"
class="btn btn-danger"
onclick="return confirm('Delete this assignment?');">


<i class="bi bi-trash"></i>

Delete Assignment


</a>


</div>


</div>


</div>


</div>


</div>


<?php include "../../includes/footer.php"; ?>