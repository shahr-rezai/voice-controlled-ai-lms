<?php
// ============================================
// Student - Submit Assignment
// Voice Assistant Enabled
// ============================================

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../login.php");
    exit();
}

require_once "../../config.php";

if ($_SESSION["role"] != "student") {
    header("Location: ../../index.php");
    exit();
}

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$assignment_id = (int) $_GET["id"];
$student_id = $_SESSION["user_id"];

$error = "";
$deadline_passed = false;
$group_id = NULL;

// ============================================
// Load Assignment
// ============================================

$sql = "
SELECT
    assignments.*,
    courses.title AS course_title
FROM assignments
INNER JOIN courses
    ON assignments.course_id = courses.id
INNER JOIN enrollments
    ON courses.id = enrollments.course_id
WHERE assignments.id = ?
AND enrollments.student_id = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $assignment_id,
    $student_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit();
}

$assignment = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// ============================================
// Deadline Check
// ============================================

if (!empty($assignment["due_date"])) {
    if (time() > strtotime($assignment["due_date"])) {
        $deadline_passed = true;
    }
}

// ============================================
// Find Group
// ============================================

if ($assignment["submission_type"] == "group") {

    $sql = "
        SELECT gm.group_id
        FROM group_members gm
        INNER JOIN student_groups sg
            ON gm.group_id = sg.id
        WHERE gm.student_id = ?
        AND sg.course_id = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $student_id,
        $assignment["course_id"]
    );

    mysqli_stmt_execute($stmt);

    $group_result = mysqli_stmt_get_result($stmt);

    if ($group = mysqli_fetch_assoc($group_result)) {
        $group_id = $group["group_id"];
    } else {
        $error = "You are not assigned to any group.";
    }

    mysqli_stmt_close($stmt);
}

// ============================================
// Check Existing Submission
// ============================================

$submission_exists = false;

if (empty($error)) {

    if ($assignment["submission_type"] == "group") {

        $sql = "
            SELECT id
            FROM submissions
            WHERE assignment_id = ?
            AND group_id = ?
        ";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $assignment_id,
            $group_id
        );

    } else {

        $sql = "
            SELECT id
            FROM submissions
            WHERE assignment_id = ?
            AND student_id = ?
        ";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $assignment_id,
            $student_id
        );

    }

    mysqli_stmt_execute($stmt);

    $check = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($check) > 0) {
        $submission_exists = true;
    }

    mysqli_stmt_close($stmt);
}

// ============================================
// Submit Assignment
// ============================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if ($deadline_passed) {

        $error = "The submission deadline has passed. You cannot submit this assignment.";

    } elseif ($submission_exists) {

        $error = "You have already submitted this assignment.";

    } elseif (empty($error)) {

        if (!isset($_FILES["files"]) || empty($_FILES["files"]["name"][0])) {

            $error = "Please select at least one file.";

        } else {

            $submission_status = "Submitted";

            if ($assignment["submission_type"] == "group") {

                $sql = "
                INSERT INTO submissions
                (
                    assignment_id,
                    student_id,
                    group_id,
                    filepath,
                    status
                )
                VALUES
                (
                    ?,
                    NULL,
                    ?,
                    '',
                    ?
                )
                ";

                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $stmt,
                    "iis",
                    $assignment_id,
                    $group_id,
                    $submission_status
                );

            } else {

                $sql = "
                INSERT INTO submissions
                (
                    assignment_id,
                    student_id,
                    group_id,
                    filepath,
                    status
                )
                VALUES
                (
                    ?,
                    ?,
                    NULL,
                    '',
                    ?
                )
                ";

                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $stmt,
                    "iis",
                    $assignment_id,
                    $student_id,
                    $submission_status
                );

            }

            if (mysqli_stmt_execute($stmt)) {

                $submission_id = mysqli_insert_id($conn);

                mysqli_stmt_close($stmt);

                $upload_folder = "../../uploads/";

                if (!is_dir($upload_folder)) {
                    mkdir($upload_folder, 0777, true);
                }

                $allowed = [
                    "pdf",
                    "doc",
                    "docx",
                    "ppt",
                    "pptx",
                    "zip"
                ];

                foreach ($_FILES["files"]["tmp_name"] as $index => $tmp_name) {

                    if ($_FILES["files"]["error"][$index] != 0) {
                        continue;
                    }

                    $original_name = $_FILES["files"]["name"][$index];

                    $extension = strtolower(
                        pathinfo(
                            $original_name,
                            PATHINFO_EXTENSION
                        )
                    );

                    if (!in_array($extension, $allowed)) {
                        continue;
                    }

                    $filename =
                        time()
                        . "_"
                        . uniqid()
                        . "_"
                        . basename($original_name);

                    $path = $upload_folder . $filename;

                    if (move_uploaded_file($tmp_name, $path)) {

                        $sql = "
                        INSERT INTO submission_files
                        (
                            submission_id,
                            filepath
                        )
                        VALUES
                        (
                            ?,
                            ?
                        )
                        ";

                        $file_stmt = mysqli_prepare($conn, $sql);

                        mysqli_stmt_bind_param(
                            $file_stmt,
                            "is",
                            $submission_id,
                            $filename
                        );

                        mysqli_stmt_execute($file_stmt);

                        mysqli_stmt_close($file_stmt);

                    }
                }

                $_SESSION["success"] = "Assignment submitted successfully.";

                header(
                    "Location:view.php?id=" . $assignment_id
                );

                exit();

            } else {

                $error = "Submission failed.";

            }
        }
    }
}

