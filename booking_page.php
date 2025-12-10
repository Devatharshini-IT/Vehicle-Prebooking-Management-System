<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vehicle_booking";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch feedback data
$feedbacks = [];
$sql = "SELECT name, feedback, submitted_at FROM feedback ORDER BY submitted_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $feedbacks[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book a Vehicle</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('https://images.unsplash.com/photo-1525609004556-c46c7d6cf023') no-repeat center center fixed;
            background-size: cover;
            text-align: center;
            color: white;
            margin: 0;
            padding: 0;
        }

        .box {
            background: rgba(0, 0, 0, 0.6);
            margin: 50px auto;
            padding: 40px;
            border-radius: 10px;
            max-width: 600px;
        }

        h1 {
            margin-bottom: 20px;
        }

        a.button {
            padding: 12px 25px;
            margin: 10px;
            background-color: #00c853;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 18px;
        }

        a.button:hover {
            background-color: #00b248;
        }

        .feedback-container {
            width: 80%;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            color: black;
        }

        .feedback {
            background: #f8f9fa;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
        }

        .feedback strong {
            color: #007bff;
        }
    </style>
</head>
<body>

<div class="box">
    <h1>Welcome to Vehicle Booking</h1>
    <p>Start your booking process below.</p>
    <a href="http://localhost/vehicle_booking/booking.php" class="button">Book Now</a>
    <a href="http://localhost/vehicle_booking/logout.php" class="button">Logout</a>
</div>

<!-- Feedback Section -->
<div class="feedback-container">
    <h3>User Feedback</h3>
    <?php if (count($feedbacks) > 0): ?>
        <?php foreach ($feedbacks as $feedback): ?>
            <div class="feedback">
                <strong><?php echo htmlspecialchars($feedback['name']); ?></strong> (<?php echo $feedback['submitted_at']; ?>)
                <p><?php echo htmlspecialchars($feedback['feedback']); ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No feedback available yet. Be the first to leave a review!</p>
    <?php endif; ?>
</div>

</body>
</html>
