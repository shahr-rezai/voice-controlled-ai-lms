<?php
// ============================================
// Professor - Manage Group Members
// ============================================

session_start();

require_once '../../config.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'professor') {

    header('Location: ../../login.php');
    exit();

}


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    header('Location: index.php');
    exit();

}


$group_id = (int)$_GET['id'];
$professor_id = $_SESSION['user_id'];

$error = "";
$success = "";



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

$course_id = $group["course_id"];


mysqli_stmt_close($stmt);




// ============================================
// Add Student
// ============================================

if($_SERVER["REQUEST_METHOD"]=="POST"){


    $student_id = (int)$_POST["student_id"];



    if($student_id <=0){

        $error="Please select a student.";

    }

    else{


        // Check student enrolled in course

        $sql="
        SELECT id
        FROM enrollments
        WHERE student_id=?
        AND course_id=?
        ";


        $stmt=mysqli_prepare($conn,$sql);


        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $student_id,
            $course_id
        );


        mysqli_stmt_execute($stmt);


        $check=mysqli_stmt_get_result($stmt);



        if(mysqli_num_rows($check)==0){


            $error="Student is not enrolled in this course.";


        }

        else{


            mysqli_stmt_close($stmt);



            // Check student already in another group in SAME course

            $sql="
            SELECT group_members.id

            FROM group_members

            WHERE group_members.student_id=?

            AND group_members.course_id=?
            ";



            $stmt=mysqli_prepare($conn,$sql);



            mysqli_stmt_bind_param(
                $stmt,
                "ii",
                $student_id,
                $course_id
            );



            mysqli_stmt_execute($stmt);



            $exists=mysqli_stmt_get_result($stmt);



            if(mysqli_num_rows($exists)>0){


                $error="
                This student is already assigned to a group in this course.
                ";


            }

            else{


                mysqli_stmt_close($stmt);



                // INSERT INCLUDING COURSE ID

                $sql="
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
                ";



                $stmt=mysqli_prepare($conn,$sql);



                mysqli_stmt_bind_param(
                    $stmt,
                    "iii",
                    $group_id,
                    $course_id,
                    $student_id
                );



                if(mysqli_stmt_execute($stmt)){


                    $success="Student added successfully.";


                }
                else{


                    $error="Unable to add student.";

                }


            }


        }


        mysqli_stmt_close($stmt);


    }

}



// ============================================
// Available Students
// ============================================

$sql="
SELECT
    users.id,
    users.name,
    users.email

FROM users

INNER JOIN enrollments

ON users.id = enrollments.student_id


WHERE enrollments.course_id=?

AND users.role='student'


AND users.id NOT IN

(
SELECT student_id
FROM group_members
WHERE course_id=?
)


ORDER BY users.name
";



$stmt=mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $course_id,
    $course_id
);



mysqli_stmt_execute($stmt);


$students=mysqli_stmt_get_result($stmt);




// ============================================
// Current Members
// ============================================

$sql="
SELECT

users.name,
users.email

FROM group_members

INNER JOIN users

ON group_members.student_id=users.id


WHERE group_members.group_id=?

ORDER BY users.name
";


$stmt=mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $group_id
);



mysqli_stmt_execute($stmt);


$members=mysqli_stmt_get_result($stmt);



include '../../includes/header.php';

?>

<div class="container py-5">


<h2>
<i class="bi bi-people"></i>
Manage Members
</h2>


<h5>
Group:
<?php echo htmlspecialchars($group["name"]); ?>
</h5>


<p class="text-muted">

Course:
<?php echo htmlspecialchars($group["course_title"]); ?>

</p>



<?php if($error): ?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php endif; ?>


<?php if($success): ?>

<div class="alert alert-success">
<?php echo $success; ?>
</div>

<?php endif; ?>




<div class="card shadow-sm mb-4">


<div class="card-header bg-primary text-white">

Add Student

</div>


<div class="card-body">


<?php if(mysqli_num_rows($students)>0): ?>


<form method="POST">


<select name="student_id" class="form-select mb-3" required>


<option value="">
Select Student
</option>


<?php while($student=mysqli_fetch_assoc($students)): ?>


<option value="<?php echo $student["id"]; ?>">

<?php echo htmlspecialchars($student["name"]); ?>

-

<?php echo htmlspecialchars($student["email"]); ?>

</option>


<?php endwhile; ?>


</select>



<button class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Add Member

</button>


</form>



<?php else: ?>


<div class="alert alert-info">

All students are already assigned to a group.

</div>


<?php endif; ?>


</div>

</div>





<div class="card shadow-sm">


<div class="card-header bg-success text-white">

Current Members

</div>


<div class="card-body">


<table class="table">


<thead>

<tr>

<th>Name</th>

<th>Email</th>

</tr>

</thead>



<tbody>


<?php while($member=mysqli_fetch_assoc($members)): ?>


<tr>

<td>
<?php echo htmlspecialchars($member["name"]); ?>
</td>


<td>
<?php echo htmlspecialchars($member["email"]); ?>
</td>


</tr>


<?php endwhile; ?>


</tbody>


</table>


</div>


</div>



</div>


<?php include '../../includes/footer.php'; ?>