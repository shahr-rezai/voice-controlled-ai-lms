<?php
// ============================================
// Professor - Grade Submission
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

$submission_id = (int)$_GET["id"];
$professor_id = $_SESSION["user_id"];

$grade = "";
$feedback = "";
$error = "";

// ============================================
// Get submission information
// ============================================

$sql = "SELECT
            submissions.*,
            assignments.title AS assignment_title,
            assignments.submission_type,
            courses.title AS course_title,
            users.name AS student_name,
            student_groups.id AS group_id,
            student_groups.name AS group_name
        FROM submissions
        INNER JOIN assignments
            ON submissions.assignment_id = assignments.id
        INNER JOIN courses
            ON assignments.course_id = courses.id
        LEFT JOIN users
            ON submissions.student_id = users.id
        LEFT JOIN student_groups
            ON submissions.group_id = student_groups.id
        WHERE submissions.id = ?
        AND courses.professor_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $submission_id, $professor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit();
}

$submission = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

$grade = $submission["grade"];
$feedback = $submission["feedback"] ?? "";


// ============================================
// Load uploaded files
// ============================================

$uploaded_files = [];

$sql = "SELECT filepath
        FROM submission_files
        WHERE submission_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $submission_id);
mysqli_stmt_execute($stmt);
$files_result = mysqli_stmt_get_result($stmt);

while ($file = mysqli_fetch_assoc($files_result)) {
    $uploaded_files[] = $file["filepath"];
}

mysqli_stmt_close($stmt);


// ============================================
// Load group members
// ============================================

$group_members = [];

if ($submission["submission_type"] == "group") {

    $sql = "SELECT users.name
            FROM group_members
            INNER JOIN users
                ON group_members.student_id = users.id
            WHERE group_members.group_id = ?
            ORDER BY users.name";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $submission["group_id"]);
    mysqli_stmt_execute($stmt);
    $members_result = mysqli_stmt_get_result($stmt);

    while ($member = mysqli_fetch_assoc($members_result)) {
        $group_members[] = $member["name"];
    }

    mysqli_stmt_close($stmt);
}


// ============================================
// Save grade and feedback
// ============================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $grade = trim($_POST["grade"]);
    $feedback = trim($_POST["feedback"]);

    if ($grade === "" || !is_numeric($grade)) {

        $error = "Please enter a valid grade.";

    } elseif ($grade < 0 || $grade > 100) {

        $error = "Grade must be between 0 and 100.";

    } else {

        $sql = "UPDATE submissions
                SET grade = ?, feedback = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "dsi",
            $grade,
            $feedback,
            $submission_id
        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION["success"] = "Grade and feedback updated successfully.";

            mysqli_stmt_close($stmt);

            header("Location: index.php");
            exit();

        } else {

            $error = "Unable to save grade and feedback.";

        }

        mysqli_stmt_close($stmt);

    }

}

include "../../includes/header.php";
?>

<main id="main-content">

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card">

                <div class="card-header">

                    <h3 class="mb-0">
                        <i class="bi bi-pencil-square me-2"></i>
                        Grade submission
                    </h3>

                </div>


                <div class="card-body">


                    <?php if (!empty($error)): ?>

                        <div class="alert alert-danger">
                            <?php echo $error; ?>
                        </div>

                    <?php endif; ?>


                    <div class="mb-4">


                        <p>

                            <?php if ($submission["submission_type"] == "group"): ?>

                                <strong>Group:</strong>

                                <i class="bi bi-people me-1"></i>

                                <?php echo htmlspecialchars($submission["group_name"]); ?>


                            <?php else: ?>

                                <strong>Submitted by:</strong>

                                <i class="bi bi-person me-1"></i>

                                <?php echo htmlspecialchars($submission["student_name"]); ?>


                            <?php endif; ?>

                        </p>



                        <?php if ($submission["submission_type"] == "group"): ?>


                            <div class="mb-3">


                                <strong>Group members:</strong>


                                <ul class="mt-2 mb-0">


                                    <?php foreach($group_members as $member): ?>

                                        <li>
                                            <?php echo htmlspecialchars($member); ?>
                                        </li>

                                    <?php endforeach; ?>


                                </ul>


                            </div>


                            <div class="alert alert-info">

                                <i class="bi bi-info-circle me-2"></i>

                                This grade and feedback will be applied to all members of this group.

                            </div>


                        <?php endif; ?>



                        <p>

                            <strong>Submission type:</strong>


                            <?php if ($submission["submission_type"] == "group"): ?>

                                <span class="badge" style="background:#CAF0F8;color:#023E8A;">
                                    Group submission
                                </span>


                            <?php else: ?>

                                <span class="badge" style="background:#0096C7;color:#FFFFFF;">
                                    Individual submission
                                </span>


                            <?php endif; ?>


                        </p>



                        <p>
                            <strong>Assignment:</strong>

                            <?php echo htmlspecialchars($submission["assignment_title"]); ?>

                        </p>


                        <p>
                            <strong>Course:</strong>

                            <?php echo htmlspecialchars($submission["course_title"]); ?>

                        </p>


                        <p>
                            <strong>Submitted:</strong>

                            <?php echo date("d M Y h:i A", strtotime($submission["submitted_at"])); ?>

                        </p>



                        <div class="mt-3">


                            <strong>Submitted files:</strong>


                            <ul class="list-group mt-2">


                                <?php if (count($uploaded_files) > 0): ?>


                                    <?php foreach ($uploaded_files as $file): ?>


                                        <li class="list-group-item d-flex justify-content-between align-items-center">


                                            <span>

                                                <i class="bi bi-file-earmark me-2"></i>

                                                <?php echo htmlspecialchars(basename($file)); ?>

                                            </span>



                                            <a href="../../uploads/<?php echo htmlspecialchars($file); ?>"
                                               target="_blank"
                                               class="btn btn-sm btn-outline-primary">

                                                View

                                            </a>


                                        </li>


                                    <?php endforeach; ?>


                                <?php else: ?>


                                    <li class="list-group-item text-muted">

                                        No files found.

                                    </li>


                                <?php endif; ?>


                            </ul>


                        </div>


                    </div>



                    <hr>



                    <form method="POST">


                        <div class="mb-4">


                            <label class="form-label fw-bold">

                                Grade (0-100)

                            </label>


                            <input
                                type="number"
                                name="grade"
                                min="0"
                                max="100"
                                step="0.01"
                                value="<?php echo htmlspecialchars($grade); ?>"
                                class="form-control"
                                required>


                        </div>



                        <div class="mb-4">


                            <label class="form-label fw-bold">


                                Feedback


                                <?php if ($submission["submission_type"] == "group"): ?>

                                    for the group

                                <?php else: ?>

                                    for the student

                                <?php endif; ?>


                            </label>



                            <textarea
                                name="feedback"
                                rows="6"
                                class="form-control"
                                placeholder="Write detailed feedback..."><?php echo htmlspecialchars($feedback); ?></textarea>


                        </div>



                        <div class="d-flex justify-content-between">


                            <a href="index.php" class="btn btn-secondary">

                                <i class="bi bi-arrow-left me-1"></i>

                                Back

                            </a>



                            <button type="submit" class="btn btn-primary">

                                <i class="bi bi-check-circle me-1"></i>

                                Save grade & feedback

                            </button>


                        </div>


                    </form>


                </div>


            </div>


        </div>


    </div>


</div>


</main>


<?php include "../../includes/footer.php"; ?>