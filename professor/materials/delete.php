<?php
// ============================================
// Professor - Delete Material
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

$material_id = (int)$_GET["id"];
$professor_id = $_SESSION["user_id"];

// Get material and verify ownership
$sql = "SELECT
            materials.filepath
        FROM materials
        INNER JOIN courses
            ON materials.course_id = courses.id
        WHERE materials.id = ?
        AND courses.professor_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $material_id,
    $professor_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {

    mysqli_stmt_close($stmt);

    $_SESSION["error"] = "Material not found.";

    header("Location: index.php");
    exit();

}

$material = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Delete database record
$sql = "DELETE FROM materials
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $material_id
);

if (mysqli_stmt_execute($stmt)) {

    $file = "../../" . $material["filepath"];

    if (file_exists($file)) {
        unlink($file);
    }

    $_SESSION["success"] = "Material deleted successfully.";

} else {

    $_SESSION["error"] = "Unable to delete material.";

}

mysqli_stmt_close($stmt);

header("Location: index.php");
exit();