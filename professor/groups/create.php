<?php
// ============================================
// Professor - Create Student Group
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

$name = "";
$course_id = "";

$name_error = "";
$course_error = "";
$error = "";


// Load Professor Courses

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



if($_SERVER["REQUEST_METHOD"]=="POST"){


    $name = trim($_POST["name"]);

    $course_id = (int)$_POST["course_id"];



    if(empty($name)){

        $name_error = "Group name is required.";

    }


    if($course_id <= 0){

        $course_error = "Please select a course.";

    }



    if(
        empty($name_error) &&
        empty($course_error)
    ){


        // Verify course belongs to professor

        $sql = "SELECT id
                FROM courses
                WHERE id=?
                AND professor_id=?";


        $stmt=mysqli_prepare($conn,$sql);


        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $course_id,
            $professor_id
        );


        mysqli_stmt_execute($stmt);


        $check=mysqli_stmt_get_result($stmt);



        if(mysqli_num_rows($check)==0){


            $error="Invalid course selected.";


        }else{


            $sql="INSERT INTO student_groups
                  (
                    course_id,
                    name
                  )
                  VALUES
                  (
                    ?,
                    ?
                  )";



            $stmt=mysqli_prepare($conn,$sql);



            mysqli_stmt_bind_param(
                $stmt,
                "is",
                $course_id,
                $name
            );



            if(mysqli_stmt_execute($stmt)){


                $_SESSION["success"] =
                "Group created successfully.";



                mysqli_stmt_close($stmt);



                header("Location:index.php");

                exit();



            }else{


                $error="Unable to create group.";

            }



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


<i class="bi bi-people"></i>


Create Student Group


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

                            Group Name

                        </label>



                        <input
                            type="text"
                            name="name"
                            maxlength="100"
                            value="<?php echo htmlspecialchars($name); ?>"
                            class="form-control <?php echo (!empty($name_error)) ? 'is-invalid' : ''; ?>"
                            placeholder="Example: Group A">


                        <?php if(!empty($name_error)): ?>


                            <div class="invalid-feedback">


                                <?php echo $name_error; ?>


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
                            class="btn btn-primary">


                            <i class="bi bi-check-circle"></i>


                            Create Group


                        </button>


                    </div>


                </form>


            </div>


        </div>


    </div>


</div>


</div>



<?php include "../../includes/footer.php"; ?>