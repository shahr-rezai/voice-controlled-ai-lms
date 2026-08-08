<?php
// ============================================
// Professor - Edit Announcement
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


$announcement_id = (int)$_GET["id"];

$professor_id = $_SESSION["user_id"];


$course_id = "";

$message = "";


$course_error = "";

$message_error = "";

$error = "";



// Load Courses

$sql = "SELECT id, title
        FROM courses
        WHERE professor_id = ?
        ORDER BY title";


$stmt = mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $professor_id
);


mysqli_stmt_execute($stmt);


$courses = mysqli_stmt_get_result($stmt);


mysqli_stmt_close($stmt);



// Load Announcement

$sql = "SELECT announcements.*
        FROM announcements
        INNER JOIN courses
            ON announcements.course_id = courses.id
        WHERE announcements.id = ?
        AND courses.professor_id = ?";


$stmt=mysqli_prepare($conn,$sql);



mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $announcement_id,
    $professor_id
);



mysqli_stmt_execute($stmt);



$result=mysqli_stmt_get_result($stmt);



if(mysqli_num_rows($result)==0){

    header("Location:index.php");

    exit();

}



$announcement=mysqli_fetch_assoc($result);



mysqli_stmt_close($stmt);



$course_id = $announcement["course_id"];

$message = $announcement["message"];





if($_SERVER["REQUEST_METHOD"]=="POST"){


    $course_id = (int)$_POST["course_id"];

    $message = trim($_POST["message"]);




    if($course_id <= 0){

        $course_error = "Please select a course.";

    }



    if(empty($message)){

        $message_error = "Announcement message is required.";

    }





    if(
        empty($course_error) &&
        empty($message_error)
    ){


        $sql="UPDATE announcements
              SET
                course_id=?,
                message=?
              WHERE id=?";



        $stmt=mysqli_prepare($conn,$sql);



        mysqli_stmt_bind_param(
            $stmt,
            "isi",
            $course_id,
            $message,
            $announcement_id
        );



        if(mysqli_stmt_execute($stmt)){


            $_SESSION["success"] =
            "Announcement updated successfully.";



            mysqli_stmt_close($stmt);



            header("Location:index.php");

            exit();



        }else{


            $error="Unable to update announcement.";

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


<div class="card-header bg-warning">


<h3 class="mb-0">


<i class="bi bi-pencil-square"></i>


Edit Announcement


</h3>


</div>


<div class="card-body">


<?php if(!empty($error)): ?>


<div class="alert alert-danger">

<?php echo $error; ?>

</div>


<?php endif; ?>


<form method="POST">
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




                    <div class="mb-4">


                        <label class="form-label fw-bold">

                            Announcement Message

                        </label>



                        <textarea
                            name="message"
                            rows="6"
                            class="form-control <?php echo (!empty($message_error)) ? 'is-invalid' : ''; ?>"><?php echo htmlspecialchars($message); ?></textarea>




                        <?php if(!empty($message_error)): ?>


                            <div class="invalid-feedback">


                                <?php echo $message_error; ?>


                            </div>


                        <?php endif; ?>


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
                            class="btn btn-warning">


                            <i class="bi bi-check-circle"></i>


                            Update Announcement


                        </button>


                    </div>



                </form>



            </div>


        </div>


    </div>


</div>


</div>



<?php include "../../includes/footer.php"; ?>