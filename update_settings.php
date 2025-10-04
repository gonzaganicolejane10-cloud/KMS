<?php
session_start();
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $username = $_POST['username'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_new_password = $_POST['confirm_new_password'];

    // Check if the new password and confirm password match
    if ($new_password !== $confirm_new_password) {
        echo "<script>alert('New passwords do not match.'); window.location.href='settings.php';</script>";
        exit();
    }

    // Get the current user's username from session (assuming the user is logged in)
    $logged_in_username = $_SESSION['username']; // Assuming the session stores the logged-in username
    $role = $_SESSION['role']; // Assuming the session also stores the user's role ('Administrator' or 'Resident')

    if ($role == 'Administrator') {
        // For administrator: check the current password in the 'administrators' table
        $sql = "SELECT * FROM administrators WHERE username = '$logged_in_username' AND password = '$current_password' LIMIT 1";
    } else {
        // For resident: check the current password in the 'resident_accounts' table
        $sql = "SELECT * FROM resident_accounts WHERE username = '$logged_in_username' AND password = '$current_password' LIMIT 1";
    }

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Update password based on the role
        if ($role == 'Administrator') {
            $update_sql = "UPDATE administrators SET password = '$new_password' WHERE username = '$logged_in_username'";
        } else {
            $update_sql = "UPDATE resident_accounts SET password = '$new_password' WHERE username = '$logged_in_username'";
        }

        if ($conn->query($update_sql) === TRUE) {
            // Redirect with success message
            echo "<script>alert('Password updated successfully!'); window.location.href='settings.php';</script>";
            exit();  // Stop further execution
        } else {
            echo "<script>alert('Error: " . $conn->error . "'); window.location.href='settings.php';</script>";
        }
    } else {
        echo "<script>alert('Current password is incorrect.'); window.location.href='settings.php';</script>";
    }
}

$conn->close();
?>
