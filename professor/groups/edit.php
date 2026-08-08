<?php
// ============================================
// Professor - Edit Student Group
// ============================================

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../login.php");
    exit();
}

require_once "../../config.php";

if ($_SESSION["role"] != "professor") {
    header("Location: ../../index.php");
    exit();
}

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$group_id = (int)$_GET["id"];
$professor_id = $_SESSION["user_id"];

$name = "";
$course_id = "";
$name_error = "";
$course_error = "";
$error = "";
$success = "";

// Load professor courses
$sql = "SELECT id, title
        FROM courses
        WHERE professor_id = ?
        ORDER BY title";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $professor_id);
mysqli_stmt_execute($stmt);
$courses = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);

// Load group
$sql = "SELECT student_groups.*
        FROM student_groups
        INNER JOIN courses
            ON student_groups.course_id = courses.id
        WHERE student_groups.id = ?
        AND courses.professor_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $group_id, $professor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit();
}

$group = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

$name = $group["name"];
$course_id = $group["course_id"];

// ============================================
// Remove member
// ============================================

if (isset($_GET["remove"]) && is_numeric($_GET["remove"])) {

    $student_id = (int)$_GET["remove"];

    $sql = "DELETE FROM group_members
            WHERE group_id = ?
            AND student_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $group_id, $student_id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION["success"] = "Student removed from group successfully.";
    }

    mysqli_stmt_close($stmt);

    header("Location: edit.php?id=" . $group_id);
    exit();
}

// ============================================
// Move member to another group
// ============================================

if (isset($_POST["move_student"])) {

    $student_id = (int)$_POST["student_id"];
    $new_group_id = (int)$_POST["new_group_id"];

    $sql = "UPDATE group_members
            SET group_id = ?
            WHERE group_id = ?
            AND student_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "iii",
        $new_group_id,
        $group_id,
        $student_id
    );

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION["success"] = "Student moved successfully.";
    }

    mysqli_stmt_close($stmt);

    header("Location: edit.php?id=" . $group_id);
    exit();
}

// ============================================
// Add member
// ============================================

if (isset($_POST["add_student"])) {

    $student_id = (int)$_POST["student_id"];

    $sql = "INSERT INTO group_members (group_id, student_id)
            VALUES (?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $group_id, $student_id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION["success"] = "Student added successfully.";
    } else {
        $_SESSION["error"] = "Student is already in a group.";
    }

    mysqli_stmt_close($stmt);

    header("Location: edit.php?id=" . $group_id);
    exit();
}

// ============================================
// Update group information
// ============================================

if (isset($_POST["update_group"])) {

    $name = trim($_POST["name"]);
    $course_id = (int)$_POST["course_id"];

    if (empty($name)) {
        $name_error = "Group name is required.";
    }

    if ($course_id <= 0) {
        $course_error = "Please select a course.";
    }

    if (empty($name_error) && empty($course_error)) {

        $sql = "UPDATE student_groups
                SET course_id = ?, name = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "isi",
            $course_id,
            $name,
            $group_id
        );

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION["success"] = "Group updated successfully.";
            mysqli_stmt_close($stmt);
            header("Location: edit.php?id=" . $group_id);
            exit();
        }

        mysqli_stmt_close($stmt);
    }
}

// Current members
$sql = "SELECT users.id, users.name, users.email
        FROM group_members
        INNER JOIN users
            ON group_members.student_id = users.id
        WHERE group_members.group_id = ?
        ORDER BY users.name";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $group_id);
mysqli_stmt_execute($stmt);
$members = mysqli_stmt_get_result($stmt);

// Other groups in the same course
$sql = "SELECT id, name
        FROM student_groups
        WHERE course_id = ?
        AND id != ?
        ORDER BY name";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $course_id, $group_id);
mysqli_stmt_execute($stmt);
$other_groups = mysqli_stmt_get_result($stmt);

// Students not assigned to any group in this course
$sql = "SELECT users.id, users.name
        FROM users
        INNER JOIN enrollments
            ON users.id = enrollments.student_id
        WHERE enrollments.course_id = ?
        AND users.role = 'student'
        AND users.id NOT IN (
            SELECT gm.student_id
            FROM group_members gm
            INNER JOIN student_groups sg
                ON gm.group_id = sg.id
            WHERE sg.course_id = ?
        )
        ORDER BY users.name";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $course_id, $course_id);
mysqli_stmt_execute($stmt);
$available_students = mysqli_stmt_get_result($stmt);

