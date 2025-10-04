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

// Check if 'adminID' is set in POST request
if (isset($_POST['adminID'])) {
    $adminID = $_POST['adminID'];

    // SQL query to delete the admin account from the 'administrators' table
    $sql = "DELETE FROM administrators WHERE id = ?";

    // Prepare the statement
    if ($stmt = $conn->prepare($sql)) {
        // Bind parameters
        $stmt->bind_param("i", $adminID);

        // Execute the statement
        if ($stmt->execute()) {
            header("Location: manage_resident_accounts.php?success=true");
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
} else {
    echo "Admin ID is missing!";
}

// Close the connection
$conn->close();
?>
