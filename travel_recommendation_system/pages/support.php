<!-- support.php -->
<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "travel");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch bookings for dropdown
$bookings = $conn->query("SELECT id, name, travel_date FROM bookings ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Support - iTrip</title>
    <link rel="stylesheet" href="../css/style.css">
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

<!-- Support Form Section -->
<div class="booking-container">
    <h2>Customer Support</h2>
    <p>Need help with your booking? Fill out the form below and our team will assist you.</p>
    
    <form action="process_support.php" method="POST" class="booking-form">
        <label for="name">Your Name:</label>
        <input type="text" id="name" name="name" placeholder="Enter your full name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Enter your email address" required>

        <label for="booking">Related Booking (Optional):</label>
        <select id="booking" name="booking_id">
            <option value="">Not related to a booking</option>
            <?php while ($row = $bookings->fetch_assoc()) { ?>
                <option value="<?= $row['id']; ?>"><?= htmlspecialchars($row['id'] . ' - ' . $row['name'] . ' (' . $row['travel_date'] . ')'); ?></option>
            <?php } ?>
        </select>

        <label for="subject">Subject:</label>
        <input type="text" id="subject" name="subject" placeholder="Brief description of your issue" required>

        <label for="message">Message:</label>
        <textarea id="message" name="message" placeholder="Please describe your issue in detail" rows="5" required></textarea>

        <button type="submit">Submit Support Request</button>
    </form>
</div>

<!-- Track Existing Request -->
<div class="booking-container" style="margin-top: 30px;">
    <h2>Track Your Support Request</h2>
    <p>Already submitted a request? Check its status here.</p>
    
    <form action="view_support.php" method="GET" class="booking-form">
        <label for="ticket_id">Ticket ID:</label>
        <input type="text" id="ticket_id" name="id" placeholder="Enter your ticket ID" required>

        <label for="ticket_email">Email:</label>
        <input type="email" id="ticket_email" name="email" placeholder="Enter the email used for submission" required>

        <button type="submit">Track Request</button>
    </form>
</div>

<footer>
    <p>&copy; 2025 iTrip. All rights reserved.</p>
</footer>

</body>
</html>