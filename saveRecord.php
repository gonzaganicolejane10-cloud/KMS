<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$database = "Profiling";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize form data
    $firstName = $conn->real_escape_string($_POST['firstName']);
    $middleName = $conn->real_escape_string($_POST['middleName']);
    $lastName = $conn->real_escape_string($_POST['lastName']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $civilStatus = $conn->real_escape_string($_POST['civilStatus']);
    $dateOfBirth = $_POST['dateOfBirth'];
    $age = intval($_POST['age']);
    $address = $conn->real_escape_string($_POST['address']);
    $livingWithParents = isset($_POST['livingWithParents']) ? 1 : 0;
    $religion = $conn->real_escape_string($_POST['religion']);
    $educationalAttainment = $conn->real_escape_string($_POST['educationalAttainment']);
    $employmentStatus = $conn->real_escape_string($_POST['employmentStatus']);
    $occupation = $conn->real_escape_string($_POST['occupation']);
    $monthlyIncome = intval($_POST['monthlyIncome']);
    $householdNumber = intval($_POST['householdNumber']);
    $motherLastName = $conn->real_escape_string($_POST['motherLastName']);
    $motherFirstName = $conn->real_escape_string($_POST['motherFirstName']);
    $motherMiddleName = $conn->real_escape_string($_POST['motherMiddleName']);
    $motherPhone = $conn->real_escape_string($_POST['motherPhone']);
    $fatherLastName = $conn->real_escape_string($_POST['fatherLastName']);
    $fatherFirstName = $conn->real_escape_string($_POST['fatherFirstName']);
    $fatherMiddleName = $conn->real_escape_string($_POST['fatherMiddleName']);
    $fatherPhone = $conn->real_escape_string($_POST['fatherPhone']);
    $residentID = $conn->real_escape_string($_POST['residentID']);
    $contactNumber = $conn->real_escape_string($_POST['contactNumber']);
    $emailAddress = $conn->real_escape_string($_POST['emailAddress']);
    $zone = $conn->real_escape_string($_POST['zone']);
    $membership = isset($_POST['membership']) ? implode(', ', $_POST['membership']) : null;

    // Additional fields
    $soloParent = isset($_POST['soloParent']) ? 1 : 0;
    $pwd = isset($_POST['pwd']) ? 1 : 0;
    $outOfSchoolYouth = isset($_POST['outOfSchoolYouth']) ? 1 : 0;
    $ofw = isset($_POST['ofw']) ? 1 : 0;
    $waterLine = $conn->real_escape_string($_POST['waterLine']);
    $toilet = $conn->real_escape_string($_POST['toilet']);
    $voter = isset($_POST['voter']) ? 1 : 0;
    $dateOfMarriage = $_POST['dateOfMarriage'] ?? null;

    // Check if the resident already exists in the database
    $checkQuery = "SELECT * FROM resident_data WHERE residentID = '$residentID'";
    $checkResult = $conn->query($checkQuery);

    if ($checkResult->num_rows > 0) {
        echo "<script>alert('This resident has already submitted their data.'); window.location.href='manage_residents.php';</script>";
        exit();
    }

    // Handle the photo upload (if any)
    $photo = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
        $photo = $_FILES['photo']['name'];
        $targetDir = "uploads/";
        $targetFile = $targetDir . basename($photo);
        move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile);
        $photo = $targetFile;
    }

    // SQL query to insert data into the table
    $sql = "INSERT INTO resident_data (
                firstName, middleName, lastName, gender, civilStatus, dateOfBirth, age, address, 
                livingWithParents, religion, educationalAttainment, employmentStatus, occupation, 
                monthlyIncome, householdNumber, motherLastName, motherFirstName, motherMiddleName, 
                motherPhone, fatherLastName, fatherFirstName, fatherMiddleName, fatherPhone, 
                residentID, contactNumber, emailAddress, zone, membership, photo,
                soloParent, pwd, outOfSchoolYouth, ofw, waterLine, toilet, voter, dateOfMarriage
            ) 
            VALUES (
                '$firstName', '$middleName', '$lastName', '$gender', '$civilStatus', '$dateOfBirth', '$age', '$address', 
                '$livingWithParents', '$religion', '$educationalAttainment', '$employmentStatus', '$occupation', 
                '$monthlyIncome', '$householdNumber', '$motherLastName', '$motherFirstName', '$motherMiddleName', 
                '$motherPhone', '$fatherLastName', '$fatherFirstName', '$fatherMiddleName', '$fatherPhone', 
                '$residentID', '$contactNumber', '$emailAddress', '$zone', '$membership', '$photo',
                '$soloParent', '$pwd', '$outOfSchoolYouth', '$ofw', '$waterLine', '$toilet', '$voter', '$dateOfMarriage'
            )";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Resident data has been successfully saved.'); window.location.href='manage_residents.php';</script>";
    } else {
        echo "<script>alert('Error: " . $sql . "<br>" . $conn->error . "'); window.location.href='manage_residents.php';</script>";
    }

    // Close the database connection
    $conn->close();
}
?>
