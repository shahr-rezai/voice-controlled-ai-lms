<?php
require "../../config.php";

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "professor") {
    header("Location: ../../login.php");
    exit;
}

$professor_id = $_SESSION["user_id"];

/*
|--------------------------------------------------------------------------
| Dashboard Statistics
|--------------------------------------------------------------------------
*/

// Total Courses
$total_courses = 0;

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM courses
    WHERE professor_id = ?
");

$stmt->bind_param("i", $professor_id);
$stmt->execute();
$stmt->bind_result($total_courses);
$stmt->fetch();
$stmt->close();


// Total Students
$total_students = 0;

$stmt = $conn->prepare("
SELECT COUNT(DISTINCT enrollments.student_id)

FROM enrollments

INNER JOIN courses

ON enrollments.course_id = courses.id

WHERE courses.professor_id = ?
");

$stmt->bind_param("i", $professor_id);
$stmt->execute();
$stmt->bind_result($total_students);
$stmt->fetch();
$stmt->close();


// Total Materials

$total_materials = 0;

$stmt = $conn->prepare("
SELECT COUNT(materials.id)

FROM materials

INNER JOIN courses

ON materials.course_id = courses.id

WHERE courses.professor_id = ?
");

$stmt->bind_param("i", $professor_id);
$stmt->execute();
$stmt->bind_result($total_materials);
$stmt->fetch();
$stmt->close();


// Total Assignments

$total_assignments = 0;

$stmt = $conn->prepare("
SELECT COUNT(assignments.id)

FROM assignments

INNER JOIN courses

ON assignments.course_id = courses.id

WHERE courses.professor_id = ?
");

$stmt->bind_param("i", $professor_id);
$stmt->execute();
$stmt->bind_result($total_assignments);
$stmt->fetch();
$stmt->close();



/*
|--------------------------------------------------------------------------
| Professor Courses
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("

SELECT

courses.id,
courses.title,
courses.description,
courses.join_code,
courses.created_at,

COUNT(enrollments.student_id) AS students

FROM courses

LEFT JOIN enrollments

ON courses.id = enrollments.course_id

WHERE professor_id = ?

GROUP BY courses.id

ORDER BY created_at DESC

");

$stmt->bind_param("i",$professor_id);

$stmt->execute();

$courses = $stmt->get_result();

include "../../includes/header.php";
?>

<main id="main-content" class="container py-4">

    <!-- Breadcrumb -->

    <nav aria-label="breadcrumb">

        <ol class="breadcrumb">

            <li class="breadcrumb-item">
                <a href="../dashboard.php">Dashboard</a>
            </li>

            <li class="breadcrumb-item active">
                Course Management
            </li>

        </ol>

    </nav>

    <!-- Heading -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h1 class="fw-bold">

                <i class="bi bi-book-fill text-primary"></i>

                Course Management

            </h1>

            <p class="text-muted">

                Manage all your courses from one place.

            </p>

        </div>

        <a href="create.php"
           class="btn btn-primary btn-lg">

            <i class="bi bi-plus-circle-fill"></i>

            Create Course

        </a>

    </div>


    <!-- Statistics -->

    <div class="row g-4 mb-5">

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <h6 class="text-muted">

                                Courses

                            </h6>

                            <h2>

                                <?php echo $total_courses; ?>

                            </h2>

                        </div>

                        <i class="bi bi-book-fill text-primary fs-1"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <h6 class="text-muted">

                                Students

                            </h6>

                            <h2>

                                <?php echo $total_students; ?>

                            </h2>

                        </div>

                        <i class="bi bi-people-fill text-success fs-1"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <h6 class="text-muted">

                                Materials

                            </h6>

                            <h2>

                                <?php echo $total_materials; ?>

                            </h2>

                        </div>

                        <i class="bi bi-file-earmark-fill text-warning fs-1"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <h6 class="text-muted">

                                Assignments

                            </h6>

                            <h2>

                                <?php echo $total_assignments; ?>

                            </h2>

                        </div>

                        <i class="bi bi-journal-check text-danger fs-1"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>
        <!-- Courses Table -->

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">
                <i class="bi bi-book-half text-primary"></i>
                My Courses
            </h4>

            <span class="badge bg-primary">
                <?php echo $total_courses; ?> Course(s)
            </span>

        </div>

        <div class="card-body">

            <?php if ($courses->num_rows > 0): ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                            <tr>

                                <th>Course</th>

                                <th>Join Code</th>

                                <th>Students</th>

                                <th>Created</th>

                                <th width="340">Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php while($course = $courses->fetch_assoc()): ?>

                            <tr>

                                <td>

                                    <strong>

                                        <?php echo htmlspecialchars($course["title"]); ?>

                                    </strong>

                                    <br>

                                    <small class="text-muted">

                                        <?php

                                        echo htmlspecialchars(
                                            mb_strimwidth(
                                                $course["description"],
                                                0,
                                                70,
                                                "..."
                                            )
                                        );

                                        ?>

                                    </small>

                                </td>

                                <td>

                                    <span class="badge bg-secondary fs-6">

                                        <?php echo htmlspecialchars($course["join_code"]); ?>

                                    </span>

                                </td>

                                <td>

                                    <span class="badge bg-success">

                                        <?php echo $course["students"]; ?>

                                    </span>

                                </td>

                                <td>

                                    <?php

                                    echo date(
                                        "d M Y",
                                        strtotime($course["created_at"])
                                    );

                                    ?>

                                </td>

                                <td>

                                    <div class="btn-group" role="group">

                                        <a
                                            href="view.php?id=<?php echo $course['id']; ?>"
                                            class="btn btn-sm btn-outline-primary"
                                            title="View">

                                            <i class="bi bi-eye-fill"></i>

                                        </a>

                                        <a
                                            href="edit.php?id=<?php echo $course['id']; ?>"
                                            class="btn btn-sm btn-outline-success"
                                            title="Edit">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>

                                        <a
                                            href="../materials/index.php?course=<?php echo $course['id']; ?>"
                                            class="btn btn-sm btn-outline-warning"
                                            title="Materials">

                                            <i class="bi bi-file-earmark-text"></i>

                                        </a>

                                        <a
                                            href="../assignments/index.php?course=<?php echo $course['id']; ?>"
                                            class="btn btn-sm btn-outline-info"
                                            title="Assignments">

                                            <i class="bi bi-journal-check"></i>

                                        </a>

                                        <a
                                            href="../groups/index.php?course=<?php echo $course['id']; ?>"
                                            class="btn btn-sm btn-outline-secondary"
                                            title="Groups">

                                            <i class="bi bi-people-fill"></i>

                                        </a>

                                        <a
                                            href="../announcements/index.php?course=<?php echo $course['id']; ?>"
                                            class="btn btn-sm btn-outline-dark"
                                            title="Announcements">

                                            <i class="bi bi-megaphone-fill"></i>

                                        </a>

                                        <a
                                            href="delete.php?id=<?php echo $course['id']; ?>"
                                            class="btn btn-sm btn-outline-danger"

                                            onclick="return confirm('Delete this course?');"

                                            title="Delete">

                                            <i class="bi bi-trash-fill"></i>

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="text-center py-5">

                    <i class="bi bi-journal-x display-1 text-secondary"></i>

                    <h3 class="mt-3">

                        No Courses Yet

                    </h3>

                    <p class="text-muted">

                        Create your first course to begin teaching.

                    </p>

                    <a
                        href="create.php"
                        class="btn btn-primary">

                        <i class="bi bi-plus-circle"></i>

                        Create Your First Course

                    </a>

                </div>

            <?php endif; ?>

        </div>

    </div>

</main>

<?php

$stmt->close();

include "../../includes/footer.php";

?>