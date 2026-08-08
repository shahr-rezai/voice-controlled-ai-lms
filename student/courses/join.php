<?php
// ============================================
// Student - Join Course
// ============================================

session_start();

require_once '../../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: ../../login.php');
    exit();
}

$student_id = $_SESSION['user_id'];

$join_code = '';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $join_code = strtoupper(trim($_POST['join_code']));

    if (empty($join_code)) {

        $error = 'Please enter course join code.';

    } else {

        // Find course
        $sql = 'SELECT id
                FROM courses
                WHERE join_code = ?';

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            's',
            $join_code
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 0) {

            $error = 'Invalid join code.';

        } else {

            $course = mysqli_fetch_assoc($result);
            $course_id = $course['id'];

            // Check duplicate enrollment
            $sql = 'SELECT id
                    FROM enrollments
                    WHERE course_id = ?
                    AND student_id = ?';

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                'ii',
                $course_id,
                $student_id
            );

            mysqli_stmt_execute($stmt);

            $check = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($check) > 0) {

                $error = 'You already joined this course.';

            } else {

                // Enroll student
                $sql = 'INSERT INTO enrollments
                        (
                            course_id,
                            student_id
                        )
                        VALUES
                        (
                            ?,
                            ?
                        )';

                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $stmt,
                    'ii',
                    $course_id,
                    $student_id
                );

                if (mysqli_stmt_execute($stmt)) {

                    $_SESSION['success'] = 'Course joined successfully.';

                    header('Location: index.php');
                    exit();

                } else {

                    $error = 'Unable to join course.';

                }
            }
        }

        mysqli_stmt_close($stmt);
    }
}

include '../../includes/header.php';
?>

<div class="container py-5">

<div class="row justify-content-center">

    <div class="col-lg-6">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                <h3 class="mb-0">

                    <i class="bi bi-plus-circle"></i>

                    Join Course

                </h3>

            </div>

            <div class="card-body">

                <?php if (!empty($error)): ?>

                    <div class="alert alert-danger">

                        <?php echo $error; ?>

                    </div>

                <?php endif; ?>

                <form
                    id="join-course-form"
                    method="POST"
                >

                    <div class="mb-4">

                        <label
                            for="course-code"
                            class="form-label fw-bold"
                        >

                            Course Join Code

                        </label>

                        <input
                            type="text"
                            id="course-code"
                            name="join_code"
                            maxlength="10"
                            value="<?php echo htmlspecialchars($join_code); ?>"
                            class="form-control"
                            placeholder="Enter course code"
                            required
                            autocomplete="off"
                            data-voice-action="course-code"
                        >

                    </div>

                    <div class="d-flex justify-content-between">

                        <a
                            href="index.php"
                            class="btn btn-secondary"
                        >

                            <i class="bi bi-arrow-left"></i>

                            Back

                        </a>

                        <button
                            type="submit"
                            id="join-course-button"
                            class="btn btn-primary"
                            data-voice-action="join-course"
                        >

                            <i class="bi bi-check-circle"></i>

                            Join Course

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

</div>

<?php include '../../includes/footer.php'; ?>