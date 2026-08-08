<?php
// ============================================
// Professor - Assignment Submissions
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

$selected_course = isset($_GET['course']) ? (int)$_GET['course'] : 0;
$selected_assignment = isset($_GET['assignment']) ? (int)$_GET['assignment'] : 0;

// Load professor courses
$sql = "SELECT id, title
        FROM courses
        WHERE professor_id = ?
        ORDER BY title";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $professor_id);
mysqli_stmt_execute($stmt);
$courses = mysqli_stmt_get_result($stmt);

// Load assignments for selected course
$assignments = false;

if ($selected_course > 0) {

    $sql = "SELECT id, title
            FROM assignments
            WHERE course_id = ?
            ORDER BY title";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $selected_course);
    mysqli_stmt_execute($stmt);
    $assignments = mysqli_stmt_get_result($stmt);
}

// Load submissions for selected assignment
$submissions = false;

if ($selected_assignment > 0) {

    $sql = "SELECT
                submissions.id,
                submissions.grade,
                submissions.submitted_at,

                assignments.title AS assignment_title,
                assignments.submission_type,

                courses.title AS course_title,

                users.name AS student_name,

                student_groups.id AS group_id,
                student_groups.name AS group_name

            FROM submissions

            INNER JOIN assignments
                ON submissions.assignment_id = assignments.id

            INNER JOIN courses
                ON assignments.course_id = courses.id

            LEFT JOIN users
                ON submissions.student_id = users.id

            LEFT JOIN student_groups
                ON submissions.group_id = student_groups.id

            WHERE assignments.id = ?
            AND courses.professor_id = ?

            ORDER BY submissions.submitted_at DESC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        'ii',
        $selected_assignment,
        $professor_id
    );
    mysqli_stmt_execute($stmt);
    $submissions = mysqli_stmt_get_result($stmt);
}

include '../../includes/header.php';
?>

