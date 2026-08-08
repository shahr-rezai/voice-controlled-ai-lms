<?php
// ============================================
// Student - View Announcements
// ============================================

session_start();
require_once '../../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: ../../login.php');
    exit();
}

$student_id = $_SESSION['user_id'];

// Hide announcement for this student
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {

    $announcement_id = (int) $_GET['delete'];

    $sql = 'INSERT IGNORE INTO announcement_hidden
            (announcement_id, student_id)
            VALUES (?, ?)';

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $announcement_id, $student_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header('Location: index.php');
    exit();
}

// Load announcements from enrolled courses (excluding hidden ones)
$sql = 'SELECT
            announcements.id,
            announcements.message,
            announcements.created_at,
            courses.title AS course_title
        FROM announcements
        INNER JOIN courses
            ON announcements.course_id = courses.id
        INNER JOIN enrollments
            ON courses.id = enrollments.course_id
        LEFT JOIN announcement_hidden
            ON announcements.id = announcement_hidden.announcement_id
            AND announcement_hidden.student_id = ?
        WHERE enrollments.student_id = ?
        AND announcement_hidden.announcement_id IS NULL
        ORDER BY announcements.created_at DESC';

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $student_id, $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Mark announcements as read
mysqli_data_seek($result, 0);

while ($announcement = mysqli_fetch_assoc($result)) {

    $read_sql = 'INSERT IGNORE INTO announcement_reads
                 (announcement_id, student_id)
                 VALUES (?, ?)';

    $read_stmt = mysqli_prepare($conn, $read_sql);
    mysqli_stmt_bind_param(
        $read_stmt,
        'ii',
        $announcement['id'],
        $student_id
    );

    mysqli_stmt_execute($read_stmt);
    mysqli_stmt_close($read_stmt);
}

// Reset result pointer
mysqli_data_seek($result, 0);

include '../../includes/header.php';
?>

<main id="main-content">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">
            <i class="bi bi-megaphone me-2"></i>
            Announcements
        </h2>

        <a href="../dashboard.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Dashboard
        </a>

    </div>

    <?php if (mysqli_num_rows($result) > 0): ?>

        <div class="row g-4">

            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                <div class="col-md-6">

                    <div class="card h-100 shadow-sm">

                        <div class="card-header d-flex justify-content-between align-items-center"
                             style="background:#0096C7;color:#FFFFFF;">

                            <h5 class="mb-0">

                                <i class="bi bi-megaphone me-2"></i>

                                <?php echo htmlspecialchars($row['course_title']); ?>

                            </h5>

                            <a href="index.php?delete=<?php echo $row['id']; ?>"
                               class="btn btn-sm btn-light"
                               onclick="return confirm('Remove this announcement from your view?');">

                                <i class="bi bi-x-lg"></i>

                            </a>

                        </div>

                        <div class="card-body">

                            <p class="mb-4">

                                <?php echo nl2br(htmlspecialchars($row['message'])); ?>

                            </p>

                            <hr>

                            <small class="text-muted">

                                Posted on
                                <?php
                                echo date(
                                    'd M Y h:i A',
                                    strtotime($row['created_at'])
                                );
                                ?>

                            </small>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        </div>

    <?php else: ?>

        <div class="card shadow-sm">

            <div class="card-body text-center py-5">

                <i class="bi bi-inbox display-4 text-secondary"></i>

                <h5 class="mt-3 mb-1">
                    No announcements available.
                </h5>

                <p class="text-muted mb-0">
                    Announcements from your enrolled courses will appear here.
                </p>

            </div>

        </div>

    <?php endif; ?>

</div>

</main>

<?php include '../../includes/footer.php'; ?>