<?php
// ============================================
// Student - View Group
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

$group_id = (int)$_GET['id'];
$student_id = $_SESSION['user_id'];

// Check student belongs to group
$sql = "SELECT
            student_groups.id,
            student_groups.name,
            courses.title AS course_title
        FROM group_members
        INNER JOIN student_groups
            ON group_members.group_id = student_groups.id
        INNER JOIN courses
            ON student_groups.course_id = courses.id
        WHERE student_groups.id = ?
        AND group_members.student_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $group_id, $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header('Location:index.php');
    exit();
}

$group = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Get members
$sql = "SELECT
            users.name,
            users.email
        FROM group_members
        INNER JOIN users
            ON group_members.student_id = users.id
        WHERE group_members.group_id = ?
        ORDER BY users.name";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $group_id);
mysqli_stmt_execute($stmt);
$members = mysqli_stmt_get_result($stmt);
$member_count = mysqli_num_rows($members);

include '../../includes/header.php';
?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold" style="color:#0077B6;">
            <i class="bi bi-people me-2"></i>
            Group Details
        </h2>

        <a href="index.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>

    </div>

    <!-- Group information -->
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header"
             style="background:linear-gradient(90deg,#EDF8FD,#BFEAF8); color:#0077B6;">

            <h5 class="mb-0 fw-bold">
                Group Information
            </h5>

        </div>

        <div class="card-body p-4">

            <h3 class="fw-bold mb-3" style="color:#0077B6;">
                <?php echo htmlspecialchars($group['name']); ?>
            </h3>

            <p class="mb-0 text-secondary fs-5">
                <i class="bi bi-book me-2"></i>
                Course: <?php echo htmlspecialchars($group['course_title']); ?>
            </p>

        </div>

    </div>

    <div class="card shadow-sm border-0">
            <div class="card shadow-sm border-0">

        <div class="card-header d-flex justify-content-between align-items-center"
             style="background:linear-gradient(90deg,#EDF8FD,#BFEAF8); color:#0077B6;">

            <h5 class="mb-0 fw-bold">
                Group Members
            </h5>

            <span class="badge rounded-pill"
                  style="background:#0096C7; color:#fff;">
                <?php echo $member_count; ?>
            </span>

        </div>

        <div class="card-body p-0">

            <table class="table table-hover mb-0">

                <thead class="table-light">

                    <tr>
                        <th style="width:70px;">#</th>
                        <th>Name</th>
                        <th>Email</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if ($member_count > 0): ?>

                        <?php $i = 1; while($member = mysqli_fetch_assoc($members)): ?>

                            <tr>

                                <td><?php echo $i++; ?></td>

                                <td>
                                    <i class="bi bi-person-circle me-2 text-primary"></i>
                                    <?php echo htmlspecialchars($member['name']); ?>
                                </td>

                                <td><?php echo htmlspecialchars($member['email']); ?></td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="3" class="text-center py-5">

                                <i class="bi bi-person-x display-5 text-secondary"></i>

                                <h5 class="mt-3">
                                    No members found
                                </h5>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php include '../../includes/footer.php'; ?>