<!-- process_support.php -->
<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "travel");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $booking_id = !empty($_POST['booking_id']) ? $_POST['booking_id'] : NULL;
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $status = 'new';
    
    // Insert support ticket
    $stmt = $conn->prepare("INSERT INTO support_tickets (user_name, email, booking_id, subject, message, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $booking_id, $subject, $message, $status);
    
    if ($stmt->execute()) {
        $ticket_id = $stmt->insert_id;
        $stmt->close();
        
        // Start a session to carry values to the success page
        session_start();
        $_SESSION['ticket_id'] = $ticket_id;
        $_SESSION['email'] = $email;
        
        // Redirect to confirmation
        header("Location: support_success.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}

$conn->close();
?>