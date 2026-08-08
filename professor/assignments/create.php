<?php
// ============================================
// Professor - Create Assignment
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

$title = "";
$description = "";
$course_id = "";
$due_date = "";
$submission_type = "individual";

$title_error = "";
$course_error = "";
$error = "";


// Load Courses

$sql = "SELECT id, title
        FROM courses
        WHERE professor_id = ?
        ORDER BY title";


$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $professor_id
);

mysqli_stmt_execute($stmt);

$courses = mysqli_stmt_get_result($stmt);

mysqli_stmt_close($stmt);



if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $course_id = (int)$_POST["course_id"];
    $due_date = $_POST["due_date"];
    $submission_type = $_POST["submission_type"];

    $filepath = "";

if(isset($_FILES["assignment_file"]) && $_FILES["assignment_file"]["error"]==0){

    if(!is_dir("../../uploads/assignments")){
        mkdir("../../uploads/assignments",0777,true);
    }

    $extension = pathinfo(
        $_FILES["assignment_file"]["name"],
        PATHINFO_EXTENSION
    );

    $new_name = time() . "_" . uniqid() . "." . $extension;

    $destination =
    "../../uploads/assignments/" . $new_name;

    if(move_uploaded_file(
        $_FILES["assignment_file"]["tmp_name"],
        $destination
    )){

        $filepath =
        "uploads/assignments/" . $new_name;

    }

}



    if (empty($title)) {

        $title_error = "Assignment title is required.";

    }



    if ($course_id <= 0) {

        $course_error = "Please select a course.";

    }



    if (
        empty($title_error) &&
        empty($course_error)
    ) {


$sql = "INSERT INTO assignments
(
    course_id,
    title,
    description,
    filepath,
    due_date,
    submission_type
)
VALUES
(
    ?,
    ?,
    ?,
    ?,
    ?,
    ?
)";


        $stmt = mysqli_prepare($conn, $sql);



        mysqli_stmt_bind_param(
    $stmt,
    "isssss",
    $course_id,
    $title,
    $description,
    $filepath,
    $due_date,
    $submission_type
);



        if (mysqli_stmt_execute($stmt)) {


            $_SESSION["success"] =
            "Assignment created successfully.";


            mysqli_stmt_close($stmt);


            header("Location: index.php");

            exit();



        } else {


            $error = "Unable to create assignment.";

        }



        mysqli_stmt_close($stmt);


    }


}



include "../../includes/header.php";

?>


<div class="container py-5">


<div class="row justify-content-center">


<div class="col-lg-8">


<div class="card shadow">


<div class="card-header bg-primary text-white">


<h3 class="mb-0">

<i class="bi bi-plus-circle"></i>

Create Assignment

</h3>


</div>



<div class="card-body">



<?php if(!empty($error)): ?>


<div class="alert alert-danger">

<?php echo $error; ?>

</div>


<?php endif; ?>



<form method="POST" enctype="multipart/form-data">


<div class="mb-3">


<label class="form-label fw-bold">

Select Course

</label>



<select
name="course_id"
class="form-select <?php echo (!empty($course_error)) ? 'is-invalid' : ''; ?>">


<option value="">

Choose Course

</option>



<?php while($course=mysqli_fetch_assoc($courses)): ?>


<option
value="<?php echo $course["id"]; ?>"
<?php echo ($course_id==$course["id"]) ? "selected" : ""; ?>>


<?php echo htmlspecialchars($course["title"]); ?>


</option>



<?php endwhile; ?>


</select>



<?php if(!empty($course_error)): ?>


<div class="invalid-feedback">

<?php echo $course_error; ?>

</div>


<?php endif; ?>


</div>





<div class="mb-3">


<label class="form-label fw-bold">

Assignment Title

</label>



<input
type="text"
name="title"
maxlength="150"
value="<?php echo htmlspecialchars($title); ?>"
class="form-control <?php echo (!empty($title_error)) ? 'is-invalid' : ''; ?>">



<?php if(!empty($title_error)): ?>


<div class="invalid-feedback">

<?php echo $title_error; ?>

</div>


<?php endif; ?>


</div>





<div class="mb-3">


<label class="form-label fw-bold">

Description

</label>



<textarea
name="description"
rows="5"
class="form-control"
placeholder="Enter assignment instructions"><?php echo htmlspecialchars($description); ?></textarea>


</div>





<div class="mb-3">


<label class="form-label fw-bold">

Submission Type

</label>



<select
name="submission_type"
class="form-select">


<option value="individual"
<?php echo ($submission_type=="individual") ? "selected" : ""; ?>>

Individual Submission

</option>


<option value="group"
<?php echo ($submission_type=="group") ? "selected" : ""; ?>>

Group Submission

</option>


</select>


</div>




<div class="mb-3">

<label class="form-label fw-bold">

Assignment File

</label>

<input
type="file"
name="assignment_file"
class="form-control">

</div> 

<div class="mb-4">


<label class="form-label fw-bold">

Due Date

</label>



<input
type="datetime-local"
name="due_date"
value="<?php echo htmlspecialchars($due_date); ?>"
class="form-control">


</div>





<div class="d-flex justify-content-between">


<a
href="index.php"
class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>

Back


</a>



<button
type="submit"
class="btn btn-primary">


<i class="bi bi-check-circle"></i>

Create Assignment


</button>


</div>



</form>


</div>


</div>


</div>


</div>


</div>



<?php include "../../includes/footer.php"; ?>