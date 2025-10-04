<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "Profiling";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from the form
$residentID = $_POST['residentID'];
$rating = $_POST['rating'];
$feedback = $_POST['feedback'];

// Insert feedback into the database
$sql = "INSERT INTO feedbacks (residentID, rating, feedback, date_submitted) VALUES (?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iis", $residentID, $rating, $feedback);

if ($stmt->execute()) {
    // Success - show alert and stay on the same page
    echo "<script>alert('Feedback submitted successfully!'); window.location.href='dashboard.php';</script>";
} else {
    // Error - show alert
    echo "<script>alert('Error submitting feedback. Please try again later.'); window.location.href='dashboard.php';</script>";
}

$stmt->close();
$conn->close();
?>
