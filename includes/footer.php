<?php
// ============================================
// LMS Footer
// ============================================
?>

<footer class="mt-5"
        style="background:linear-gradient(90deg,#EDF8FD,#BFEAF8); border-top:1px solid #B7DFF0;">

    <div class="container py-5">

        <div class="row align-items-center">

            <!-- LMS Logo -->
            <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">

                <div class="d-flex align-items-center justify-content-center justify-content-md-start">

                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                         style="width:55px;height:55px;background:#0077B6;color:#fff;">

                        <i class="bi bi-mortarboard-fill fs-3"></i>

                    </div>

                    <div>

                        <h5 class="mb-2 fw-bold" style="color:#0077B6;">
                            Learning Management System
                        </h5>

                        <small style="color:#4F6F8F;">
                            AI-Powered Learning Platform
                        </small>

                    </div>

                </div>

            </div>

            <!-- Middle -->
            <div class="col-md-4 text-center mb-3 mb-md-0">

                <h6 class="fw-bold mb-2" style="color:#0077B6;">
                    Designed for Students & Professors
                </h6>

                <small style="color:#4F6F8F;">
                    Simple • Accessible • Intelligent
                </small>

            </div>

            <!-- Contact -->
            <div class="col-md-4 text-center text-md-end">

                <p class="mb-2" style="color:#005C99;">
                    <i class="bi bi-envelope-fill me-2"></i>
                    support@lms.com
                </p>

                <p class="mb-0" style="color:#005C99;">
                    <i class="bi bi-globe2 me-2"></i>
                    www.lms.com
                </p>

            </div>

        </div>

        <div class="text-center mt-5">

            <small style="color:#4F6F8F;">
                © <?php echo date("Y"); ?>
                Learning Management System. All Rights Reserved.
            </small>

        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<?php

if (
    isset($_SESSION["user_id"]) &&
    isset($_SESSION["role"]) &&
    $_SESSION["role"] === "student"
) {

?>

<!-- 1. Command registry loads first -->
<script src="/lms/accessibility/js/command.js"></script>

<!-- 2. Main accessibility script -->
<script src="/lms/accessibility/js/accessibility.js"></script>

<!-- 3. Page specific modules -->
<script src="/lms/accessibility/js/pages/dashboard.js"></script>
<script src="/lms/accessibility/js/pages/courses.js"></script>
<script src="/lms/accessibility/js/pages/course-view.js"></script>
<script src="/lms/accessibility/js/pages/join-course.js"></script>
<script src="/lms/accessibility/js/pages/assignments.js"></script>
<script src="/lms/accessibility/js/pages/assignment-view.js"></script>
<script src="/lms/accessibility/js/pages/assignment-submit.js"></script>
<script src="/lms/accessibility/js/pages/materials.js"></script>
<script src="/lms/accessibility/js/pages/material-view.js"></script>
<script src="/lms/accessibility/js/pages/announcements.js"></script>
<script src="/lms/accessibility/js/pages/groups.js"></script>

<!-- 4. Voice assistant engine loads last -->
<script src="/lms/accessibility/js/voice.js"></script>

<?php

}

?>

</body>
</html>