<?php
// ============================================
// Professor - Edit Course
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

// Check Course ID
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$course_id = (int)$_GET["id"];
$professor_id = $_SESSION["user_id"];

$title = "";
$description = "";

$title_error = "";
$description_error = "";
$error = "";

// Load Course
$sql = "SELECT * FROM courses
        WHERE id = ?
        AND professor_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $course_id,
    $professor_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {

    mysqli_stmt_close($stmt);

    header("Location: index.php");
    exit();
}

$course = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

$title = $course["title"];
$description = $course["description"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);

    if (empty($title)) {

        $title_error = "Course title is required.";

    } elseif (strlen($title) < 3) {

        $title_error = "Course title must be at least 3 characters.";

    } elseif (strlen($title) > 150) {

        $title_error = "Course title cannot exceed 150 characters.";

    }

    if (strlen($description) > 5000) {

        $description_error = "Description is too long.";

    }

    if (
        empty($title_error) &&
        empty($description_error)
    ) {

        $sql = "UPDATE courses
                SET
                    title=?,
                    description=?
                WHERE
                    id=?
                AND
                    professor_id=?";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ssii",
                $title,
                $description,
                $course_id,
                $professor_id
            );

            if (mysqli_stmt_execute($stmt)) {

                $_SESSION["success"] = "Course updated successfully.";

                mysqli_stmt_close($stmt);

                header("Location: index.php");

                exit();

            } else {

                $error = "Unable to update course.";

            }

            mysqli_stmt_close($stmt);

        }

    }

}

include "../../includes/header.php";
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                <div class="card-header bg-warning">

                    <h3 class="mb-0">

                        <i class="bi bi-pencil-square"></i>

                        Edit Course

                    </h3>

                </div>

                <div class="card-body">

                    <?php if (!empty($error)): ?>

                        <div class="alert alert-danger">

                            <?php echo $error; ?>

                        </div>

                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Course Title

                            </label>

                            <input
                                type="text"
                                name="title"
                                maxlength="150"
                                value="<?php echo htmlspecialchars($title); ?>"
                                class="form-control <?php echo (!empty($title_error)) ? 'is-invalid' : ''; ?>">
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
                                class="form-control <?php echo (!empty($description_error)) ? 'is-invalid' : ''; ?>"><?php echo htmlspecialchars($description); ?></textarea>

                            <?php if (!empty($description_error)): ?>

                                <div class="invalid-feedback">

                                    <?php echo $description_error; ?>

                                </div>

                            <?php endif; ?>

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-bold">

                                Join Code

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?php echo htmlspecialchars($course['join_code']); ?>"
                                readonly>

                            <div class="form-text">

                                The join code cannot be changed.

                            </div>

                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="index.php" class="btn btn-secondary">

                                <i class="bi bi-arrow-left"></i>

                                Back

                            </a>

                            <button
                                type="submit"
                                class="btn btn-warning">

                                <i class="bi bi-check-circle"></i>

                                Update Course

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "../../includes/footer.php"; ?>