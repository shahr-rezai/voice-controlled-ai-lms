<?php
// ============================================
// Professor - Delete Course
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

$course_id = (int) $_GET["id"];
$professor_id = $_SESSION["user_id"];

// Verify ownership
$sql = "SELECT id
        FROM courses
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

mysqli_stmt_close($stmt);

// Delete Course
$sql = "DELETE FROM courses
        WHERE id = ?
        AND professor_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $course_id,
    $professor_id
);

if (mysqli_stmt_execute($stmt)) {

    $_SESSION["success"] = "Course deleted successfully.";

} else {

    $_SESSION["error"] = "Unable to delete course.";

}

mysqli_stmt_close($stmt);

header("Location: index.php");
exit();