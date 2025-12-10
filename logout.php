<!-- logout.php -->
<?php
session_start();
session_destroy();
header("Location: http://localhost/vehicle_booking/index.php"); // redirect to homepage or login page
exit;
