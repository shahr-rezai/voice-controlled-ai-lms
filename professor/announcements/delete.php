<?php
// ============================================
// Professor - Delete Announcement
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


// Verify ownership

$sql = "SELECT announcements.id
        FROM announcements
        INNER JOIN courses
            ON announcements.course_id = courses.id
        WHERE announcements.id = ?
        AND courses.professor_id = ?";


$stmt = mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $announcement_id,
    $professor_id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);



if(mysqli_num_rows($result)==0){

    mysqli_stmt_close($stmt);

    $_SESSION["error"] = "Announcement not found.";

    header("Location:index.php");
    exit();

}


mysqli_stmt_close($stmt);



// Delete Announcement

$sql = "DELETE FROM announcements
        WHERE id=?";


$stmt = mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $announcement_id
);



if(mysqli_stmt_execute($stmt)){


    $_SESSION["success"] =
    "Announcement deleted successfully.";


}else{


    $_SESSION["error"] =
    "Unable to delete announcement.";


}



mysqli_stmt_close($stmt);


header("Location:index.php");

exit();

?>