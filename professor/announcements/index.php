<?php
// ============================================
// Professor - Announcements
// ============================================

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

require_once '../../config.php';

if ($_SESSION['role'] != 'professor') {
    header('Location: ../../index.php');
    exit();
}

$professor_id = $_SESSION['user_id'];

// Load announcements
$sql = "SELECT
            announcements.id,
            announcements.message,
            announcements.created_at,
            courses.title AS course_title
        FROM announcements
        INNER JOIN courses
            ON announcements.course_id = courses.id
        WHERE courses.professor_id = ?
        ORDER BY announcements.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $professor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

include '../../includes/header.php';
?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold" style="color:#0077B6;">
            <i class="bi bi-megaphone me-2"></i>
            Announcements
        </h2>

        <a href="create.php" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Create announcement
        </a>

    </div>

    <?php if(isset($_SESSION['success'])): ?>

        <div class="alert alert-success alert-dismissible fade show">

            <?php
            echo $_SESSION['success'];
            unset($_SESSION['success']);
            ?>

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>

        <div class="alert alert-danger alert-dismissible fade show">

            <?php
            echo $_SESSION['error'];
            unset($_SESSION['error']);
            ?>

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    <?php endif; ?>

    <div class="card shadow-sm border-0">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-dark">

                        <tr>
                            <th style="width:70px;">#</th>
                            <th>Course</th>
                            <th>Message</th>
                            <th style="width:120px;">Date</th>
                            <th style="width:190px;" class="text-center">
                                Actions
                            </th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if(mysqli_num_rows($result) > 0): ?>

                        <?php $i = 1; while($row = mysqli_fetch_assoc($result)): ?>
                                                <tr>

                            <td><?php echo $i++; ?></td>

                            <td class="fw-semibold">
                                <?php echo htmlspecialchars($row['course_title']); ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(substr($row['message'], 0, 80));
                                if (strlen($row['message']) > 80) {
                                    echo '...';
                                }
                                ?>
                            </td>

                            <td>
                                <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                            </td>

                            <td class="text-center">

                                <div class="d-flex justify-content-center gap-2">

                                    <a href="edit.php?id=<?php echo $row['id']; ?>"
                                       class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                       style="min-width:75px;">

                                        <i class="bi bi-pencil-square me-1"></i>
                                        Edit

                                    </a>

                                    <a href="delete.php?id=<?php echo $row['id']; ?>"
                                       class="btn btn-danger btn-sm d-flex align-items-center justify-content-center"
                                       style="min-width:75px;"
                                       onclick="return confirm('Delete this announcement?');">

                                        <i class="bi bi-trash me-1"></i>
                                        Delete

                                    </a>

                                </div>

                            </td>

                        </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5" class="text-center py-5">

                                <i class="bi bi-megaphone display-4 text-secondary"></i>

                                <h5 class="mt-3">
                                    No announcements created yet.
                                </h5>

                                <a href="create.php" class="btn btn-primary mt-3">

                                    <i class="bi bi-plus-circle me-1"></i>
                                    Create announcement

                                </a>

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php include '../../includes/footer.php'; ?>