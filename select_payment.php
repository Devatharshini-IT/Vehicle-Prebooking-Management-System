<?php
// Receive POST data
$vehicle_name = $_POST['vehicle_name'];
$vehicle_rate = $_POST['vehicle_rate'];
$pickup_date = $_POST['pickup_date'];
$return_date = $_POST['return_date'];
$total_amount = $_POST['total_amount'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Payment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('https://i.pinimg.com/736x/1d/31/cc/1d31cc2d1340aa2f079e39b72f927e81.jpg') no-repeat center center fixed;
            background-size: cover;
            padding: 40px;
            text-align: center;
        }
        .box {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
        }
        button {
            padding: 15px 30px;
            margin: 20px;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .gpay {
            background: #0f9d58;
            color: white;
        }
        .gpay:hover {
            background: #0b8043;
        }
        .cod {
            background: #f57c00;
            color: white;
        }
        .cod:hover {
            background: #ef6c00;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>Select Payment Method</h2>
        <p><strong>Total to Pay:</strong> ₹<?= $total_amount ?></p>

        <!-- Payment form -->
        <form action="payment_success.php" method="POST">
            <input type="hidden" name="vehicle_name" value="<?= $vehicle_name ?>">
            <input type="hidden" name="vehicle_rate" value="<?= $vehicle_rate ?>">
            <input type="hidden" name="pickup_date" value="<?= $pickup_date ?>">
            <input type="hidden" name="return_date" value="<?= $return_date ?>">
            <input type="hidden" name="total_amount" value="<?= $total_amount ?>">

            <!-- Payment method buttons -->
            <button type="submit" name="payment_method" value="gpay" class="gpay">Pay with GPay</button>
            <button type="submit" name="payment_method" value="cod" class="cod">Cash on Delivery</button>
        </form>
    </div>
</body>
</html>
