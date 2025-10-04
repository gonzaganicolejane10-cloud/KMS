<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "Profiling";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$role = $_POST['role'];
$residentID = $_POST['residentID'];
$username = $_POST['username'];
$password = $_POST['password']; // Use plain text password

// Insert data based on the role
if ($role == 'Resident') {
    // Insert into resident_accounts table
    $sql = "INSERT INTO resident_accounts (residentID, username, password, role) VALUES ('$residentID', '$username', '$password', '$role')";
    if ($conn->query($sql) === TRUE) {
        header("Location: manage_resident_accounts.php?success=true");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} elseif ($role == 'Administrator') {
    // Insert into administrators table
    $sql = "INSERT INTO administrators (residentID, username, password, role) VALUES ('$residentID', '$username', '$password', '$role')";
    if ($conn->query($sql) === TRUE) {
        header("Location: manage_resident_accounts.php?success=true");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
