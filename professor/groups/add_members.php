<?php
// ============================================
// Professor - Add Students to Group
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


$professor_id = $_SESSION["user_id"];



if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {

    header("Location:index.php");
    exit();

}


$group_id = (int)$_GET["id"];




// ============================================
// Get Group Information
// ============================================

$sql = "
SELECT
    student_groups.id,
    student_groups.name,
    student_groups.course_id,
    courses.title AS course_title

FROM student_groups

INNER JOIN courses
ON student_groups.course_id = courses.id

WHERE student_groups.id = ?

AND courses.professor_id = ?
";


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

    header("Location:index.php");
    exit();

}



$group = mysqli_fetch_assoc($result);


mysqli_stmt_close($stmt);





// ============================================
// Add Students
// ============================================


if($_SERVER["REQUEST_METHOD"]=="POST"){


    if(isset($_POST["students"])){


        foreach($_POST["students"] as $student_id){


            $student_id = (int)$student_id;



            // Check if student already exists in ANY group in this course

            $check = mysqli_prepare(
                $conn,
                "
                SELECT id
                FROM group_members
                WHERE course_id=?
                AND student_id=?
                "
            );



            mysqli_stmt_bind_param(
                $check,
                "ii",
                $group["course_id"],
                $student_id
            );



            mysqli_stmt_execute($check);



            $exists = mysqli_stmt_get_result($check);



            if(mysqli_num_rows($exists)==0){



                // Insert student with course_id

                $insert = mysqli_prepare(
                    $conn,
                    "
                    INSERT INTO group_members
                    (
                        group_id,
                        course_id,
                        student_id
                    )

                    VALUES
                    (
                        ?,
                        ?,
                        ?
                    )
                    "
                );



                mysqli_stmt_bind_param(
                    $insert,
                    "iii",
                    $group_id,
                    $group["course_id"],
                    $student_id
                );



                mysqli_stmt_execute($insert);



                mysqli_stmt_close($insert);


            }



            mysqli_stmt_close($check);



        }



        $_SESSION["success"] =
        "Students added successfully.";



        header(
            "Location:view.php?id=".$group_id
        );

        exit();


    }

}





// ============================================
// Load Available Students
// ============================================


$sql = "
SELECT

users.id,
users.name,
users.email

FROM enrollments


INNER JOIN users

ON enrollments.student_id = users.id


WHERE enrollments.course_id = ?

AND users.role='student'


AND users.id NOT IN

(

    SELECT student_id

    FROM group_members

    WHERE course_id = ?

)


ORDER BY users.name
";



$stmt = mysqli_prepare($conn,$sql);



mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $group["course_id"],
    $group["course_id"]
);



mysqli_stmt_execute($stmt);



$students = mysqli_stmt_get_result($stmt);



include "../../includes/header.php";

?>



<div class="container py-5">



<div class="d-flex justify-content-between align-items-center mb-4">


<div>


<h2>

<i class="bi bi-person-plus"></i>

Add Students

</h2>



<p class="text-muted">

Group:

<?php echo htmlspecialchars($group["name"]); ?>


<br>


Course:

<?php echo htmlspecialchars($group["course_title"]); ?>


</p>


</div>



<a href="view.php?id=<?php echo $group_id; ?>"
class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>

Back


</a>



</div>





<form method="POST">



<div class="card shadow-sm">



<div class="card-body p-0">



<table class="table table-hover mb-0">



<thead class="table-dark">


<tr>


<th width="70">

Select

</th>


<th>

Name

</th>


<th>

Email

</th>


</tr>


</thead>




<tbody>



<?php if(mysqli_num_rows($students)>0): ?>



<?php while($student=mysqli_fetch_assoc($students)): ?>



<tr>



<td class="text-center">


<input

type="checkbox"

name="students[]"

value="<?php echo $student["id"]; ?>"

>


</td>



<td>

<?php echo htmlspecialchars($student["name"]); ?>

</td>



<td>

<?php echo htmlspecialchars($student["email"]); ?>

</td>



</tr>



<?php endwhile; ?>




<?php else: ?>



<tr>


<td colspan="3" class="text-center py-5">


<i class="bi bi-people display-4 text-secondary"></i>


<h5 class="mt-3">

All enrolled students are already assigned to a group.

</h5>


</td>


</tr>



<?php endif; ?>




</tbody>



</table>



</div>


</div>





<div class="mt-4 d-flex justify-content-end">


<button

type="submit"

class="btn btn-primary">


<i class="bi bi-person-plus"></i>


Add Selected Students


</button>



</div>




</form>



</div>




<?php include "../../includes/footer.php"; ?>