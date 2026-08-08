<?php
require __DIR__ . '/../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'professor') {
    header('Location: /lms/login.php');
    exit;
}

$professor_id = $_SESSION['user_id'];

// Count Courses
$sql = 'SELECT COUNT(*) AS total FROM courses WHERE professor_id = ?';
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $professor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$courses = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Count Materials
$sql = 'SELECT COUNT(*) AS total
        FROM materials
        INNER JOIN courses ON materials.course_id = courses.id
        WHERE courses.professor_id = ?';
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $professor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$materials = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Count Assignments
$sql = 'SELECT COUNT(*) AS total
        FROM assignments
        INNER JOIN courses ON assignments.course_id = courses.id
        WHERE courses.professor_id = ?';
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $professor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$assignments = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Count Announcements
$sql = 'SELECT COUNT(*) AS total
        FROM announcements
        INNER JOIN courses ON announcements.course_id = courses.id
        WHERE courses.professor_id = ?';
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $professor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$announcements = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Count Groups
$sql = 'SELECT COUNT(*) AS total
        FROM student_groups
        INNER JOIN courses ON student_groups.course_id = courses.id
        WHERE courses.professor_id = ?';
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $professor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$groups = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Count Students
$sql = "SELECT COUNT(DISTINCT enrollments.student_id) AS total
        FROM enrollments
        INNER JOIN courses
        ON enrollments.course_id = courses.id
        WHERE courses.professor_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $professor_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$students = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);



include __DIR__ . '/../includes/header.php';
?>

<main id='main-content'>

<div class='container pt-3 pb-5'>
<!-- Welcome banner -->
<div class="welcome-banner mb-4">

    <div class="position-relative text-center py-5">

        <!-- Center -->
        <div>

            <h2 class="mb-2">
                Welcome Professor <?php echo htmlspecialchars($_SESSION['name']); ?>
            </h2>

            <p class="mb-0">
                Manage your courses, groups, students, and classroom activities from one place.
            </p>

        </div>

        <!-- Bottom Left - Date -->
        <div class="position-absolute bottom-0 start-0 ps-3 pb-2">

            <div id="currentDate" class="fw-semibold"></div>

        </div>

        <!-- Bottom Right - Time -->
        <div class="position-absolute bottom-0 end-0 pe-3 pb-2">

            <div id="currentTime" class="fw-semibold"></div>

        </div>

    </div>

</div>
<script>

function updateDateTime(){

    const now = new Date();

    const dateOptions = {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    };

    document.getElementById("currentDate").innerHTML =
        now.toLocaleDateString('en-US', dateOptions);

    const timeOptions = {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true
    };

    document.getElementById("currentTime").innerHTML =
        now.toLocaleTimeString('en-US', timeOptions);

}

updateDateTime();

setInterval(updateDateTime,1000);

</script>



<!-- Statistics cards -->
<div class='row g-4'>

    <!-- Courses -->
    <div class='col-md-6 col-lg-4'>

        <div class='card dashboard-card h-100'>

            <div class='card-body'>

                <div class='stat-icon'>
                    <i class='bi bi-book'></i>
                </div>

                <p class='text-uppercase small text-secondary mb-2'>
                    Courses
                </p>

                <h2 class='display-5 fw-bold mb-3'>
                    <?php echo $courses['total']; ?>
                </h2>

                <a href='/lms/professor/courses/index.php' class='btn btn-primary w-100'>
                    Manage Courses
                </a>

            </div>

        </div>

    </div>


    <!-- Groups -->
    <div class='col-md-6 col-lg-4'>

        <div class='card dashboard-card h-100'>

            <div class='card-body'>

                <div class='stat-icon'>
                    <i class='bi bi-people'></i>
                </div>

                <p class='text-uppercase small text-secondary mb-2'>
                    Groups
                </p>

                <h2 class='display-5 fw-bold mb-3'>
                    <?php echo $groups['total']; ?>
                </h2>

                <a href='/lms/professor/groups/index.php' class='btn btn-primary w-100'>
                    Manage Groups
                </a>

            </div>

        </div>

    </div>


    <!-- Students -->
    <div class='col-md-6 col-lg-4'>

        <div class='card dashboard-card h-100'>

            <div class='card-body'>

                <div class='stat-icon'>
                    <i class='bi bi-people-fill'></i>
                </div>

                <p class='text-uppercase small text-secondary mb-2'>
                    Students
                </p>

                <h2 class='display-5 fw-bold mb-3'>
                    <?php echo $students['total']; ?>
                </h2>

                <a href='/lms/professor/students/index.php' class='btn btn-primary w-100'>
                    View Students
                </a>

            </div>

        </div>

    </div>

</div>


<!-- Quick actions -->
<div class='card mt-5'>

    <div class='card-header'>

        <h4 class='mb-0'>
            <i class='bi bi-lightning-charge me-2'></i>Quick actions
        </h4>

    </div>

    <div class='card-body'>

        <div class='row g-3'>

            <div class='col-md-6 col-lg-4'>
                <a href='/lms/professor/courses/create.php' class='btn btn-primary w-100'>
                    <i class='bi bi-plus-circle me-2'></i>Create course
                </a>
            </div>

            <div class='col-md-6 col-lg-4'>
                <a href='/lms/professor/materials/upload.php' class='btn btn-primary w-100'>
                    <i class='bi bi-upload me-2'></i>Upload material
                </a>
            </div>

            <div class='col-md-6 col-lg-4'>
                <a href='/lms/professor/assignments/create.php' class='btn btn-primary w-100'>
                    <i class='bi bi-journal-plus me-2'></i>Create assignment
                </a>
            </div>
                        <div class='col-md-6 col-lg-4'>
                <a href='/lms/professor/announcements/create.php' class='btn btn-primary w-100'>
                    <i class='bi bi-megaphone me-2'></i>Post announcement
                </a>
            </div>

            <div class='col-md-6 col-lg-4'>
                <a href='/lms/professor/groups/create.php' class='btn btn-primary w-100'>
                    <i class='bi bi-people me-2'></i>Create group
                </a>
            </div>

        </div>

    </div>

</div>

</div>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>