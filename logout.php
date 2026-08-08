<?php
require __DIR__ . "/config.php";
session_destroy();
header("Location: /lms/login.php");
exit;
?>
