<?php
// ============================================
// Student - Profile
// ============================================

session_start();

require_once "../../config.php";


if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "student") {

    header("Location: ../../login.php");
    exit();

}


$student_id = $_SESSION["user_id"];


$error = "";
$success = "";



// Get student data

$sql = "SELECT *
        FROM users
        WHERE id = ?";


$stmt=mysqli_prepare($conn,$sql);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $student_id
);


mysqli_stmt_execute($stmt);


$result=mysqli_stmt_get_result($stmt);


$user=mysqli_fetch_assoc($result);


mysqli_stmt_close($stmt);



$name=$user["name"];
$email=$user["email"];




if($_SERVER["REQUEST_METHOD"]=="POST"){


    $name=trim($_POST["name"]);


    if(empty($name)){


        $error="Name cannot be empty.";


    }else{


        $sql="UPDATE users
              SET name=?
              WHERE id=?";



        $stmt=mysqli_prepare($conn,$sql);



        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $name,
            $student_id
        );



        if(mysqli_stmt_execute($stmt)){


            $_SESSION["name"]=$name;


            $success="Profile updated successfully.";


        }else{


            $error="Unable to update profile.";

        }



        mysqli_stmt_close($stmt);


    }


}



include "../../includes/header.php";

?>


<div class="container py-5">


<div class="row justify-content-center">


<div class="col-lg-7">


<div class="card shadow">


<div class="card-header bg-primary text-white">


<h3>

<i class="bi bi-person-circle"></i>

My Profile

</h3>


</div>




<div class="card-body">


<?php if(!empty($success)): ?>


<div class="alert alert-success">

<?php echo $success; ?>

</div>


<?php endif; ?>



<?php if(!empty($error)): ?>


<div class="alert alert-danger">

<?php echo $error; ?>

</div>


<?php endif; ?>




<form method="POST">



<div class="mb-3">


<label class="form-label fw-bold">

Name

</label>


<input
type="text"
name="name"
class="form-control"
value="<?php echo htmlspecialchars($name); ?>"
required>


</div>




<div class="mb-3">


<label class="form-label fw-bold">

Email

</label>


<input
type="email"
class="form-control"
value="<?php echo htmlspecialchars($email); ?>"
readonly>


</div>




<div class="mb-4">


<label class="form-label fw-bold">

Role

</label>


<input
type="text"
class="form-control"
value="Student"
readonly>


</div>




<button type="submit"
class="btn btn-primary">


<i class="bi bi-save"></i>


Save Changes


</button>



<a href="../dashboard.php"
class="btn btn-secondary">


Back Dashboard


</a>



</form>



</div>


</div>


</div>


</div>


</div>



<?php include "../../includes/footer.php"; ?>