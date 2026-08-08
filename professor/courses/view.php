<?php
// ============================================
// Professor - View Course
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

// Load Course
$sql = "SELECT *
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

$course = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
$success = "";
$error = "";

// Student Count

// ============================================
// Add Student By Email
// ============================================

if(isset($_POST["add_student"])){

    $email = trim($_POST["student_email"]);

    if(!empty($email)){

        $sql = "SELECT id
                FROM users
                WHERE email=?
                AND role='student'";

        $stmt = mysqli_prepare($conn,$sql);

        mysqli_stmt_bind_param(
            $stmt,
            "s",
            $email
        );

        mysqli_stmt_execute($stmt);

        $user = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($user)>0){

            $student = mysqli_fetch_assoc($user);

            $student_id = $student["id"];

            mysqli_stmt_close($stmt);

            $sql = "SELECT id
                    FROM enrollments
                    WHERE course_id=?
                    AND student_id=?";

            $stmt = mysqli_prepare($conn,$sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ii",
                $course_id,
                $student_id
            );

            mysqli_stmt_execute($stmt);

            $check = mysqli_stmt_get_result($stmt);

            if(mysqli_num_rows($check)==0){

                mysqli_stmt_close($stmt);

                $sql = "INSERT INTO enrollments(
                            course_id,
                            student_id
                        )
                        VALUES(?,?)";

                $stmt = mysqli_prepare($conn,$sql);

                mysqli_stmt_bind_param(
                    $stmt,
                    "ii",
                    $course_id,
                    $student_id
                );

                mysqli_stmt_execute($stmt);

                $success = "Student added successfully.";

            }else{

                $error = "Student is already enrolled.";

            }

        }else{

            $error = "Student email not found.";

        }

    }else{

        $error = "Enter a student email.";

    }

}


// ============================================
// Remove Student
// ============================================

if(isset($_GET["remove"])){

    $student = (int)$_GET["remove"];

    $sql = "DELETE FROM enrollments
            WHERE course_id=?
            AND student_id=?";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $course_id,
        $student
    );

    mysqli_stmt_execute($stmt);

    header("Location:view.php?id=".$course_id);

    exit();

}



$sql = "SELECT COUNT(*) AS total
        FROM enrollments
        WHERE course_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $course_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$students = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Material Count
$sql = "SELECT COUNT(*) AS total
        FROM materials
        WHERE course_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $course_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$materials = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Assignment Count
$sql = "SELECT COUNT(*) AS total
        FROM assignments
        WHERE course_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $course_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$assignments = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

$sql = "SELECT
            users.id,
            users.name,
            users.email
        FROM enrollments
        INNER JOIN users
        ON users.id=enrollments.student_id
        WHERE enrollments.course_id=?";

$stmt = mysqli_prepare($conn,$sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $course_id
);

mysqli_stmt_execute($stmt);

$student_list = mysqli_stmt_get_result($stmt);

include "../../includes/header.php";
?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>

            <i class="bi bi-book"></i>

            <?php echo htmlspecialchars($course["title"]); ?>

        </h2>

        <a href="index.php" class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Back

        </a>

    </div>

    <div class="row g-4">

        <div class="col-md-8">

            <div class="card shadow-sm">

                <div class="card-header bg-primary text-white">

                    Course Information

                </div>

                <div class="card-body">

                    <h5 class="mb-3">

                        <?php echo htmlspecialchars($course["title"]); ?>

                    </h5>

                    <p>

                        <?php
                        echo !empty($course["description"])
                            ? nl2br(htmlspecialchars($course["description"]))
                            : "<em>No description available.</em>";
                        ?>

                    </p>
                                        <hr>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <strong>Join Code</strong>

                            <div class="mt-1">

                                <span class="badge bg-success fs-6">

                                    <?php echo htmlspecialchars($course["join_code"]); ?>

                                </span>

                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <strong>Created On</strong>

                            <div class="mt-1">

                                <?php echo date("F d, Y h:i A", strtotime($course["created_at"])); ?>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-success text-white">

                    Statistics

                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">

                        <span>

                            <i class="bi bi-people"></i>

                            Students

                        </span>

                        <strong>

                            <?php echo $students["total"]; ?>

                        </strong>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span>

                            <i class="bi bi-file-earmark-text"></i>

                            Materials

                        </span>

                        <strong>

                            <?php echo $materials["total"]; ?>

                        </strong>

                    </div>

                    <div class="d-flex justify-content-between">

                        <span>

                            <i class="bi bi-journal-check"></i>

                            Assignments

                        </span>

                        <strong>

                            <?php echo $assignments["total"]; ?>

                        </strong>

                    </div>

                </div>

            </div>

            <div class="card shadow-sm">

                <div class="card-header bg-dark text-white">

                    Quick Actions

                </div>

                <div class="card-body d-grid gap-2">

                    <a href="edit.php?id=<?php echo $course["id"]; ?>" class="btn btn-warning">

                        <i class="bi bi-pencil-square"></i>

                        Edit Course

                    </a>

                    <a href="delete.php?id=<?php echo $course["id"]; ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Are you sure you want to delete this course?');">

                        <i class="bi bi-trash"></i>

                        Delete Course

                    </a>

                </div>

            </div>

        </div>

    </div>

<hr>

<div class="card shadow-sm mt-4">

<div class="card-header bg-info text-white">

Manage Students

</div>

<div class="card-body">

<?php if(!empty($success)): ?>

<div class="alert alert-success">

<?php echo $success; ?>

</div>

<?php endif; ?>

<?php if(!empty($error)): ?>

<div class="alert alert-danger">

<?php echo $error; ?>

</div>

<?php endif; ?>

<form method="POST" class="row g-3 mb-4">

<div class="col-md-9">

<input
type="email"
name="student_email"
class="form-control"
placeholder="Student Email"
required>

</div>

<div class="col-md-3">

<button
class="btn btn-success w-100"
name="add_student">

<i class="bi bi-person-plus"></i>

Add Student

</button>

</div>

</form>

<table class="table table-bordered">

<thead>

<tr>

<th>Name</th>

<th>Email</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($student=mysqli_fetch_assoc($student_list)): ?>

<tr>

<td>

<?php echo htmlspecialchars($student["name"]); ?>

</td>

<td>

<?php echo htmlspecialchars($student["email"]); ?>

</td>

<td>

<a
href="view.php?id=<?php echo $course_id; ?>&remove=<?php echo $student["id"]; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Remove this student from the course?');">

<i class="bi bi-trash"></i>

Remove

</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>


</div>

<?php include "../../includes/footer.php"; ?>