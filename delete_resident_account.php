<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "Profiling");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the residentID is provided
if (isset($_POST['residentID'])) {
    $residentID = $_POST['residentID'];  // Updated to match the correct form name

    // Prepare the delete query
    $sql = "DELETE FROM resident_accounts WHERE residentID = ?";  // Updated to match the column name

    // Prepare statement
    $stmt = $conn->prepare($sql);

    // Bind parameters
    $stmt->bind_param("i", $residentID);  // Ensure it's treated as an integer (ID is generally an integer)

    // Execute the statement
    if ($stmt->execute()) {
        // Redirect back to the manage resident accounts page with a success message
        header("Location: manage_resident_accounts.php?delete=success");
    } else {
        // If there was an error, redirect back with an error message
        header("Location: manage_resident_accounts.php?delete=error");
    }

    // Close the statement and connection
    $stmt->close();
} else {
    // If no residentID is provided, redirect back with an error message
    header("Location: manage_resident_accounts.php?delete=error");
}

$conn->close();
?>
