<?php
// billing.php - INSERT + debug version
session_start();

// show all errors (temporary — useful while debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB connection
$conn = new mysqli("localhost", "root", "", "vehicle_booking");
if ($conn->connect_error) {
    die("DB Connect failed: " . $conn->connect_error);
}

// Only run when form posts data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Basic POST validation (adjust names if your form uses different names)
    if (empty($_POST['vehicle_name']) || empty($_POST['vehicle_rate']) || empty($_POST['pickup_date']) || empty($_POST['return_date'])) {
        echo "<div style='color:red;'>Required POST data missing. Please submit from the availability form.</div>";
        // stop further execution so you can see message
    } else {
        $vehicle_name = $conn->real_escape_string($_POST['vehicle_name']);
        $rate = floatval($_POST['vehicle_rate']);
        $pickup_date = $_POST['pickup_date'];
        $return_date = $_POST['return_date'];

        // calculate days (at least 1)
        $days = (strtotime($return_date) - strtotime($pickup_date)) / (60 * 60 * 24);
        $days = max(1, intval($days));
        $total = $rate * $days;

        // Provide sensible defaults for missing IDs so your existing booking table works
        $user_id = 1;    // change when login exists
        $vehicle_id = 1; // optional: you can map vehicle_name -> id later
        $driver_id = 1;
        $status = 'Booked';

        // Prepared statement to avoid SQL issues and show errors
        $sql = "INSERT INTO booking (user_id, vehicle_id, driver_id, pickup_date, return_date, total_days, total_amount, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            echo "<div style='color:red;'>Prepare failed: " . htmlspecialchars($conn->error) . "</div>";
        } else {
            $stmt->bind_param("iiissids", $user_id, $vehicle_id, $driver_id, $pickup_date, $return_date, $days, $total, $status);
            $exec = $stmt->execute();
            if ($exec) {
                // success — you can redirect to payment or show message
                echo "<div style='color:green;'>Booking stored successfully. Total: ₹" . htmlspecialchars($total) . "</div>";

                // optional: prevent duplicate insert on page refresh. store inserted id in session
                $_SESSION['last_booking_id'] = $stmt->insert_id;

                // redirect to payment (uncomment if you want auto-redirect)
                header("Location: select_payment.php");
                exit();
            } else {
                echo "<div style='color:red;'>Execute failed: " . htmlspecialchars($stmt->error) . "</div>";
            }
            $stmt->close();
        }
    }
}
// If not POST, do nothing (page will render as normal)
?>
