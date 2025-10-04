<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "Profiling");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the form data
$event_name = $_POST['event_name'];
$event_date = $_POST['event_date'];

// Prepare the SQL statement
$stmt = $conn->prepare("INSERT INTO announcements (event_name, event_date) VALUES (?, ?)");
$stmt->bind_param("ss", $event_name, $event_date); // "ss" means two string parameters

// Execute the query
if ($stmt->execute()) {
    echo "<script>alert ('Announcement posted successfully!')</script>";
} else {
    echo "<script>alert ('Error posting announcement:" . $stmt->error . "');</script>";
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
