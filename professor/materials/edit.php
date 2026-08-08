<?php
// ============================================
// Professor - Edit Material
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

$material_id = (int)$_GET["id"];
$professor_id = $_SESSION["user_id"];

$title = "";
$course_id = "";

$title_error = "";
$course_error = "";
$file_error = "";
$error = "";

// Load Courses
$sql = "SELECT id, title
        FROM courses
        WHERE professor_id = ?
        ORDER BY title";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $professor_id);

mysqli_stmt_execute($stmt);

$courses = mysqli_stmt_get_result($stmt);

mysqli_stmt_close($stmt);

// Load Material
$sql = "SELECT materials.*
        FROM materials
        INNER JOIN courses
        ON materials.course_id = courses.id
        WHERE materials.id = ?
        AND courses.professor_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $material_id,
    $professor_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {

    header("Location: index.php");
    exit();

}

$material = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

$title = $material["title"];
$course_id = $material["course_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $course_id = (int)$_POST["course_id"];

    if (empty($title)) {
        $title_error = "Title is required.";
    }

    if ($course_id <= 0) {
        $course_error = "Select a course.";
    }

    $filename = $material["filename"];
    $filepath = $material["filepath"];

    if (
        isset($_FILES["material"]) &&
        $_FILES["material"]["error"] == 0
    ) {

        $allowed = [
            "pdf","doc","docx",
            "ppt","pptx",
            "xls","xlsx",
            "txt","zip",
            "jpg","jpeg","png"
        ];

        $extension = strtolower(pathinfo(
            $_FILES["material"]["name"],
            PATHINFO_EXTENSION
        ));

        if (!in_array($extension,$allowed)) {

            $file_error = "Invalid file type.";

        } else {

            $newName = time()."_".uniqid().".".$extension;

            $uploadFolder="../../uploads/materials/";

            if(!is_dir($uploadFolder)){
                mkdir($uploadFolder,0777,true);
            }

            $newPath=$uploadFolder.$newName;

            if(move_uploaded_file($_FILES["material"]["tmp_name"],$newPath)){

                if(file_exists("../../".$filepath)){
                    unlink("../../".$filepath);
                }

                $filename=$_FILES["material"]["name"];
                $filepath="uploads/materials/".$newName;

            }else{

                $file_error="Unable to upload file.";

            }

        }

    }

    if(
        empty($title_error) &&
        empty($course_error) &&
        empty($file_error)
    ){

        $sql="UPDATE materials
              SET
                course_id=?,
                title=?,
                filename=?,
                filepath=?
              WHERE id=?";

        $stmt=mysqli_prepare($conn,$sql);

        mysqli_stmt_bind_param(
            $stmt,
            "isssi",
            $course_id,
            $title,
            $filename,
            $filepath,
            $material_id
        );

        if(mysqli_stmt_execute($stmt)){

            $_SESSION["success"]="Material updated successfully.";

            mysqli_stmt_close($stmt);

            header("Location: index.php");
            exit();

        }else{

            $error="Unable to update material.";

        }

        mysqli_stmt_close($stmt);

    }

}

include "../../includes/header.php";
?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">

<div class="card-header bg-warning">

<h3 class="mb-0">

<i class="bi bi-pencil-square"></i>

Edit Material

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

                                Course

                            </label>

                            <select
                                name="course_id"
                                class="form-select <?php echo (!empty($course_error)) ? 'is-invalid' : ''; ?>">

                                <option value="">Select Course</option>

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
                                class="form-control <?php echo (!empty($title_error)) ? 'is-invalid' : ''; ?>"
                                value="<?php echo htmlspecialchars($title); ?>">

                            <?php if(!empty($title_error)): ?>

                                <div class="invalid-feedback">

                                    <?php echo $title_error; ?>

                                </div>

                            <?php endif; ?>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Current File

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?php echo htmlspecialchars($material["filename"]); ?>"
                                readonly>

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-bold">

                                Replace File (Optional)

                            </label>

                            <input
                                type="file"
                                name="material"
                                class="form-control <?php echo (!empty($file_error)) ? 'is-invalid' : ''; ?>">

                            <?php if(!empty($file_error)): ?>

                                <div class="invalid-feedback">

                                    <?php echo $file_error; ?>

                                </div>

                            <?php endif; ?>

                            <div class="form-text">

                                Leave empty to keep the current file.

                            </div>

                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="index.php" class="btn btn-secondary">

                                <i class="bi bi-arrow-left"></i>

                                Back

                            </a>

                            <button
                                type="submit"
                                class="btn btn-warning">

                                <i class="bi bi-check-circle"></i>

                                Update Material

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "../../includes/footer.php"; ?>