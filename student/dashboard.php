<?php

session_start();

require __DIR__ . "/../config.php";


if (
    !isset($_SESSION["user_id"])
    || $_SESSION["role"] !== "student"
) {

    header("Location: /lms/login.php");
    exit();

}


$student_id = $_SESSION["user_id"];



/*
============================================
Upcoming Deadlines
============================================
*/

$sql = "
SELECT
    assignments.title,
    assignments.due_date,
    courses.title AS course_title,
    submissions.grade,
    submissions.id AS submission_id

FROM assignments

INNER JOIN courses
    ON assignments.course_id = courses.id

INNER JOIN enrollments
    ON courses.id = enrollments.course_id

LEFT JOIN submissions
    ON assignments.id = submissions.assignment_id
    AND (
        submissions.student_id = ?
        OR submissions.group_id IN (
            SELECT group_id
            FROM group_members
            WHERE student_id = ?
        )
    )

WHERE enrollments.student_id = ?

AND assignments.due_date >= NOW()

ORDER BY assignments.due_date ASC

LIMIT 5
";


$stmt = mysqli_prepare(
    $conn,
    $sql
);


mysqli_stmt_bind_param(
    $stmt,
    "iii",
    $student_id,
    $student_id,
    $student_id
);


mysqli_stmt_execute(
    $stmt
);


$deadlines = mysqli_stmt_get_result(
    $stmt
);


mysqli_stmt_close(
    $stmt
);





/*
============================================
Course Count
============================================
*/

$sql = "
SELECT COUNT(*) AS total

FROM enrollments

WHERE student_id = ?
";


$stmt = mysqli_prepare(
    $conn,
    $sql
);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $student_id
);


mysqli_stmt_execute(
    $stmt
);


$result = mysqli_stmt_get_result(
    $stmt
);


$course_count = mysqli_fetch_assoc(
    $result
);


mysqli_stmt_close(
    $stmt
);





/*
============================================
Group Count
============================================
*/

$sql = "
SELECT COUNT(*) AS total

FROM group_members

WHERE student_id = ?
";


$stmt = mysqli_prepare(
    $conn,
    $sql
);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $student_id
);


mysqli_stmt_execute(
    $stmt
);


$result = mysqli_stmt_get_result(
    $stmt
);


$group_count = mysqli_fetch_assoc(
    $result
);


mysqli_stmt_close(
    $stmt
);





/*
============================================
Unread Announcements
============================================
*/

$sql = "
SELECT COUNT(*) AS total

FROM announcements

INNER JOIN courses
    ON announcements.course_id = courses.id

INNER JOIN enrollments
    ON courses.id = enrollments.course_id


WHERE enrollments.student_id = ?

AND NOT EXISTS (

    SELECT 1

    FROM announcement_reads

    WHERE announcement_reads.announcement_id
          = announcements.id

    AND announcement_reads.student_id = ?

)
";


$stmt = mysqli_prepare(
    $conn,
    $sql
);


mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $student_id,
    $student_id
);


mysqli_stmt_execute(
    $stmt
);


$result = mysqli_stmt_get_result(
    $stmt
);


$announcement_count = mysqli_fetch_assoc(
    $result
);


mysqli_stmt_close(
    $stmt
);



include __DIR__ . "/../includes/header.php";

?>



<main class="container py-5">


<!--
============================================
Welcome Section
============================================
-->

<div class="welcome-banner mb-5">


<h1>

Welcome,

<?php

echo htmlspecialchars(
    $_SESSION["name"]
);

?>

</h1>


<p>

Manage your courses, deadlines,
groups, and announcements.

</p>


</div>





<!--
============================================
Upcoming Deadlines
============================================
-->

<section
class="card shadow-sm mb-5 border-primary"
>


<div
class="card-header bg-primary text-white"
>


<h4 class="mb-0">

<i class="bi bi-clock-history me-2"></i>

Upcoming Deadlines

</h4>


</div>



<div class="card-body">


<div class="row g-4">


<?php if(mysqli_num_rows($deadlines) > 0): ?>


<?php while($deadline = mysqli_fetch_assoc($deadlines)): ?>


<div class="col-md-4">


<div class="card shadow-sm h-100">


<div class="card-body">


<h5 class="card-title">

<?php

echo htmlspecialchars(
    $deadline["title"]
);

?>

</h5>




<p class="mb-2">


<strong>

Course:

</strong>


<br>


<?php

echo htmlspecialchars(
    $deadline["course_title"]
);

?>


</p>





<p class="mb-2">


<strong>

Due:

</strong>


<br>


<?php

echo date(
"d M Y h:i A",
strtotime(
    $deadline["due_date"]
)
);

?>


</p>





<?php if($deadline["submission_id"]): ?>


<span class="badge bg-success">

Submitted

</span>



<?php if($deadline["grade"] !== null): ?>


<span class="badge bg-info">

Grade:

<?php echo $deadline["grade"]; ?>

</span>


<?php endif; ?>



<?php else: ?>


<span class="badge bg-warning text-dark">

Not Submitted

</span>


<?php endif; ?>


</div>


</div>


</div>



<?php endwhile; ?>



<?php else: ?>


<div class="col-12">


<p class="text-muted mb-0">

No upcoming deadlines.

</p>


</div>


<?php endif; ?>


</div>


</div>


</section>
<!--
============================================
Dashboard Count Cards
============================================
-->

<section class="row g-4 mb-5">


<!-- Courses -->

<div class="col-md-4">


<div class="card shadow-sm text-center h-100">


<div class="card-body">


<i class="bi bi-book fs-1 text-primary"></i>


<h5 class="mt-3">

Courses

</h5>



<h2>

<?php

echo $course_count["total"];

?>

</h2>



<a
href="/lms/student/courses/index.php"
class="btn btn-primary"
>

View Courses

</a>


</div>


</div>


</div>





<!-- Groups -->

<div class="col-md-4">


<div class="card shadow-sm text-center h-100">


<div class="card-body">


<i class="bi bi-people fs-1 text-success"></i>


<h5 class="mt-3">

My Groups

</h5>



<h2>

<?php

echo $group_count["total"];

?>

</h2>



<a
href="/lms/student/groups/index.php"
class="btn btn-success"
>

View Groups

</a>


</div>


</div>


</div>





<!-- Announcements -->

<div class="col-md-4">


<div class="card shadow-sm text-center h-100">


<div class="card-body">


<i class="bi bi-megaphone fs-1 text-danger"></i>


<h5 class="mt-3">

Announcements

</h5>



<h2>

<?php

echo $announcement_count["total"];

?>

</h2>



<a
href="/lms/student/announcements/index.php"
class="btn btn-danger"
>

View Announcements

</a>


</div>


</div>


</div>


</section>






<!--
============================================
Quick Actions
============================================
-->

<section class="card shadow-sm">


<div class="card-header bg-dark text-white">


<h5 class="mb-0">

Quick Actions

</h5>


</div>



<div class="card-body">


<div class="d-grid gap-2">


<a
href="/lms/student/courses/join.php"
class="btn btn-primary"
>


<i class="bi bi-plus-circle me-1"></i>


Join Course


</a>



<a
href="/lms/student/assignments/index.php"
class="btn btn-outline-primary"
>


<i class="bi bi-journal-check me-1"></i>


View Assignments


</a>


</div>


</div>


</section>



</main>





<?php

include __DIR__ . "/../includes/footer.php";

?>