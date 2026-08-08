<?php
// ============================================
// Professor - Delete Assignment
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


$assignment_id = (int)$_GET["id"];
$professor_id = $_SESSION["user_id"];


// Verify ownership

$sql = "SELECT assignments.id
        FROM assignments
        INNER JOIN courses
            ON assignments.course_id = courses.id
        WHERE assignments.id = ?
        AND courses.professor_id = ?";


$stmt = mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $assignment_id,
    $professor_id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);



if(mysqli_num_rows($result)==0){

    mysqli_stmt_close($stmt);

    $_SESSION["error"] = "Assignment not found.";

    header("Location:index.php");
    exit();

}


mysqli_stmt_close($stmt);



// Delete Assignment

$sql="DELETE FROM assignments
      WHERE id=?";


$stmt=mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $assignment_id
);



if(mysqli_stmt_execute($stmt)){


    $_SESSION["success"] =
    "Assignment deleted successfully.";


}else{


    $_SESSION["error"] =
    "Unable to delete assignment.";

}



mysqli_stmt_close($stmt);


header("Location:index.php");

exit();

?>