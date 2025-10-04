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

if (isset($_GET['residentID'])) {
    $residentID = $_GET['residentID'];

    // Fetch existing data for the resident
    $sql = "SELECT * FROM resident_data WHERE residentID = '$residentID'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $resident = $result->fetch_assoc();
    } else {
        die("Resident not found.");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and collect the new data
    $firstName = $conn->real_escape_string($_POST['firstName']);
    $lastName = $conn->real_escape_string($_POST['lastName']);
    $middleName = $conn->real_escape_string($_POST['middleName']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $civilStatus = $conn->real_escape_string($_POST['civilStatus']);
    $dateOfBirth = $conn->real_escape_string($_POST['dateOfBirth']);
    $age = $conn->real_escape_string($_POST['age']);
    $address = $conn->real_escape_string($_POST['address']);
    $religion = $conn->real_escape_string($_POST['religion']);
    $educationalAttainment = $conn->real_escape_string($_POST['educationalAttainment']);
    $employmentStatus = $conn->real_escape_string($_POST['employmentStatus']);
    $occupation = $conn->real_escape_string($_POST['occupation']);
    $monthlyIncome = $conn->real_escape_string($_POST['monthlyIncome']);
    $householdNumber = $conn->real_escape_string($_POST['householdNumber']);
    $toilet = $conn->real_escape_string($_POST['toilet']);
    $waterLine = $conn->real_escape_string($_POST['waterLine']);
    $residentID = $conn->real_escape_string($_POST['residentID']);

    // New fields for additional information
    $motherLastName = $conn->real_escape_string($_POST['motherLastName']);
    $motherFirstName = $conn->real_escape_string($_POST['motherFirstName']);
    $motherMiddleName = $conn->real_escape_string($_POST['motherMiddleName']);
    $motherPhone = $conn->real_escape_string($_POST['motherPhone']);
    $fatherLastName = $conn->real_escape_string($_POST['fatherLastName']);
    $fatherFirstName = $conn->real_escape_string($_POST['fatherFirstName']);
    $fatherMiddleName = $conn->real_escape_string($_POST['fatherMiddleName']);
    $fatherPhone = $conn->real_escape_string($_POST['fatherPhone']);
    $livingWithParents = isset($_POST['livingWithParents']) ? 1 : 0;
    $contactNumber = $conn->real_escape_string($_POST['contactNumber']);
    $emailAddress = $conn->real_escape_string($_POST['emailAddress']);
    $zone = $conn->real_escape_string($_POST['zone']);
    
    // Fixed: Ensure $membership is an array or an empty string if no checkboxes are selected
    $membership = isset($_POST['membership']) && is_array($_POST['membership']) ? implode(', ', $_POST['membership']) : '';

    $soloParent = isset($_POST['soloParent']) ? 1 : 0;
    $pwd = isset($_POST['pwd']) ? 1 : 0;
    $outOfSchoolYouth = isset($_POST['outOfSchoolYouth']) ? 1 : 0;
    $ofw = isset($_POST['ofw']) ? 1 : 0;
    $voter = isset($_POST['voter']) ? 1 : 0;
    $dateOfMarriage = !empty($_POST['dateOfMarriage']) ? $conn->real_escape_string($_POST['dateOfMarriage']) : null;

    // SQL to update the resident data
    $updateSQL = "UPDATE resident_data SET 
                    firstName = '$firstName',
                    lastName = '$lastName',
                    middleName = '$middleName',
                    gender = '$gender',
                    civilStatus = '$civilStatus',
                    dateOfBirth = '$dateOfBirth',
                    age = '$age',
                    address = '$address',
                    religion = '$religion',
                    educationalAttainment = '$educationalAttainment',
                    employmentStatus = '$employmentStatus',
                    occupation = '$occupation',
                    monthlyIncome = '$monthlyIncome',
                    householdNumber = '$householdNumber',
                    toilet = '$toilet',
                    waterLine = '$waterLine',
                    motherLastName = '$motherLastName',
                    motherFirstName = '$motherFirstName',
                    motherMiddleName = '$motherMiddleName',
                    motherPhone = '$motherPhone',
                    fatherLastName = '$fatherLastName',
                    fatherFirstName = '$fatherFirstName',
                    fatherMiddleName = '$fatherMiddleName',
                    fatherPhone = '$fatherPhone',
                    livingWithParents = '$livingWithParents',
                    contactNumber = '$contactNumber',
                    emailAddress = '$emailAddress',
                    zone = '$zone',
                    membership = '$membership',
                    soloParent = '$soloParent',
                    pwd = '$pwd',
                    outOfSchoolYouth = '$outOfSchoolYouth',
                    ofw = '$ofw',
                    voter = '$voter',
                    dateOfMarriage = '$dateOfMarriage'
                    WHERE residentID = '$residentID'";

    if ($conn->query($updateSQL) === TRUE) {
        echo "<script>alert('Resident data updated successfully'); window.location.href='generate_reports.php';</script>";
    } else {
        echo "<script>alert('Error updating data: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Reports - Barangay ProfilePlus</title>
    <link rel="stylesheet" href="manage_residents.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Your existing CSS */
        ul li a {
            display: flex;
            align-items: center;
            padding: 10px 15px;
        }

        ul li a i {
            margin-right: 10px;
        }

        .logout a {
            display: flex;
            align-items: center;
            padding: 10px 15px;
        }

        .logout a i {
            margin-right: 10px;
        }

        .form-container {
            margin-top: 20px;
        }

        .form-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 15px;
        }

        .form-group {
            flex: 1;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input, 
        .form-group select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }

        .form-group-buttons {
            display: grid;
            grid-template-columns: repeat(2, 1fr); 
            gap: 10px;
            margin-top: 20px;
        }

        .form-group-buttons button, 
        .form-group-buttons a {
            width: 100%; /* Ensure buttons take the full width of each grid cell */
            padding: 5px;
            text-align: center;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            
        }

        .form-group-buttons button:hover, 
        .form-group-buttons a:hover {
            background-color: #0056b3;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
        }
        </style>
</head>
<body>
<div class="dashboard">
        <div class="sidebar">
            <img src="logo.png" class="logo-sidebar">
            <h2>Barangay ProfilePlus</h2>
            <ul>
                <li><a href="admin_dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="manage_resident_accounts.php"><i class="fas fa-users"></i> Manage Resident Accounts</a></li>
                <li><a href="generate_reports.php"><i class="fas fa-file-alt"></i> Generate Reports</a></li>
                <li><a href="post_announcements.php"><i class="fas fa-bullhorn"></i> Post Announcements</a></li>
                <li><a href="review_feedbacks.php"><i class="fas fa-comments"></i> Review Feedbacks</a></li>
            </ul>
            <div class="logout">
                <a href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="main-content">
                <h1>Edit Resident</h1>
            <div class="form-container">
                    <form method="POST" action="edit_resident.php">
                <div class="form-group">
                <div class="form-group form-row">
    <div class="col-md-3">
        <label for="lastName">Last Name:</label>
        <input type="text" name="lastName" class="form-control" value="<?php echo $resident['lastName']; ?>"><br>
    </div>

    <div class="col-md-3">
        <label for="firstName">First Name:</label>
        <input type="text" name="firstName" class="form-control" value="<?php echo $resident['firstName']; ?>"><br>
    </div>

    <div class="col-md-3">
        <label for="middleName">Middle Name:</label>
        <input type="text" name="middleName" class="form-control" value="<?php echo $resident['middleName']; ?>"><br>
    </div>

    <div class="col-md-3">
        <label for="gender">Gender:</label>
        <select name="gender" class="form-control">
            <option value="Male" <?php if ($resident['gender'] == 'Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if ($resident['gender'] == 'Female') echo 'selected'; ?>>Female</option>
        </select>
    </div>
</div>
<div class="form-group form-row">
<div class="col-md-3">
        <label for="religion">Religion:</label>
        <input type="text" name="religion" class="form-control" value="<?php echo $resident['religion']; ?>">
    </div>
    <div class="col-md-3">
        <label for="civilStatus">Civil Status:</label>
        <select name="civilStatus" class="form-control">
            <option value="Single" <?php if ($resident['civilStatus'] == 'Single') echo 'selected'; ?>>Single</option>
            <option value="Married" <?php if ($resident['civilStatus'] == 'Married') echo 'selected'; ?>>Married</option>
            <option value="Widowed" <?php if ($resident['civilStatus'] == 'Widowed') echo 'selected'; ?>>Widowed</option>
            <option value="Separated" <?php if ($resident['civilStatus'] == 'Separated') echo 'selected'; ?>>Separated</option>
        </select>
    </div>

    <div class="col-md-3">
        <label for="dateOfBirth">Date of Birth:</label>
        <input type="date" name="dateOfBirth" class="form-control" value="<?php echo $resident['dateOfBirth']; ?>">
    </div>

    <div class="col-md-3">
        <label for="age">Age:</label>
        <input type="number" name="age" class="form-control" value="<?php echo $resident['age']; ?>">
    </div>
</div>

                <div class="form-group form-row">
                    <div class="form-group-inline">
                        <label for="address">Address:</label>
                        <input type="text" name="address" value="<?php echo $resident['address']; ?>"><br>
                    </div>
                </div>

                <div class="container">
    <!-- Row 1 -->
    <div class="form-group form-row">
    <div class="col-md-2 d-flex align-items-center justify-content-center">
        <label for="livingWithParents">Living with Parents:</label>
        <input type="checkbox" name="livingWithParents" <?php if ($resident['livingWithParents']) echo 'checked'; ?>>
    </div>
    <div class="col-md-2 d-flex align-items-center justify-content-center">
        <label for="soloParent">Solo Parent:</label>
        <input type="checkbox" name="soloParent" <?php if ($resident['soloParent']) echo 'checked'; ?>>
    </div>
    <div class="col-md-2 d-flex align-items-center justify-content-center">
        <label for="pwd">PWD:</label>
        <input type="checkbox" name="pwd" <?php if ($resident['pwd']) echo 'checked'; ?>>
    </div>
    <div class="col-md-2 d-flex align-items-center justify-content-center">
        <label for="outOfSchoolYouth">Out of School Youth:</label>
        <input type="checkbox" name="outOfSchoolYouth" <?php if ($resident['outOfSchoolYouth']) echo 'checked'; ?>>
    </div>
    <div class="col-md-2 d-flex align-items-center justify-content-center">
        <label for="ofw">OFW:</label>
        <input type="checkbox" name="ofw" <?php if ($resident['ofw']) echo 'checked'; ?>>
    </div>
    <div class="col-md-2 d-flex align-items-center justify-content-center">
        <label for="voter">Voter:</label>
        <input type="checkbox" name="voter" <?php if ($resident['voter']) echo 'checked'; ?>>
    </div>
</div>


<!-- Row 3 -->
<div class="form-group form-row">
    <div class="col-md-3">
        <label for="educationalAttainment">Educational Attainment:</label>
        <input type="text" name="educationalAttainment" class="form-control" value="<?php echo $resident['educationalAttainment']; ?>">
    </div>
    <div class="col-md-3">
    <label for="employmentStatus">Employment Status:</label>
<select name="employmentStatus" class="form-control">
    <option value="Employed" <?php if ($resident['employmentStatus'] == 'Employed') echo 'selected'; ?>>Employed</option>
    <option value="Unemployed" <?php if ($resident['employmentStatus'] == 'Unemployed') echo 'selected'; ?>>Unemployed</option>
    <option value="Student" <?php if ($resident['employmentStatus'] == 'Student') echo 'selected'; ?>>Student</option>
    <option value="None" <?php if ($resident['employmentStatus'] == 'None') echo 'selected'; ?>>None</option>
</select>

        </select>
    </div>
    <div class="col-md-3">
        <label for="occupation">Occupation:</label>
        <input type="text" name="occupation" class="form-control" value="<?php echo $resident['occupation']; ?>">
    </div>
    <div class="col-md-3">
        <label for="monthlyIncome">Monthly Income:</label>
        <input type="text" name="monthlyIncome" class="form-control" value="<?php echo $resident['monthlyIncome']; ?>">
    </div>
</div>

<div class="form-group form-row">
    <div class="col-md-4">
        <label for="householdNumber">Household Number:</label>
        <input type="number" name="householdNumber" class="form-control" value="<?php echo $resident['householdNumber']; ?>">
    </div>

    <div class="col-md-4">
        <label for="dateOfMarriage">Date of Marriage:</label>
        <input type="date" name="dateOfMarriage" class="form-control" value="<?php echo $resident['dateOfMarriage']; ?>">
    </div>

    <div class="col-md-4">
        <label for="toilet">Toilet Facility:</label>
        <select name="toilet" class="form-control">
            <option value="Flush toilet w/septic tank" <?php if ($resident['toilet'] == 'Flush toilet w/septic tank') echo 'selected'; ?>>Flush toilet w/septic tank</option>
            <option value="Pour flush toilet w/septic tank" <?php if ($resident['toilet'] == 'Pour flush toilet w/septic tank') echo 'selected'; ?>>Pour flush toilet w/septic tank</option>
            <option value="Dug pit toilet" <?php if ($resident['toilet'] == 'Dug pit toilet') echo 'selected'; ?>>Dug pit toilet</option>
            <option value="No toilet" <?php if ($resident['toilet'] == 'No toilet') echo 'selected'; ?>>No toilet</option>
            <option value="Shared toilet" <?php if ($resident['toilet'] == 'Shared toilet') echo 'selected'; ?>>Shared toilet</option>
        </select>
    </div>

    <div class="col-md-4">
        <label for="waterLine">Water Line:</label>
        <select name="waterLine" class="form-control">
            <option value="Level 1 - Gripo" <?php if ($resident['waterLine'] == 'Level 1 - Gripo') echo 'selected'; ?>>Level 1 - Gripo</option>
            <option value="Level 2 - Communal Faucet" <?php if ($resident['waterLine'] == 'Level 2 - Communal Faucet') echo 'selected'; ?>>Level 2 - Communal Faucet</option>
            <option value="Level 3 - W/PDA" <?php if ($resident['waterLine'] == 'Level 3 - W/PDA') echo 'selected'; ?>>Level 3 - W/PDA</option>
        </select>
    </div>
</div>

<h3>Parent's Information</h3>
<div class="form-row">
    <!-- Mother's Information -->
    <div class="col-md-3">
        <div class="form-group">
            <label for="motherLastName">Mother's Last Name:</label>
            <input type="text" name="motherLastName" class="form-control" value="<?php echo $resident['motherLastName']; ?>">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="motherFirstName">Mother's First Name:</label>
            <input type="text" name="motherFirstName" class="form-control" value="<?php echo $resident['motherFirstName']; ?>">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="motherMiddleName">Mother's Middle Name:</label>
            <input type="text" name="motherMiddleName" class="form-control" value="<?php echo $resident['motherMiddleName']; ?>">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="motherPhone">Mother's Phone:</label>
            <input type="text" name="motherPhone" class="form-control" value="<?php echo $resident['motherPhone']; ?>">
        </div>
    </div>
</div>

<div class="form-row">
    <!-- Father's Information -->
    <div class="col-md-3">
        <div class="form-group">
            <label for="fatherLastName">Father's Last Name:</label>
            <input type="text" name="fatherLastName" class="form-control" value="<?php echo $resident['fatherLastName']; ?>">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="fatherFirstName">Father's First Name:</label>
            <input type="text" name="fatherFirstName" class="form-control" value="<?php echo $resident['fatherFirstName']; ?>">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="fatherMiddleName">Father's Middle Name:</label>
            <input type="text" name="fatherMiddleName" class="form-control" value="<?php echo $resident['fatherMiddleName']; ?>">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="fatherPhone">Father's Phone:</label>
            <input type="text" name="fatherPhone" class="form-control" value="<?php echo $resident['fatherPhone']; ?>">
        </div>
    </div>
</div>


<div class="form-group-buttons">
    <!-- Left Column -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="residentID">Resident ID:</label>
            <input type="text" name="residentID" class="form-control" value="<?php echo $resident['residentID']; ?>" readonly>
        </div>
        <div class="form-group">
            <label for="contactNumber">Contact Number:</label>
            <input type="text" name="contactNumber" class="form-control" value="<?php echo $resident['contactNumber']; ?>">
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="emailAddress">Email Address:</label>
            <input type="email" name="emailAddress" class="form-control" value="<?php echo $resident['emailAddress']; ?>">
        </div>
        <div class="form-group">
            <label for="zone">Zone:</label>
            <select name="zone" class="form-control">
                <option value="Zone 1" <?php if($resident['zone'] == 'Zone 1') echo 'selected'; ?>>Zone 1</option>
                <option value="Zone 2" <?php if($resident['zone'] == 'Zone 2') echo 'selected'; ?>>Zone 2</option>
                <option value="Zone 3" <?php if($resident['zone'] == 'Zone 3') echo 'selected'; ?>>Zone 3</option>
                <option value="Zone 4" <?php if($resident['zone'] == 'Zone 4') echo 'selected'; ?>>Zone 4</option>
                <option value="Zone 5" <?php if($resident['zone'] == 'Zone 5') echo 'selected'; ?>>Zone 5</option>
                <option value="Zone 6" <?php if($resident['zone'] == 'Zone 6') echo 'selected'; ?>>Zone 6</option>
                <option value="Zone 7" <?php if($resident['zone'] == 'Zone 7') echo 'selected'; ?>>Zone 7</option>
            </select>
        </div>
        <h4>Are you a member of?</h4>
    <div class="form-group">
        <label><input type="checkbox" name="membership[]" value="4Ps"> 4Ps</label>
        <label><input type="checkbox" name="membership[]" value="SLP"> SLP</label>
        <label><input type="checkbox" name="membership[]" value="UCT"> UCT</label>
        <label><input type="checkbox" name="membership[]" value="N/A"> N/A</label>
    </div>
    </div>
</div>

                    <div class="form-group-buttons">
                        <button type="button" class="btn-cancel" onclick="window.location.href='generate_reports.php';">Cancel</button>
                        <button type="submit">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
