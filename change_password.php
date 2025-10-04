<?php
session_start();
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

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $username = $_POST['username'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate new password and confirmation
    if ($new_password !== $confirm_password) {
        // Return error if passwords don't match
        $response['error'] = "The new password and confirmation do not match.";
        echo json_encode($response);
        exit();
    }

    // Fetch user from the database
    $sql = "SELECT * FROM resident_accounts WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify the current password
        if ($current_password === $user['password']) {
            // Update the password in the database
            $update_sql = "UPDATE resident_accounts SET password = ? WHERE username = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("ss", $new_password, $username);

            if ($update_stmt->execute()) {
                // Return success if password is updated
                $response['success'] = "Your password has been updated successfully.";
                echo json_encode($response);
                exit();
            } else {
                // Return error if update fails
                $response['error'] = "Failed to update password. Please try again.";
                echo json_encode($response);
                exit();
            }
        } else {
            // Return error if current password is incorrect
            $response['error'] = "The current password is incorrect.";
            echo json_encode($response);
            exit();
        }
    } else {
        // Return error if user not found
        $response['error'] = "User not found.";
        echo json_encode($response);
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>
