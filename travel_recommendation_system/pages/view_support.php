<!-- view_support.php -->
<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "travel");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$ticket_id = $_GET['id'] ?? null;
$email = $_GET['email'] ?? null;
$ticket = null;

if ($ticket_id && $email) {
    $stmt = $conn->prepare("SELECT * FROM support_tickets WHERE id = ? AND email = ?");
    $stmt->bind_param("is", $ticket_id, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $ticket = $result->fetch_assoc();
    }
    $stmt->close();
}

// Convert status to a more readable format
function formatStatus($status) {
    switch ($status) {
        case 'new': return 'New';
        case 'open': return 'Open';
        case 'in_progress': return 'In Progress';
        case 'resolved': return 'Resolved';
        case 'closed': return 'Closed';
        default: return ucfirst($status);
    }
}

// Get status color
function getStatusColor($status) {
    switch ($status) {
        case 'new': return '#ff9900'; // Orange
        case 'open': return '#0099ff'; // Blue
        case 'in_progress': return '#9900cc'; // Purple
        case 'resolved': return '#33cc33'; // Green
        case 'closed': return '#666666'; // Dark Gray
        default: return '#000000';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Support Request - iTrip</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .ticket-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            color: white;
            font-weight: bold;
        }
        .ticket-details {
            margin-top: 20px;
        }
        .ticket-details p {
            margin: 10px 0;
        }
        .message-box {
            background: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-top: 20px;
        }
        .not-found {
            background: #ffebeb;
            padding: 20px;
            border: 1px solid #ff9999;
            border-radius: 5px;
            text-align: center;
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
    <h2>Support Ticket Details</h2>
    
    <?php if ($ticket): ?>
        <div class="ticket-container">
            <h3>Ticket #<?= $ticket['id'] ?></h3>
            <span class="status-badge" style="background-color: <?= getStatusColor($ticket['status']) ?>">
                <?= formatStatus($ticket['status']) ?>
            </span>
            
            <div class="ticket-details">
                <p><strong>Subject:</strong> <?= htmlspecialchars($ticket['subject']) ?></p>
                <p><strong>Date Submitted:</strong> <?= date('F j, Y, g:i a', strtotime($ticket['created_at'])) ?></p>
                <p><strong>Last Updated:</strong> <?= date('F j, Y, g:i a', strtotime($ticket['updated_at'])) ?></p>
                
                <div class="message-box">
                    <h4>Your Message:</h4>
                    <p><?= nl2br(htmlspecialchars($ticket['message'])) ?></p>
                </div>
                
                <?php if ($ticket['status'] === 'resolved' || $ticket['status'] === 'closed'): ?>
                <div style="margin-top: 20px; text-align: center;">
                    <a href="reopen_ticket.php?id=<?= $ticket['id'] ?>&email=<?= urlencode($ticket['email']) ?>" 
                       style="padding: 10px 20px; background-color: #0073e6; color: white; text-decoration: none; border-radius: 5px;">
                       Reopen Ticket
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="not-found">
            <h3>Ticket Not Found</h3>
            <p>We couldn't find a ticket with the provided ID and email. Please check your information and try again.</p>
            <a href="support.php" style="display: inline-block; margin-top: 15px; padding: 10px 20px; background-color: #0073e6; color: white; text-decoration: none; border-radius: 5px;">Return to Support</a>
        </div>
    <?php endif; ?>
</div>

<footer>
    <p>&copy; 2025 iTrip. All rights reserved.</p>
</footer>

</body>
</html>