include "../../includes/header.php";
?>

<div
    class="container py-4"
    id="assignment-submit-page"
    data-page="assignment-submit"
>

    <div class="card shadow-sm">

        <div class="card-body">

            <h3>
                <i class="bi bi-upload"></i>
                Submit Assignment
            </h3>

            <hr>

            <?php if ($error): ?>
                <div class="alert alert-danger" aria-live="polite">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <div
                id="assignment-submit-info"
                data-assignment-title="<?= htmlspecialchars($assignment["title"]) ?>"
                data-course="<?= htmlspecialchars($assignment["course_title"]) ?>"
                data-due-date="<?= htmlspecialchars($assignment["due_date"]) ?>"
                hidden
            ></div>

            <h4><?= htmlspecialchars($assignment["title"]) ?></h4>

            <p>
                <strong>Course:</strong>
                <?= htmlspecialchars($assignment["course_title"]) ?>
            </p>

            <p>
                <strong>Submission Type:</strong>
                <?= ucfirst($assignment["submission_type"]) ?>
            </p>

            <p>
                <strong>Due Date:</strong>
                <?=
                    !empty($assignment["due_date"])
                        ? date(
                            "d M Y h:i A",
                            strtotime($assignment["due_date"])
                        )
                        : "No due date"
                ?>
            </p>

            <?php if ($deadline_passed): ?>

                <div class="alert alert-danger">
                    <strong>Submission Closed</strong>
                    <br>
                    The deadline for this assignment has passed.
                </div>

            <?php else: ?>

                <form
                    method="POST"
                    enctype="multipart/form-data"
                    id="assignment-submit-form"
                >

                    <label
                        class="form-label fw-bold"
                        for="assignment-file-input"
                    >
                        Upload Files
                    </label>

                    <input
                        type="file"
                        name="files[]"
                        id="assignment-file-input"
                        class="form-control"
                        multiple
                        required
                        data-voice-action="assignment-file"
                        aria-label="Choose assignment files"
                    >

                    <br>

                    <button
                        type="submit"
                        id="assignment-submit-button"
                        class="btn btn-primary"
                        data-voice-action="submit-assignment"
                    >
                        <i class="bi bi-upload"></i>
                        Submit Assignment
                    </button>

                </form>

            <?php endif; ?>

            <a
                href="view.php?id=<?= $assignment_id ?>"
                class="btn btn-secondary mt-3"
                data-voice-action="back-assignment"
            >
                Back
            </a>

        </div>

    </div>

</div>

<?php include "../../includes/footer.php"; ?>