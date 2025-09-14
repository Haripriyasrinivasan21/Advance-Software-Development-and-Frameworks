<!-- Updated home.php -->
<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "travel");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch travel packages
$result = $conn->query("SELECT id, name, destination, price, rating, description, package_type FROM travel_packages");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iTrip - Home</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 30px 0;
        }
        
        .action-button {
            padding: 15px 30px;
            background-color: #0073e6;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
            text-align: center;
        }
        
        .support-button {
            background-color: #ff6600;
        }
        
        .action-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <div class="navbar">
        <a href="home.php" class="logo">iTrip</a>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="support.php">Customer Support</a></li>
        </ul>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Explore the World with iTrip</h1>
        <p>Discover amazing travel packages tailored just for you.</p>
    </section>
    
    <!-- Action Buttons -->
    <div class="action-buttons">
        
        <a href="support.php" class="action-button support-button">Customer Support</a>
    </div>

    <!-- Featured Travel Packages -->
    <section class="section">
        <h2>Featured Travel Packages</h2>
        <div class="card-container">
            <?php while ($row = $result->fetch_assoc()) { 
                // Generate image path based on package ID
                $imagePath = "../images/travel_packages/" . $row['id'] . ".jpg"; 
            ?>
                <div class="card">
                    <img src="<?= $imagePath ?>" alt="<?= $row['name'] ?>" class="package-image">
                    <h3><?= $row['name'] ?></h3>
                    <p><strong>Destination:</strong> <?= $row['destination'] ?></p>
                    <p><strong>Price:</strong> $<?= number_format($row['price'], 2) ?></p>
                    <p><strong>Rating:</strong> ⭐ <?= $row['rating'] ?></p>
                    <p><?= $row['description'] ?></p>
                    <button onclick="window.location.href='book.php?package_id=<?= $row['id'] ?>&package_name=<?= urlencode($row['name']) ?>'">
                        Book Now
                    </button>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 iTrip. All rights reserved.</p>
    </footer>

</body>
</html>