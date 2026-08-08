<?php
// ============================================
// Professor - Delete Student Group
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


$group_id = (int)$_GET["id"];

$professor_id = $_SESSION["user_id"];


// Verify group ownership

$sql = "SELECT student_groups.id
        FROM student_groups
        INNER JOIN courses
            ON student_groups.course_id = courses.id
        WHERE student_groups.id = ?
        AND courses.professor_id = ?";


$stmt = mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $group_id,
    $professor_id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);



if(mysqli_num_rows($result)==0){

    mysqli_stmt_close($stmt);

    $_SESSION["error"] = "Group not found.";

    header("Location:index.php");

    exit();

}


mysqli_stmt_close($stmt);



// Delete group

$sql = "DELETE FROM student_groups
        WHERE id=?";


$stmt = mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $group_id
);



if(mysqli_stmt_execute($stmt)){


    $_SESSION["success"] =
    "Group deleted successfully.";


}else{


    $_SESSION["error"] =
    "Unable to delete group.";

}



mysqli_stmt_close($stmt);


header("Location:index.php");

exit();

?>