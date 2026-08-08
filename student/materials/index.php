<?php
// ============================================
// Student - Materials
// ============================================

session_start();
require_once '../../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: ../../login.php');
    exit();
}

$student_id = $_SESSION['user_id'];

// Load materials grouped by course
$sql = 'SELECT
            materials.id,
            materials.title,
            materials.filename,
            materials.filepath,
            materials.uploaded_at,
            courses.id AS course_id,
            courses.title AS course_title
        FROM materials
        INNER JOIN courses
            ON materials.course_id = courses.id
        INNER JOIN enrollments
            ON courses.id = enrollments.course_id
        WHERE enrollments.student_id = ?
        ORDER BY courses.title ASC, materials.uploaded_at DESC';

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Group materials by course
$materials_by_course = [];

while ($row = mysqli_fetch_assoc($result)) {
    $course = $row['course_title'];

    if (!isset($materials_by_course[$course])) {
        $materials_by_course[$course] = [];
    }

    $materials_by_course[$course][] = $row;
}

include '../../includes/header.php';
?>

<main id="main-content">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">
            <i class="bi bi-file-earmark-text me-2"></i>
            Learning Materials
        </h2>

        <a href="../dashboard.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Dashboard
        </a>

    </div>

    <?php if (!empty($materials_by_course)): ?>

        <div class="accordion" id="materialsAccordion">

            <?php
            $course_index = 0;
            foreach ($materials_by_course as $course_title => $materials):
            ?>

                <div class="accordion-item mb-3 border rounded-4 overflow-hidden">

                    <h2 class="accordion-header" id="heading<?php echo $course_index; ?>">

                        <button class="accordion-button <?php echo $course_index == 0 ? '' : 'collapsed'; ?>"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse<?php echo $course_index; ?>"
                                aria-expanded="<?php echo $course_index == 0 ? 'true' : 'false'; ?>"
                                aria-controls="collapse<?php echo $course_index; ?>"
                                style="background:#0096C7;color:#FFFFFF;">

                            <div class="d-flex justify-content-between align-items-center w-100 me-3">

                                <div>
                                    <i class="bi bi-book me-2"></i>
                                    <strong><?php echo htmlspecialchars($course_title); ?></strong>
                                </div>

                                <span class="badge" style="background:#0096C7;color:#FFFFFF;">
                                    <?php echo count($materials); ?> material<?php echo count($materials) > 1 ? 's' : ''; ?>
                                </span>

                            </div>

                        </button>

                    </h2>

                    <div id="collapse<?php echo $course_index; ?>"
                         class="accordion-collapse collapse <?php echo $course_index == 0 ? 'show' : ''; ?>"
                         aria-labelledby="heading<?php echo $course_index; ?>"
                         data-bs-parent="#materialsAccordion">

                        <div class="accordion-body p-0">

                            <div class="table-responsive">

                                <table class="table align-middle mb-0">

                                    <thead>

                                        <tr>
                                            <th style="width:60px;">#</th>
                                            <th>Material Title</th>
                                            <th style="width:180px;">Uploaded</th>
                                            <th style="width:120px;">Action</th>
                                        </tr>

                                    </thead>

                                    <tbody>

                                        <?php foreach ($materials as $index => $material): ?>

                                            <tr>

                                                <td><?php echo $index + 1; ?></td>

                                                <td>

                                                    <div class="fw-semibold">
                                                        <?php echo htmlspecialchars($material['title']); ?>
                                                    </div>

                                                    <?php if (!empty($material['filename'])): ?>

                                                        <small class="text-muted">
                                                            <?php echo htmlspecialchars($material['filename']); ?>
                                                        </small>

                                                    <?php endif; ?>

                                                </td>

                                                <td>
                                                    <?php echo date('d M Y', strtotime($material['uploaded_at'])); ?>
                                                </td>

                                                <td>

                                                    <a href="view.php?id=<?php echo $material['id']; ?>"
                                                       class="btn btn-sm btn-primary px-3 py-1">

                                                        <i class="bi bi-eye me-1"></i>
                                                        Open

                                                    </a>

                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>

            <?php
            $course_index++;
            endforeach;
            ?>

        </div>

    <?php else: ?>

        <div class="card">

            <div class="card-body text-center py-5">

                <i class="bi bi-folder-x display-4 text-secondary"></i>

                <h5 class="mt-3 mb-1">
                    No materials available.
                </h5>

                <p class="text-muted mb-0">
                    Learning materials will appear here once your professors upload them.
                </p>

            </div>

        </div>

    <?php endif; ?>

</div>

</main>

<?php include '../../includes/footer.php'; ?>