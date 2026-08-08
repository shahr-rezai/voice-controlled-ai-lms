<?php
// ============================================
// Student - Assignments
// Voice Assistant Enabled
// ============================================

session_start();

require_once '../../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: ../../login.php');
    exit();
}

$student_id = $_SESSION['user_id'];

// ============================================
// Get assignments
// ============================================

$sql = '
SELECT
    assignments.id,
    assignments.title,
    assignments.description,
    assignments.due_date,
    assignments.created_at,
    assignments.submission_type,
    assignments.course_id,
    courses.title AS course_title
FROM assignments
INNER JOIN courses
    ON assignments.course_id = courses.id
INNER JOIN enrollments
    ON courses.id = enrollments.course_id
WHERE enrollments.student_id = ?
ORDER BY assignments.due_date ASC
';

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

include '../../includes/header.php';
?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>
            <i class="bi bi-journal-check me-2"></i>
            Assignments
        </h2>

        <a
            href="../dashboard.php"
            class="btn btn-secondary"
        >
            <i class="bi bi-arrow-left me-2"></i>
            Dashboard
        </a>

    </div>

    <div
        class="row g-4"
        id="assignment-list"
        aria-label="Assignment list"
    >

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($assignment = mysqli_fetch_assoc($result)): ?>

                <?php

                $deadline_passed = false;

                if (!empty($assignment['due_date'])) {
                    if (time() >= strtotime($assignment['due_date'])) {
                        $deadline_passed = true;
                    }
                }

                $submission = null;

                if ($assignment['submission_type'] == 'group') {

                    $sql_group = '
                        SELECT gm.group_id
                        FROM group_members gm
                        INNER JOIN student_groups sg
                            ON gm.group_id = sg.id
                        WHERE gm.student_id = ?
                        AND sg.course_id = ?
                    ';

                    $stmt_group = mysqli_prepare($conn, $sql_group);

                    mysqli_stmt_bind_param(
                        $stmt_group,
                        'ii',
                        $student_id,
                        $assignment['course_id']
                    );

                    mysqli_stmt_execute($stmt_group);

                    $group_result = mysqli_stmt_get_result($stmt_group);

                    if ($group = mysqli_fetch_assoc($group_result)) {

                        $group_id = $group['group_id'];

                        $sql_sub = '
                            SELECT id,status,submitted_at
                            FROM submissions
                            WHERE assignment_id = ?
                            AND group_id = ?
                        ';

                        $stmt_sub = mysqli_prepare($conn, $sql_sub);

                        mysqli_stmt_bind_param(
                            $stmt_sub,
                            'ii',
                            $assignment['id'],
                            $group_id
                        );

                        mysqli_stmt_execute($stmt_sub);

                        $submission = mysqli_fetch_assoc(
                            mysqli_stmt_get_result($stmt_sub)
                        );

                        mysqli_stmt_close($stmt_sub);
                    }

                    mysqli_stmt_close($stmt_group);

                } else {

                    $sql_sub = '
                        SELECT id,status,submitted_at
                        FROM submissions
                        WHERE assignment_id = ?
                        AND student_id = ?
                    ';

                    $stmt_sub = mysqli_prepare($conn, $sql_sub);

                    mysqli_stmt_bind_param(
                        $stmt_sub,
                        'ii',
                        $assignment['id'],
                        $student_id
                    );

                    mysqli_stmt_execute($stmt_sub);

                    $submission = mysqli_fetch_assoc(
                        mysqli_stmt_get_result($stmt_sub)
                    );

                    mysqli_stmt_close($stmt_sub);
                }

                if ($submission) {

                    if ($submission['status'] == 'Late') {
                        $status_text = 'Late Submission';
                        $status_class = 'bg-warning text-dark';
                    } else {
                        $status_text = 'Submitted';
                        $status_class = 'bg-primary';
                    }

                } elseif ($deadline_passed) {

                    $status_text = 'Missing';
                    $status_class = 'bg-danger';

                } else {

                    $status_text = 'Open for submission';
                    $status_class = 'bg-success';

                }

                ?>

                <div class="col-md-6">

                    <div
                        class="card h-100 shadow-sm"
                        data-voice-action="assignment"
                        data-voice-title="<?= htmlspecialchars($assignment['title']) ?>"
                    >

                        <div class="card-body">

                            <h5 class="card-title">
                                <?= htmlspecialchars($assignment['title']) ?>
                            </h5>

                            <p class="text-muted">
                                <strong>Course:</strong>
                                <?= htmlspecialchars($assignment['course_title']) ?>
                            </p>

                            <p class="text-muted">
                                <strong>Submission type:</strong>
                                <?= ucfirst($assignment['submission_type']) ?>
                            </p>

                            <p>
                                <?=
                                    !empty($assignment['description'])
                                        ? nl2br(htmlspecialchars($assignment['description']))
                                        : 'No description provided.'
                                ?>
                            </p>

                            <p>
                                <strong>Due date:</strong>
                                <?=
                                    !empty($assignment['due_date'])
                                        ? date('d M Y h:i A', strtotime($assignment['due_date']))
                                        : 'No due date'
                                ?>
                            </p>

                            <span class="badge <?= $status_class ?> mb-3">
                                <?= $status_text ?>
                            </span>

                            <div class="mt-3">

                                <a
                                    href="view.php?id=<?= $assignment['id'] ?>"
                                    class="btn btn-primary w-100"
                                    data-voice-action="assignment"
                                    data-voice-title="<?= htmlspecialchars($assignment['title']) ?>"
                                >
                                    <i class="bi bi-eye me-2"></i>
                                    View Assignment
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12">

                <div class="card shadow-sm">

                    <div class="card-body text-center py-5">

                        <i class="bi bi-journal-x display-4 text-secondary"></i>

                        <h5 class="mt-3">
                            No assignments available.
                        </h5>

                    </div>

                </div>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php include '../../includes/footer.php'; ?>