<main id="main-content">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">
            <i class="bi bi-file-earmark-check me-2"></i>
            Assignment submissions
        </h2>

        <a href="../dashboard.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Dashboard
        </a>

    </div>

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header"
             style="background:linear-gradient(90deg,#EDF8FD,#BFEAF8); color:#0077B6;">

            <h5 class="mb-0 fw-bold">
                Filter submissions
            </h5>

        </div>

        <div class="card-body">

            <form method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-md-5">

                        <label class="form-label fw-semibold">
                            Select course
                        </label>

                        <select
                            name="course"
                            class="form-select"
                            onchange="this.form.submit()">

                            <option value="">
                                Choose a course
                            </option>

                            <?php while($course = mysqli_fetch_assoc($courses)): ?>

                                <option
                                    value="<?php echo $course['id']; ?>"
                                    <?php echo ($selected_course == $course['id']) ? 'selected' : ''; ?>>

                                    <?php echo htmlspecialchars($course['title']); ?>

                                </option>

                            <?php endwhile; ?>

                        </select>

                    </div>

                    <div class="col-md-5">

                        <label class="form-label fw-semibold">
                            Select assignment
                        </label>

                        <select
                            name="assignment"
                            class="form-select"
                            <?php echo ($selected_course == 0) ? 'disabled' : ''; ?>>

                            <option value="">
                                Choose an assignment
                            </option>

                            <?php
                            if ($assignments) {
                                while($assignment = mysqli_fetch_assoc($assignments)) {
                            ?>

                                <option
                                    value="<?php echo $assignment['id']; ?>"
                                    <?php echo ($selected_assignment == $assignment['id']) ? 'selected' : ''; ?>>

                                    <?php echo htmlspecialchars($assignment['title']); ?>

                                </option>

                            <?php
                                }
                            }
                            ?>

                        </select>

                    </div>

                    <div class="col-md-2">

                        <button type="submit" class="btn btn-primary w-100">
                            View
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>
        <div class="card shadow-sm border-0">

        <div class="card-header d-flex justify-content-between align-items-center"
             style="background:linear-gradient(90deg,#EDF8FD,#BFEAF8); color:#0077B6;">

            <h5 class="mb-0 fw-bold">
                Submission list
            </h5>

            <?php if ($submissions): ?>

                <span class="badge rounded-pill"
                      style="background:#0096C7; color:#fff;">
                    <?php echo mysqli_num_rows($submissions); ?>
                </span>

            <?php endif; ?>

        </div>

        <div class="card-body p-0">

            <?php if ($selected_assignment == 0): ?>

                <div class="text-center py-5">

                    <i class="bi bi-funnel display-4 text-secondary"></i>

                    <h5 class="mt-3">
                        Select a course and assignment
                    </h5>

                    <p class="text-muted mb-0">
                        Choose a course and assignment above to view submissions.
                    </p>

                </div>

            <?php elseif (mysqli_num_rows($submissions) > 0): ?>

                <div class="table-responsive">

                    <table class="table align-middle mb-0">

                        <thead class="table-light">

                            <tr>
                                <th style="width:70px;">#</th>
                                <th>Submitted by</th>
                                <th>Type</th>
                                <th>Submitted at</th>
                                <th>Grade</th>
                                <th style="width:140px;">Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php
                            $i = 1;

                            while($row = mysqli_fetch_assoc($submissions)):
                            ?>

                            <tr>

                                <td><?php echo $i++; ?></td>

                                <td>

                                    <?php if ($row['submission_type'] === 'group'): ?>

                                        <div class="fw-semibold">

                                            <i class="bi bi-people me-1"></i>

                                            <?php echo htmlspecialchars($row['group_name']); ?>

                                        </div>

                                        <small class="text-muted">

                                            <?php
                                            $members = [];

                                            $sql_members = "SELECT users.name
                                                            FROM group_members
                                                            INNER JOIN users
                                                                ON group_members.student_id = users.id
                                                            WHERE group_members.group_id = ?";

                                            $stmt_members = mysqli_prepare($conn, $sql_members);

                                            mysqli_stmt_bind_param(
                                                $stmt_members,
                                                'i',
                                                $row['group_id']
                                            );

                                            mysqli_stmt_execute($stmt_members);

                                            $members_result = mysqli_stmt_get_result($stmt_members);

                                            while($member = mysqli_fetch_assoc($members_result)){
                                                $members[] = $member['name'];
                                            }

                                            mysqli_stmt_close($stmt_members);

                                            echo htmlspecialchars(implode(', ', $members));
                                            ?>

                                        </small>

                                    <?php else: ?>

                                        <i class="bi bi-person me-1"></i>

                                        <?php echo htmlspecialchars($row['student_name']); ?>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?php if ($row['submission_type'] === 'group'): ?>

                                        <span class="badge"
                                              style="background:#CAF0F8;color:#023E8A;">
                                            Group
                                        </span>

                                    <?php else: ?>

                                        <span class="badge"
                                              style="background:#0096C7;color:#FFFFFF;">
                                            Individual
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?php echo date('d M Y h:i A', strtotime($row['submitted_at'])); ?>

                                </td>

                                <td>

                                    <?php if ($row['grade'] !== null): ?>

                                        <span class="badge"
                                              style="background:#48CAE4;color:#03045E;">

                                            <?php echo htmlspecialchars($row['grade']); ?>

                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-secondary">
                                            Not graded
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <a href="grade.php?id=<?php echo $row['id']; ?>"
                                       class="btn btn-sm btn-primary">

                                        <i class="bi bi-pencil-square me-1"></i>

                                        Grade

                                    </a>

                                </td>

                            </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="text-center py-5">

                    <i class="bi bi-inbox display-4 text-secondary"></i>

                    <h5 class="mt-3">
                        No submissions found
                    </h5>

                    <p class="text-muted mb-0">
                        Students have not submitted this assignment yet.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

</main>

<?php include '../../includes/footer.php'; ?>