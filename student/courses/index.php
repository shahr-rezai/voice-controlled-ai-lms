<?php
// ============================================
// Student - My Courses
// ============================================

session_start();

require_once "../../config.php";


if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "student") {

    header("Location: ../../login.php");
    exit();

}


$student_id = $_SESSION["user_id"];


// Get joined courses

$sql = "SELECT
            courses.id,
            courses.title,
            courses.description,
            users.name AS professor_name,
            enrollments.enrolled_at

        FROM enrollments

        INNER JOIN courses
            ON enrollments.course_id = courses.id

        INNER JOIN users
            ON courses.professor_id = users.id

        WHERE enrollments.student_id = ?

        ORDER BY enrollments.enrolled_at DESC";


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

<i class="bi bi-book"></i>

My Courses

</h2>



<a href="join.php"
class="btn btn-primary">


<i class="bi bi-plus-circle"></i>

Join Course


</a>


</div>





<div class="row g-4">



<?php if(mysqli_num_rows($result)>0): ?>



<?php while($course=mysqli_fetch_assoc($result)): ?>


<?php

// Get nearest upcoming deadline for this course

$sql_deadline = "SELECT
                    title,
                    due_date

                 FROM assignments

                 WHERE course_id = ?

                 AND due_date >= NOW()

                 ORDER BY due_date ASC

                 LIMIT 1";


$stmt_deadline = mysqli_prepare($conn,$sql_deadline);


mysqli_stmt_bind_param(
    $stmt_deadline,
    "i",
    $course["id"]
);


mysqli_stmt_execute($stmt_deadline);


$deadline_result = mysqli_stmt_get_result($stmt_deadline);


$next_deadline = mysqli_fetch_assoc($deadline_result);


mysqli_stmt_close($stmt_deadline);

?>



<div class="col-md-6 col-lg-4">


<div class="card shadow-sm h-100">


<div class="card-body">


<h5 class="card-title">


<?php echo htmlspecialchars($course["title"]); ?>


</h5>





<p class="text-muted">


<i class="bi bi-person"></i>


Professor:

<?php echo htmlspecialchars($course["professor_name"]); ?>


</p>





<p>


<?php

echo !empty($course["description"])

?

htmlspecialchars(substr($course["description"],0,120))

:

"No description available.";

?>


</p>





<hr>




<!-- Next Deadline -->

<div class="mb-3">


<strong>

<i class="bi bi-clock-history me-1"></i>

Next Deadline:

</strong>



<?php if($next_deadline): ?>


<p class="mb-0 mt-2">

<?php echo htmlspecialchars($next_deadline["title"]); ?>

</p>


<span class="badge bg-warning text-dark">

<?php

echo date(
"d M Y h:i A",
strtotime($next_deadline["due_date"])
);

?>

</span>



<?php else: ?>


<p class="text-muted mb-0 mt-2">

No upcoming deadlines.

</p>



<?php endif; ?>


</div>





<hr>





<p class="text-muted">


Joined:

<?php

echo date(
"d M Y",
strtotime($course["enrolled_at"])
);

?>


</p>




<a 
href="view.php?id=<?php echo $course["id"]; ?>"
class="btn btn-primary w-100"

data-voice-action="course"

data-course-id="<?php echo $course["id"]; ?>"

data-voice-title="<?php echo htmlspecialchars($course["title"]); ?>"
>


<i class="bi bi-eye"></i>


Open Course


</a>





</div>


</div>


</div>





<?php endwhile; ?>



<?php else: ?>



<div class="col-12">



<div class="card shadow-sm">



<div class="card-body text-center py-5">



<i class="bi bi-book display-4 text-secondary"></i>



<h5 class="mt-3">

You have not joined any courses yet.

</h5>





<a href="join.php"
class="btn btn-primary mt-3">


Join Your First Course


</a>





</div>


</div>


</div>


<?php endif; ?>



</div>


</div>





<?php include "../../includes/footer.php"; ?>