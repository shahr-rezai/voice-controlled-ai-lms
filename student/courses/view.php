<?php
// ============================================
// Student - View Course
// ============================================

session_start();
require_once '../../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: ../../login.php');
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location:index.php');
    exit();
}

$course_id = (int)$_GET['id'];
$student_id = $_SESSION['user_id'];

// Check enrollment and get course
$sql = "SELECT
            courses.*,
            users.name AS professor_name
        FROM enrollments
        INNER JOIN courses
            ON enrollments.course_id = courses.id
        INNER JOIN users
            ON courses.professor_id = users.id
        WHERE courses.id = ?
        AND enrollments.student_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $course_id, $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header('Location:index.php');
    exit();
}

$course = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Materials
$sql = "SELECT * FROM materials
        WHERE course_id = ?
        ORDER BY uploaded_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $course_id);
mysqli_stmt_execute($stmt);
$materials = mysqli_stmt_get_result($stmt);
$materials_count = mysqli_num_rows($materials);

// Assignments
$sql = "SELECT * FROM assignments
        WHERE course_id = ?
        ORDER BY due_date ASC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $course_id);
mysqli_stmt_execute($stmt);
$assignments = mysqli_stmt_get_result($stmt);
$assignments_count = mysqli_num_rows($assignments);

// Announcements
$sql = "SELECT * FROM announcements
        WHERE course_id = ?
        ORDER BY created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $course_id);
mysqli_stmt_execute($stmt);
$announcements = mysqli_stmt_get_result($stmt);
$announcements_count = mysqli_num_rows($announcements);

include '../../includes/header.php';
?>

<div class="container py-4">

    <!-- Hero section (same color style as footer) -->
    <div class="rounded-4 p-5 mb-4 shadow-sm"
         style="background:linear-gradient(90deg,#EDF8FD,#BFEAF8); border:1px solid #B7DFF0;">

        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

            <div>

                <h1 class="fw-bold mb-2" style="color:#0077B6; font-size:2.3rem;">
                    <?php echo htmlspecialchars($course['title']); ?>
                </h1>

                <p class="mb-0 fs-5" style="color:#005C99;">
                    <i class="bi bi-person-circle me-2"></i>
                    Professor: <?php echo htmlspecialchars($course['professor_name']); ?>
                </p>

            </div>

           <a href="view.php?id=<?php echo $course["id"]; ?>"
class="btn btn-primary w-100"

data-voice-action="course"
data-voice-title="<?php echo htmlspecialchars($course["title"]); ?>">

<i class="bi bi-eye"></i>

Open Course

</a>

<style>
.back-btn{
    transition:all .25s ease;
}

.back-btn:hover{
    background:#0077B6 !important;
    color:#FFFFFF !important;
    border-color:#0077B6 !important;
}
</style>

        </div>

    </div>

    <!-- Course description -->
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-3" style="color:#0077B6;">
                Course Description
            </h5>

            <p class="mb-0 text-secondary">
                <?php
                echo !empty($course['description'])
                    ? nl2br(htmlspecialchars($course['description']))
                    : 'No description available.';
                ?>
            </p>

        </div>

    </div>

    <div class="row g-4">
            <div class="row g-4">

        <!-- Materials -->
        <div class="col-lg-4">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-header d-flex justify-content-between align-items-center"
                     style="background:linear-gradient(90deg,#EDF8FD,#BFEAF8); color:#0077B6;">

                    <span class="fw-bold">Materials</span>

                    <span class="badge rounded-pill"
                          style="background:#0096C7; color:#fff;">
                        <?php echo $materials_count; ?>
                    </span>

                </div>

                <div class="card-body">

                    <?php if ($materials_count > 0): ?>

                        <?php while ($material = mysqli_fetch_assoc($materials)): ?>

                            <div class="mb-3 pb-3 border-bottom">

                                <div class="fw-semibold mb-2">
                                    <?php echo htmlspecialchars($material['title']); ?>
                                </div>

                               <a 
href="/lms/<?php echo htmlspecialchars($material['filepath']); ?>"
target="_blank"

class="btn btn-sm btn-primary"

data-voice-action="material"

data-voice-title="<?php echo htmlspecialchars($material['title']); ?>"
>

                                    <i class="bi bi-eye me-1"></i>
                                    Open

                                </a>

                            </div>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <p class="text-muted mb-0">No materials available.</p>

                    <?php endif; ?>

                </div>

            </div>

        </div>

        <!-- Assignments -->
        <div class="col-lg-4">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-header d-flex justify-content-between align-items-center"
                     style="background:linear-gradient(90deg,#EDF8FD,#BFEAF8); color:#0077B6;">

                    <span class="fw-bold">Assignments</span>

                    <span class="badge rounded-pill"
                          style="background:#0096C7; color:#fff;">
                        <?php echo $assignments_count; ?>
                    </span>

                </div>

                <div class="card-body">

                    <?php if ($assignments_count > 0): ?>

                        <?php while ($assignment = mysqli_fetch_assoc($assignments)): ?>

                            <div class="mb-3 pb-3 border-bottom">

                                <div class="fw-semibold">
                                    <?php echo htmlspecialchars($assignment['title']); ?>
                                </div>

                                <p class="small text-muted mb-2">
                                    Due:
                                    <?php
                                    echo !empty($assignment['due_date'])
                                        ? date('d M Y h:i A', strtotime($assignment['due_date']))
                                        : 'No due date';
                                    ?>
                                </p>

                               <a 
href="../assignments/view.php?id=<?php echo $assignment['id']; ?>"

class="btn btn-sm btn-primary"

data-voice-action="course-assignment"

data-assignment-id="<?php echo $assignment['id']; ?>"

data-voice-title="<?php echo htmlspecialchars($assignment['title']); ?>"
>

                                    <i class="bi bi-eye me-1"></i>
                                    View

                                </a>

                            </div>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <p class="text-muted mb-0">No assignments available.</p>

                    <?php endif; ?>

                </div>

            </div>

        </div>

        <!-- Announcements -->
        <div class="col-lg-4">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-header d-flex justify-content-between align-items-center"
                     style="background:linear-gradient(90deg,#EDF8FD,#BFEAF8); color:#0077B6;">

                    <span class="fw-bold">Announcements</span>

                    <span class="badge rounded-pill"
                          style="background:#0096C7; color:#fff;">
                        <?php echo $announcements_count; ?>
                    </span>

                </div>

                <div class="card-body">

                    <?php if ($announcements_count > 0): ?>

                        <?php while ($announcement = mysqli_fetch_assoc($announcements)): ?>

                            <div class="mb-3 pb-3 border-bottom">

                                <p class="mb-2">
                                    <?php echo nl2br(htmlspecialchars($announcement['message'])); ?>
                                </p>

                                <small class="text-muted">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    <?php echo date('d M Y', strtotime($announcement['created_at'])); ?>
                                </small>

                            </div>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <p class="text-muted mb-0">No announcements yet.</p>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include '../../includes/footer.php'; ?>