<?php
// Database connection settings
$host = 'localhost'; // Change if your database is hosted elsewhere
$dbname = 'attendance_db'; // Change to your database name
$username = 'root'; // Change to your database username
$password = ''; // Change to your database password

// Create a connection to the database
$conn = new mysqli($host, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the data from the POST request
$qr_data = isset($_POST['qr_data']) ? $_POST['qr_data'] : '';
$eventsDropdown = isset($_POST['eventsDropdown']) ? $_POST['eventsDropdown'] : '';
$timeDropdown = isset($_POST['timeDropdown']) ? $_POST['timeDropdown'] : '';

// Prepare and bind the SQL statement
$stmt = $conn->prepare("INSERT INTO attendance (qr_data, event, time) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $qr_data, $eventsDropdown, $timeDropdown);

// Execute the statement
if ($stmt->execute()) {
    echo "Attendance recorded successfully.";
} else {
    echo "Error recording attendance: " . $stmt->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>