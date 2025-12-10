<?php
// Check if form is submitted with user_id
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['user_id'])) {
    $user_id = intval($_POST['user_id']);

    // Database connection
    $conn = new mysqli("localhost", "root", "", "vehicle_booking");

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Optional: Check if user exists
    $check = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $check->bind_param("i", $user_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Delete user
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
    }

    $check->close();
    $conn->close();

    // Redirect to booking page
    header("http://localhost/vehicle_booking/booking.php");
    exit();
} else {
    echo "Invalid request.";
}