include "../../includes/header.php";
?>
<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-9">

            <div class="card shadow">

                <div class="card-header bg-warning">

                    <h3 class="mb-0">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit group
                    </h3>

                </div>

                <div class="card-body">

                    <?php if(isset($_SESSION['success'])): ?>
                        <div class="alert alert-success">
                            <?php
                            echo $_SESSION['success'];
                            unset($_SESSION['success']);
                            ?>
                        </div>
                    <?php endif; ?>

                    <?php if(isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger">
                            <?php
                            echo $_SESSION['error'];
                            unset($_SESSION['error']);
                            ?>
                        </div>
                    <?php endif; ?>

                    <h5 class="fw-bold mb-3">Group information</h5>

                    <form method="POST" class="mb-5">

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Course
                            </label>

                            <select
                                name="course_id"
                                class="form-select <?php echo (!empty($course_error)) ? 'is-invalid' : ''; ?>">

                                <option value="">Choose course</option>

                                <?php while($course = mysqli_fetch_assoc($courses)): ?>

                                    <option
                                        value="<?php echo $course['id']; ?>"
                                        <?php echo ($course_id == $course['id']) ? 'selected' : ''; ?>>

                                        <?php echo htmlspecialchars($course['title']); ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-bold">
                                Group name
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="<?php echo htmlspecialchars($name); ?>"
                                class="form-control <?php echo (!empty($name_error)) ? 'is-invalid' : ''; ?>">

                        </div>

                        <button
                            type="submit"
                            name="update_group"
                            class="btn btn-warning">

                            <i class="bi bi-check-circle me-1"></i>
                            Update group

                        </button>

                    </form>

                    <hr class="my-5">

                    <h5 class="fw-bold mb-3">Current members</h5>

                    <div class="table-responsive mb-5">

                        <table class="table table-hover align-middle">

                            <thead class="table-dark">

                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th style="width:220px;">Move to group</th>
                                    <th style="width:100px;">Remove</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php while($member = mysqli_fetch_assoc($members)): ?>

                                <tr>

                                    <td><?php echo htmlspecialchars($member['name']); ?></td>

                                    <td><?php echo htmlspecialchars($member['email']); ?></td>

                                    <td>

                                        <form method="POST" class="d-flex gap-2">

                                            <input
                                                type="hidden"
                                                name="student_id"
                                                value="<?php echo $member['id']; ?>">

                                            <select
                                                name="new_group_id"
                                                class="form-select form-select-sm"
                                                required>

                                                <option value="">Select group</option>

                                                <?php
                                                mysqli_data_seek($other_groups, 0);
                                                while($g = mysqli_fetch_assoc($other_groups)):
                                                ?>

                                                    <option value="<?php echo $g['id']; ?>">

                                                        <?php echo htmlspecialchars($g['name']); ?>

                                                    </option>

                                                <?php endwhile; ?>

                                            </select>

                                            <button
                                                type="submit"
                                                name="move_student"
                                                class="btn btn-sm btn-primary">

                                                Move

                                            </button>

                                        </form>

                                    </td>

                                    <td>

                                        <a
                                            href="edit.php?id=<?php echo $group_id; ?>&remove=<?php echo $member['id']; ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Remove this student from the group?');">

                                            <i class="bi bi-trash"></i>

                                        </a>

                                    </td>

                                </tr>

                                <?php endwhile; ?>

                            </tbody>

                        </table>

                    </div>

                    <hr class="my-5">

                    <h5 class="fw-bold mb-3">Add new member</h5>

                    <form method="POST" class="row g-3 align-items-end mb-4">

                        <div class="col-md-8">

                            <label class="form-label fw-bold">
                                Student
                            </label>

                            <select
                                name="student_id"
                                class="form-select"
                                required>

                                <option value="">Select student</option>

                                <?php while($student = mysqli_fetch_assoc($available_students)): ?>

                                    <option value="<?php echo $student['id']; ?>">

                                        <?php echo htmlspecialchars($student['name']); ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>

                        <div class="col-md-4">

                            <button
                                type="submit"
                                name="add_student"
                                class="btn btn-success w-100">

                                <i class="bi bi-plus-circle me-1"></i>
                                Add student

                            </button>

                        </div>

                    </form>

                    <div class="d-flex justify-content-between mt-4">

                        <a href="index.php" class="btn btn-secondary">

                            <i class="bi bi-arrow-left me-1"></i>
                            Back

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include '../../includes/footer.php'; ?>