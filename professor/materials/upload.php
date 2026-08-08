<?php
// ============================================
// Professor - Upload Material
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

$professor_id = $_SESSION["user_id"];

$title = "";
$course_id = "";

$title_error = "";
$course_error = "";
$file_error = "";
$error = "";

// Load professor courses
$sql = "SELECT id, title
        FROM courses
        WHERE professor_id = ?
        ORDER BY title ASC";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $professor_id);

mysqli_stmt_execute($stmt);

$courses = mysqli_stmt_get_result($stmt);

mysqli_stmt_close($stmt);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $course_id = (int)$_POST["course_id"];

    if (empty($title)) {
        $title_error = "Material title is required.";
    }

    if ($course_id <= 0) {
        $course_error = "Please select a course.";
    }

    if (
    !isset($_FILES["material"]) ||
    empty($_FILES["material"]["name"][0])
) {
    $file_error = "Please choose at least one file.";
}

    if (
        empty($title_error) &&
        empty($course_error) &&
        empty($file_error)
    ) {

        $allowed = [
    "pdf",
    "doc",
    "docx",
    "ppt",
    "pptx",
    "xls",
    "xlsx",
    "txt",
    "zip",
    "jpg",
    "jpeg",
    "png"
];

$uploadFolder = "../../uploads/materials/";

if (!is_dir($uploadFolder)) {
    mkdir($uploadFolder, 0777, true);
}

$totalUploaded = 0;

foreach ($_FILES["material"]["name"] as $key => $filename) {

    if ($_FILES["material"]["error"][$key] != 0) {
        continue;
    }

    $tmp = $_FILES["material"]["tmp_name"][$key];

    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if (!in_array($extension, $allowed)) {
        continue;
    }

    $newName = time() . "_" . uniqid() . "_" . $key . "." . $extension;

    $filepath = $uploadFolder . $newName;

    if (move_uploaded_file($tmp, $filepath)) {

        $dbPath = "uploads/materials/" . $newName;

        $sql = "INSERT INTO materials
                (
                    course_id,
                    title,
                    filename,
                    filepath
                )
                VALUES
                (
                    ?,
                    ?,
                    ?,
                    ?
                )";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "isss",
            $course_id,
            $title,
            $filename,
            $dbPath
        );

        if (mysqli_stmt_execute($stmt)) {
            $totalUploaded++;
        }

        mysqli_stmt_close($stmt);
    }
}

if ($totalUploaded > 0) {

    $_SESSION["success"] = $totalUploaded . " material(s) uploaded successfully.";

    header("Location: index.php");

    exit();

} else {

    $error = "No files were uploaded.";

}

        $filename = $_FILES["material"]["name"];
        $tmp = $_FILES["material"]["tmp_name"];

        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed)) {

            $file_error = "File type is not allowed.";

        } else {

            $newName = time() . "_" . uniqid() . "." . $extension;

            $uploadFolder = "../../uploads/materials/";

            if (!is_dir($uploadFolder)) {
                mkdir($uploadFolder, 0777, true);
            }

            $filepath = $uploadFolder . $newName;

            if (move_uploaded_file($tmp, $filepath)) {

                $dbPath = "uploads/materials/" . $newName;

                $sql = "INSERT INTO materials
                        (
                            course_id,
                            title,
                            filename,
                            filepath
                        )
                        VALUES
                        (
                            ?,
                            ?,
                            ?,
                            ?
                        )";

                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $stmt,
                    "isss",
                    $course_id,
                    $title,
                    $filename,
                    $dbPath
                );

                if (mysqli_stmt_execute($stmt)) {

                    $_SESSION["success"] = "Material uploaded successfully.";

                    mysqli_stmt_close($stmt);

                    header("Location: index.php");
                    exit();

                } else {

                    $error = "Database error.";

                }

                mysqli_stmt_close($stmt);

            } else {

                $file_error = "Unable to upload file.";

            }

        }

    }

}

include "../../includes/header.php";
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h3 class="mb-0">

                        <i class="bi bi-upload"></i>

                        Upload Material

                    </h3>

                </div>

                <div class="card-body">

                    <?php if(!empty($error)): ?>

                        <div class="alert alert-danger">

                            <?php echo $error; ?>

                        </div>

                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                                                <div class="mb-3">

                            <label class="form-label fw-bold">

                                Select Course

                            </label>

                            <select
                                name="course_id"
                                class="form-select <?php echo (!empty($course_error)) ? 'is-invalid' : ''; ?>">

                                <option value="">Choose Course</option>

                                <?php while($course = mysqli_fetch_assoc($courses)): ?>

                                    <option
                                        value="<?php echo $course["id"]; ?>"
                                        <?php echo ($course_id == $course["id"]) ? "selected" : ""; ?>>

                                        <?php echo htmlspecialchars($course["title"]); ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                            <?php if(!empty($course_error)): ?>

                                <div class="invalid-feedback">

                                    <?php echo $course_error; ?>

                                </div>

                            <?php endif; ?>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Material Title

                            </label>

                            <input
                                type="text"
                                name="title"
                                value="<?php echo htmlspecialchars($title); ?>"
                                class="form-control <?php echo (!empty($title_error)) ? 'is-invalid' : ''; ?>"
                                maxlength="150">

                            <?php if(!empty($title_error)): ?>

                                <div class="invalid-feedback">

                                    <?php echo $title_error; ?>

                                </div>

                            <?php endif; ?>

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-bold">

                                Choose File

                            </label>

                           <input
    type="file"
    name="material[]"
    multiple
    class="form-control <?php echo (!empty($file_error)) ? 'is-invalid' : ''; ?>">

                            <?php if(!empty($file_error)): ?>

                                <div class="invalid-feedback">

                                    <?php echo $file_error; ?>

                                </div>

                            <?php endif; ?>

                            <div class="form-text">

                                Allowed:
                                PDF, DOC, DOCX, PPT, PPTX,
                                XLS, XLSX, TXT, ZIP,
                                JPG, JPEG, PNG

                            </div>

                        </div>

                        <div class="d-flex justify-content-between">

                            <a
                                href="index.php"
                                class="btn btn-secondary">

                                <i class="bi bi-arrow-left"></i>

                                Back

                            </a>

                            <button
                                type="submit"
                                class="btn btn-primary">

                                <i class="bi bi-upload"></i>

                                Upload Material

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "../../includes/footer.php"; ?>