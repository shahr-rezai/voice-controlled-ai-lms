<?php
// ============================================
// Professor - Edit Assignment
// ============================================

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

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

$title = "";
$description = "";
$course_id = "";
$due_date = "";
$submission_type = "individual";

$title_error = "";
$course_error = "";
$error = "";

// ============================================
// Load Courses
// ============================================

$sql = "SELECT id, title
        FROM courses
        WHERE professor_id = ?
        ORDER BY title";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die(mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $professor_id);
mysqli_stmt_execute($stmt);
$courses = mysqli_stmt_get_result($stmt);

// ============================================
// Load Assignment
// ============================================

$sql = "SELECT assignments.*
        FROM assignments
        INNER JOIN courses
            ON assignments.course_id = courses.id
        WHERE assignments.id = ?
        AND courses.professor_id = ?";

$stmt2 = mysqli_prepare($conn, $sql);

if (!$stmt2) {
    die(mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt2,
    "ii",
    $assignment_id,
    $professor_id
);

mysqli_stmt_execute($stmt2);
$result = mysqli_stmt_get_result($stmt2);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit();
}

$assignment = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt2);

$title = $assignment["title"];
$description = $assignment["description"];
$course_id = $assignment["course_id"];
$due_date = $assignment["due_date"];
$submission_type = !empty($assignment["submission_type"])
    ? $assignment["submission_type"]
    : "individual";

// ============================================
// Update Assignment
// ============================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $course_id = (int)$_POST["course_id"];
    $due_date = $_POST["due_date"];
    $submission_type = $_POST["submission_type"];

    if (empty($title)) {
        $title_error = "Assignment title is required.";
    }

    if ($course_id <= 0) {
        $course_error = "Please select a course.";
    }

    if (empty($title_error) && empty($course_error)) {

        $sql = "UPDATE assignments
                SET
                    course_id = ?,
                    title = ?,
                    description = ?,
                    due_date = ?,
                    submission_type = ?
                WHERE id = ?";

        $stmt3 = mysqli_prepare($conn, $sql);

        if (!$stmt3) {
            die(mysqli_error($conn));
        }

        mysqli_stmt_bind_param(
            $stmt3,
            "issssi",
            $course_id,
            $title,
            $description,
            $due_date,
            $submission_type,
            $assignment_id
        );

        if (mysqli_stmt_execute($stmt3)) {

            $_SESSION["success"] = "Assignment updated successfully.";

            mysqli_stmt_close($stmt3);
            header("Location: index.php");
            exit();

        } else {

            $error = "Unable to update assignment: " . mysqli_error($conn);

        }

        mysqli_stmt_close($stmt3);
    }
}

include "../../includes/header.php";
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="mb-0">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit assignment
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
                            <label class="form-label fw-bold">Select course</label>
                            <select name="course_id" class="form-select <?php echo !empty($course_error) ? 'is-invalid' : ''; ?>">
                                <option value="">Choose course</option>

                                <?php while($course = mysqli_fetch_assoc($courses)): ?>
                                    <option value="<?php echo $course['id']; ?>"
                                        <?php echo ($course_id == $course['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($course['title']); ?>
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
                            <label class="form-label fw-bold">Assignment title</label>
                            <input type="text"
                                   name="title"
                                   maxlength="150"
                                   value="<?php echo htmlspecialchars($title); ?>"
                                   class="form-control <?php echo !empty($title_error) ? 'is-invalid' : ''; ?>">

                            <?php if(!empty($title_error)): ?>
                                <div class="invalid-feedback">
                                    <?php echo $title_error; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description"
                                      rows="5"
                                      class="form-control"><?php echo htmlspecialchars($description); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Submission type</label>
                            <select name="submission_type" class="form-select">
                                <option value="individual" <?php echo ($submission_type == 'individual') ? 'selected' : ''; ?>>
                                    Individual submission
                                </option>
                                <option value="group" <?php echo ($submission_type == 'group') ? 'selected' : ''; ?>>
                                    Group submission
                                </option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Due date</label>
                            <input type="datetime-local"
                                   name="due_date"
                                   value="<?php echo !empty($due_date) ? date('Y-m-d\TH:i', strtotime($due_date)) : ''; ?>"
                                   class="form-control">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>
                                Back
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>
                                Update assignment
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php
mysqli_stmt_close($stmt);
include "../../includes/footer.php";
?>