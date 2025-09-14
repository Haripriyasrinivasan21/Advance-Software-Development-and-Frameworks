<!-- support_success.php -->
<?php
session_start();

// Retrieve ticket ID from session
$ticket_id = $_SESSION['ticket_id'] ?? null;
$email = $_SESSION['email'] ?? null;

// Clear the session variables
unset($_SESSION['ticket_id']);
unset($_SESSION['email']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Request Submitted - iTrip</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .support-success {
            background: #e6ffe6;
            padding: 20px;
            border: 1px solid #00cc00;
            border-radius: 5px;
            margin: 20px 0;
            text-align: center;
        }
        .ticket-details {
            background: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 20px 0;
        }
        .ticket-id {
            font-size: 24px;
            color: #0073e6;
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <a href="home.php" class="logo">iTrip</a>
    <ul>
        <li><a href="home.php">Home</a></li>

        <li><a href="support.php">Customer Support</a></li>
    </ul>
</div>

<div class="booking-container">
    <div class="support-success">
        <h2>Support Request Successfully Submitted!</h2>
        <p>Thank you for contacting iTrip Customer Support. We have received your request and will respond as soon as possible.</p>
    </div>
    
    <?php if ($ticket_id && $email): ?>
    <div class="ticket-details">
        <h3>Your Ticket Information</h3>
        <p>Please save the following information to track your request:</p>
        <p><strong>Ticket ID:</strong> <span class="ticket-id"><?= $ticket_id ?></span></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
        <p>You can check the status of your ticket at any time by visiting our Support page.</p>
    </div>
    <?php endif; ?>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="home.php" style="padding: 10px 20px; background-color: #0073e6; color: white; text-decoration: none; border-radius: 5px;">Return to Home</a>
        <a href="support.php" style="padding: 10px 20px; background-color: #555; color: white; text-decoration: none; border-radius: 5px; margin-left: 10px;">Submit Another Request</a>
    </div>
</div>

<footer>
    <p>&copy; 2025 iTrip. All rights reserved.</p>
</footer>

</body>
</html>