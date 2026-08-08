<?php
// ============================================
// LMS Header
// ============================================

?>

<a href="#main-content" class="visually-hidden-focusable">
    Skip to main content
</a>


<!DOCTYPE html>
<html lang="en">


<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">


    <title>LMS</title>


    <!-- Bootstrap 5 -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">


    <!-- Bootstrap Icons -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">


    <!-- LMS Custom CSS -->

    <link rel="stylesheet" href="/lms/assets/css/style.css">



    <!-- ========================================
         STUDENT ACCESSIBILITY CSS
         Loaded only for students
    ========================================= -->


    <?php

    if (
        isset($_SESSION["user_id"])
        &&
        isset($_SESSION["role"])
        &&
        $_SESSION["role"] === "student"
    ) {

    ?>

        <link rel="stylesheet" href="/lms/accessibility/css/accessibility.css">


    <?php

    }

    ?>


</head>



<body>



<!-- ============================================
     MAIN LMS NAVIGATION
============================================ -->


<nav class="navbar navbar-expand-lg sticky-top">


    <div class="container">


        <!-- Logo -->

        <a class="navbar-brand d-flex align-items-center gap-3"
           href="/lms/index.php">


            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width:42px; height:42px; background:#0077B6; color:#FFFFFF;">


                <i class="bi bi-mortarboard-fill"
                   style="font-size:22px; color:#FFFFFF;"></i>


            </div>



            <span style="color:#03045E; font-weight:800;">

                LearningHub

            </span>


        </a>




        <!-- Mobile Toggle -->


        <button class="navbar-toggler border-0"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation">


            <span class="navbar-toggler-icon"></span>


        </button>




        <div class="collapse navbar-collapse" id="navbarNav">


            <?php if (isset($_SESSION["user_id"])): ?>


                <ul class="navbar-nav mx-auto">
                                        <?php if ($_SESSION["role"] === "professor"): ?>


                        <!-- Professor Navigation -->


                        <li class="nav-item">

                            <a class="nav-link"
                               href="/lms/professor/dashboard.php">

                                <i class="bi bi-grid-1x2-fill me-1"></i>

                                Dashboard

                            </a>

                        </li>



                        <li class="nav-item">

                            <a class="nav-link"
                               href="/lms/professor/courses/index.php">

                                <i class="bi bi-book me-1"></i>

                                Courses

                            </a>

                        </li>



                        <li class="nav-item">

                            <a class="nav-link"
                               href="/lms/professor/materials/index.php">

                                <i class="bi bi-file-earmark-text me-1"></i>

                                Materials

                            </a>

                        </li>



                        <li class="nav-item">

                            <a class="nav-link"
                               href="/lms/professor/assignments/index.php">

                                <i class="bi bi-journal-check me-1"></i>

                                Assignments

                            </a>

                        </li>



                        <li class="nav-item">

                            <a class="nav-link"
                               href="/lms/professor/announcements/index.php">

                                <i class="bi bi-megaphone me-1"></i>

                                Announcements

                            </a>

                        </li>



                        <li class="nav-item">

                            <a class="nav-link"
                               href="/lms/professor/groups/index.php">

                                <i class="bi bi-people me-1"></i>

                                Groups

                            </a>

                        </li>



                        <li class="nav-item">

                            <a class="nav-link"
                               href="/lms/professor/submissions/index.php">

                                <i class="bi bi-file-earmark-check me-1"></i>

                                Submissions

                            </a>

                        </li>




                    <?php else: ?>


                        <!-- Student Navigation -->


                        <li class="nav-item">

                            <a class="nav-link"
                               href="/lms/student/dashboard.php">

                                <i class="bi bi-grid-1x2-fill me-1"></i>

                                Dashboard

                            </a>

                        </li>



                        <li class="nav-item">

                            <a class="nav-link"
                               href="/lms/student/courses/index.php">

                                <i class="bi bi-book me-1"></i>

                                Courses

                            </a>

                        </li>



                        <li class="nav-item">

                            <a class="nav-link"
                               href="/lms/student/materials/index.php">

                                <i class="bi bi-file-earmark-text me-1"></i>

                                Materials

                            </a>

                        </li>



                        <li class="nav-item">

                            <a class="nav-link"
                               href="/lms/student/assignments/index.php">

                                <i class="bi bi-journal-check me-1"></i>

                                Assignments

                            </a>

                        </li>



                        <li class="nav-item">

                            <a class="nav-link"
                               href="/lms/student/announcements/index.php">

                                <i class="bi bi-megaphone me-1"></i>

                                Announcements

                            </a>

                        </li>



                        <li class="nav-item">

                            <a class="nav-link"
                               href="/lms/student/groups/index.php">

                                <i class="bi bi-people me-1"></i>

                                Groups

                            </a>

                        </li>



                    <?php endif; ?>


                </ul>
                                <!-- User Menu -->

                <ul class="navbar-nav align-items-center">


                    <li class="nav-item me-3 d-none d-lg-block">

                        <span class="badge px-3 py-2"
                              style="background:#CAF0F8; color:#023E8A;">

                            <?php echo ucfirst($_SESSION["role"]); ?>

                        </span>

                    </li>



                    <li class="nav-item dropdown">


                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">


                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:38px; height:38px; background:#CAF0F8; color:#0077B6;">


                                <i class="bi bi-person-fill"></i>


                            </div>



                            <span style="font-weight:700; color:#03045E;">

                                <?php echo htmlspecialchars($_SESSION["name"]); ?>

                            </span>


                        </a>




                        <ul class="dropdown-menu dropdown-menu-end">


                            <li class="px-3 py-2">


                                <div style="font-weight:700; color:#03045E;">

                                    <?php echo htmlspecialchars($_SESSION["name"]); ?>

                                </div>


                                <small class="text-muted">

                                    <?php echo ucfirst($_SESSION["role"]); ?>

                                </small>


                            </li>



                            <li>

                                <hr class="dropdown-divider">

                            </li>



                            <li>


                                <?php if ($_SESSION["role"] === "professor"): ?>


                                    <a class="dropdown-item"
                                       href="/lms/professor/dashboard.php">

                                        <i class="bi bi-speedometer2 me-2"></i>

                                        Dashboard

                                    </a>


                                <?php else: ?>


                                    <a class="dropdown-item"
                                       href="/lms/student/dashboard.php">


                                        <i class="bi bi-speedometer2 me-2"></i>

                                        Dashboard


                                    </a>


                                <?php endif; ?>


                            </li>



                            <li>

                                <a class="dropdown-item text-danger"
                                   href="/lms/logout.php">


                                    <i class="bi bi-box-arrow-right me-2"></i>

                                    Logout


                                </a>

                            </li>


                        </ul>


                    </li>


                </ul>



            <?php else: ?>


                <!-- Guest Navigation -->


                <ul class="navbar-nav ms-auto align-items-center">


                    <li class="nav-item me-2">


                        <a class="btn btn-secondary px-4"
                           href="/lms/login.php">

                            Login

                        </a>


                    </li>



                    <li class="nav-item">


                        <a class="btn btn-primary px-4"
                           href="/lms/register.php">

                            Register

                        </a>


                    </li>


                </ul>



            <?php endif; ?>


        </div>


    </div>


</nav>



<!-- ============================================
     STUDENT ACCESSIBILITY BAR
     Appears only below header for students
============================================ -->


<?php

if (
    isset($_SESSION["user_id"])
    &&
    isset($_SESSION["role"])
    &&
    $_SESSION["role"] === "student"
) {

    include __DIR__ . '/../accessibility/accessibility_panel.php';

}

?>