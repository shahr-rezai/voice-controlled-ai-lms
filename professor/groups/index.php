<?php
// ============================================
// Professor - Student Groups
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


// Load groups

$sql = "SELECT
            student_groups.id,
            student_groups.name,
            courses.title AS course_title,
            COUNT(group_members.id) AS members
        FROM student_groups
        INNER JOIN courses
            ON student_groups.course_id = courses.id
        LEFT JOIN group_members
            ON student_groups.id = group_members.group_id
        WHERE courses.professor_id = ?
        GROUP BY student_groups.id
        ORDER BY student_groups.id DESC";


$stmt = mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $professor_id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);


include "../../includes/header.php";

?>


<div class="container py-5">


<div class="d-flex justify-content-between align-items-center mb-4">


<h2>

<i class="bi bi-people"></i>

Student Groups

</h2>



<a href="create.php" class="btn btn-primary">


<i class="bi bi-plus-circle"></i>


Create Group


</a>


</div>



<?php if(isset($_SESSION["success"])): ?>


<div class="alert alert-success alert-dismissible fade show">


<?php

echo $_SESSION["success"];

unset($_SESSION["success"]);

?>


<button class="btn-close" data-bs-dismiss="alert"></button>


</div>


<?php endif; ?>



<?php if(isset($_SESSION["error"])): ?>


<div class="alert alert-danger alert-dismissible fade show">


<?php

echo $_SESSION["error"];

unset($_SESSION["error"]);

?>


<button class="btn-close" data-bs-dismiss="alert"></button>


</div>


<?php endif; ?>



<div class="card shadow-sm">


<div class="card-body p-0">


<table class="table table-hover align-middle mb-0">


<thead class="table-dark">


<tr>


<th>#</th>


<th>Group Name</th>


<th>Course</th>


<th>Members</th>


<th width="250">Actions</th>


</tr>


</thead>


<tbody>


<?php if(mysqli_num_rows($result)>0): ?>


<?php

$i=1;

while($row=mysqli_fetch_assoc($result)):

?>


<tr>


<td>

<?php echo $i++; ?>

</td>


<td>

<?php echo htmlspecialchars($row["name"]); ?>

</td>


<td>

<?php echo htmlspecialchars($row["course_title"]); ?>

</td>


<td>

<span class="badge bg-info">

<?php echo $row["members"]; ?>

</span>


</td>


<td>
                               <td>

<a
href="view.php?id=<?php echo $row["id"]; ?>"
class="btn btn-sm btn-success">

<i class="bi bi-eye"></i>

View

</a>

<a
href="add_members.php?id=<?php echo $row["id"]; ?>"
class="btn btn-sm btn-info">

<i class="bi bi-person-plus"></i>

Add Students

</a>


                            <a
                                href="edit.php?id=<?php echo $row["id"]; ?>"
                                class="btn btn-sm btn-warning">

                                <i class="bi bi-pencil-square"></i>

                                Edit

                            </a>


                            <a
                                href="delete.php?id=<?php echo $row["id"]; ?>"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this group?');">

                                <i class="bi bi-trash"></i>

                                Delete

                            </a>


                        </td>


                    </tr>


                    <?php endwhile; ?>


                <?php else: ?>


                    <tr>


                        <td colspan="5" class="text-center py-5">


                            <i class="bi bi-people display-4 text-secondary"></i>


                            <h5 class="mt-3">

                                No groups created yet.

                            </h5>


                            <a
                                href="create.php"
                                class="btn btn-primary mt-3">


                                <i class="bi bi-plus-circle"></i>

                                Create First Group


                            </a>


                        </td>


                    </tr>


                <?php endif; ?>


                </tbody>


            </table>


        </div>


    </div>


</div>



<?php include "../../includes/footer.php"; ?>