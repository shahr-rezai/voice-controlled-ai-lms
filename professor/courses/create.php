<?php
// ============================================
// Professor - Create Course
// ============================================

session_start();

// User must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

require_once "../../config.php";

// Allow only professors
if ($_SESSION['role'] != "professor") {
    header("Location: ../../index.php");
    exit();
}

// Variables
$title = "";
$description = "";

$title_error = "";
$description_error = "";
$error = "";
$success = "";

/*
|--------------------------------------------------------------------------
| Function: Generate Random Join Code
|--------------------------------------------------------------------------
*/
function generateJoinCode($length = 8)
{
    $characters = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
    $code = "";

    for ($i = 0; $i < $length; $i++) {
        $code .= $characters[random_int(0, strlen($characters) - 1)];
    }

    return $code;
}

/*
|--------------------------------------------------------------------------
| Function: Ensure Join Code is Unique
|--------------------------------------------------------------------------
*/
function getUniqueJoinCode($conn)
{
    do {

        $code = generateJoinCode();

        $sql = "SELECT id FROM courses WHERE join_code=?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "s", $code);

        mysqli_stmt_execute($stmt);

        mysqli_stmt_store_result($stmt);

        $exists = mysqli_stmt_num_rows($stmt);

        mysqli_stmt_close($stmt);

    } while ($exists > 0);

    return $code;
}

/*
|--------------------------------------------------------------------------
| Handle Form Submission
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get values
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);

    // Validate Title
    if (empty($title)) {

        $title_error = "Course title is required.";

    } elseif (strlen($title) < 3) {

        $title_error = "Course title must contain at least 3 characters.";

    } elseif (strlen($title) > 150) {

        $title_error = "Course title cannot exceed 150 characters.";

    }

    // Validate Description
    if (strlen($description) > 5000) {

        $description_error = "Description is too long.";

    }

    // If validation passes
    if (
        empty($title_error) &&
        empty($description_error)
    ) {

        // Generate unique join code
        $join_code = getUniqueJoinCode($conn);

        // Professor ID
        $professor_id = $_SESSION["user_id"];

        // Insert Course
        $sql = "INSERT INTO courses
                (
                    professor_id,
                    title,
                    description,
                    join_code
                )
                VALUES
                (
                    ?,
                    ?,
                    ?,
                    ?
                )";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "isss",
                $professor_id,
                $title,
                $description,
                $join_code
            );

            if (mysqli_stmt_execute($stmt)) {

                $_SESSION["success"] = "Course created successfully.";

                mysqli_stmt_close($stmt);

                header("Location: index.php");

                exit();

            } else {

                $error = "Something went wrong while creating the course.";

            }

            mysqli_stmt_close($stmt);

        } else {

            $error = "Database error.";

        }

    }

}

include "../../includes/header.php";
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white">

                    <h3 class="mb-0">
                        <i class="bi bi-plus-circle"></i>
                        Create New Course
                    </h3>

                </div>

                <div class="card-body">

                    <?php if(!empty($error)): ?>

                        <div class="alert alert-danger">

                            <?php echo $error; ?>

                        </div>

                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-4">

                            <label class="form-label fw-bold">

                                Course Title

                            </label>

                            <input
                                type="text"
                                name="title"
                                class="form-control <?php echo (!empty($title_error)) ? 'is-invalid' : ''; ?>"
                                value="<?php echo htmlspecialchars($title); ?>"
                                maxlength="150"
                                placeholder="Enter course title">
                                                            <?php if (!empty($title_error)): ?>

                                <div class="invalid-feedback">
                                    <?php echo $title_error; ?>
                                </div>

                            <?php endif; ?>

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-bold">
                                Course Description
                            </label>

                            <textarea
                                name="description"
                                rows="6"
                                class="form-control <?php echo (!empty($description_error)) ? 'is-invalid' : ''; ?>"
                                placeholder="Enter course description (optional)"><?php echo htmlspecialchars($description); ?></textarea>

                            <?php if (!empty($description_error)): ?>

                                <div class="invalid-feedback">
                                    <?php echo $description_error; ?>
                                </div>

                            <?php endif; ?>

                            <div class="form-text">
                                Students will see this description after joining the course.
                            </div>

                        </div>

                        <div class="alert alert-info">

                            <i class="bi bi-info-circle-fill me-2"></i>

                            An <strong>8-character Join Code</strong> will be generated automatically
                            after the course is created.

                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="index.php" class="btn btn-secondary">

                                <i class="bi bi-arrow-left"></i>
                                Back

                            </a>

                            <button
                                type="submit"
                                class="btn btn-primary">

                                <i class="bi bi-check-circle"></i>
                                Create Course

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "../../includes/footer.php"; ?>