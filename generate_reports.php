<?php
// Enable error reporting for debugging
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
            grid-template-columns: repeat(3, 1fr); /* 3 equal columns */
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

        .edit-btn {
            padding: 5px 10px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        .edit-btn:hover {
            background-color: #218838;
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
                <li><a href="admin_analytics.php"><i class="fas fa-chart-pie"></i> Analytics</a></li>
                <li><a href="post_announcements.php"><i class="fas fa-bullhorn"></i> Post Announcements</a></li>
                <li><a href="review_feedbacks.php"><i class="fas fa-comments"></i> Review Feedbacks</a></li>
            </ul>
            <div class="logout">
                <a href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="main-content">
            <h1>Generate Reports</h1>
            <div class="form-container">
                <!-- Filter Form -->
                <form method="GET" action="generate_reports.php">
                <div class="form-group">
    <label for="zone">Zone:</label>
    <select name="zone" id="zone">
        <option value="">All</option>
        <option value="Zone 1">Zone 1</option>
        <option value="Zone 2">Zone 2</option>
        <option value="Zone 3">Zone 3</option>
        <option value="Zone 4">Zone 4</option>
        <option value="Zone 5">Zone 5</option>
        <option value="Zone 6">Zone 6</option>
        <option value="Zone 7">Zone 7</option>
    </select>
</div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="gender">Gender:</label>
                            <select name="gender" id="gender">
                                <option value="">All</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="civilStatus">Civil Status:</label>
                            <select name="civilStatus" id="civilStatus">
                                <option value="">All</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="voter">Voter Status:</label>
                            <select name="voter" id="voter">
                                <option value="">All</option>
                                <option value="1">Voter</option>
                                <option value="0">Non-Voter</option>
                            </select>
                        </div>
                        <div class="form-group">
                        <label for="employmentStatus">Employment Status:</label>
<select name="employmentStatus" id="employmentStatus">
    <option value="">All</option>
    <option value="Employed">Employed</option>
    <option value="Unemployed">Unemployed</option>
    <option value="Student">Student</option>
    <option value="None">None</option>
</select>

                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="toilet">Toilet Type:</label>
                            <select name="toilet" id="toilet">
                                <option value="">All</option>
                                <option value="Flush toilet w/septic tank">Flush toilet w/septic tank</option>
                                <option value="Pour flush toilet w/septic tank">Pour flush toilet w/septic tank</option>
                                <option value="Dug pit toilet">Dug pit toilet</option>
                                <option value="No toilet">No toilet</option>
                                <option value="Shared toilet">Shared toilet</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="waterLine">Water Line:</label>
                            <select name="waterLine" id="waterLine">
                                <option value="">All</option>
                                <option value="Level 1 - Gripo">Level 1 - Gripo</option>
                                <option value="Level 2 - Communal Faucet">Level 2 - Communal Faucet</option>
                                <option value="Level 3 - W/PDA">Level 3 - W/PDA</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="ageFrom">Age From:</label>
                            <input type="number" name="ageFrom" id="ageFrom" min="0" value="0">
                        </div>
                        <div class="form-group">
                            <label for="ageTo">Age To:</label>
                            <input type="number" name="ageTo" id="ageTo" min="0" value="100">
                        </div>
                    </div>
                    <div class="form-group-buttons">
                        <button type="submit">Search</button>
                        <button type="reset">Clear</button>
                        <a href="generate_pdf.php?<?php echo http_build_query($_GET); ?>" target="_blank">
                            <button type="button">Print PDF</button>
                        </a>
                    </div>
                </form>

                <!-- Results Table -->
                <div class="table-container">
                    <?php
                    $sql = "SELECT * FROM resident_data WHERE 1=1";

                    // Add zone filter
if (isset($_GET['zone']) && $_GET['zone'] != "") {
    $zone = $conn->real_escape_string($_GET['zone']);
    $sql .= " AND zone = '$zone'";
}


                    // Add gender filter
                    if (isset($_GET['gender']) && $_GET['gender'] != "") {
                        $gender = $conn->real_escape_string($_GET['gender']);
                        $sql .= " AND gender = '$gender'";
                    }

                    // Add civil status filter
                    if (isset($_GET['civilStatus']) && $_GET['civilStatus'] != "") {
                        $civilStatus = $conn->real_escape_string($_GET['civilStatus']);
                        $sql .= " AND civilStatus = '$civilStatus'";
                    }

                    // Add age range filter
                    if (isset($_GET['ageFrom']) && isset($_GET['ageTo'])) {
                        $ageFrom = intval($_GET['ageFrom']);
                        $ageTo = intval($_GET['ageTo']);
                        $sql .= " AND age BETWEEN $ageFrom AND $ageTo";
                    }

                    // Add voter status filter
                    if (isset($_GET['voter']) && $_GET['voter'] != "") {
                        $voter = intval($_GET['voter']);
                        $sql .= " AND voter = $voter";
                    }

                    // Add employment status filter
                    if (isset($_GET['employmentStatus']) && $_GET['employmentStatus'] != "") {
                        $employmentStatus = $conn->real_escape_string($_GET['employmentStatus']);
                        $sql .= " AND employmentStatus = '$employmentStatus'";
                    }

                    // Add toilet filter
                    if (isset($_GET['toilet']) && $_GET['toilet'] != "") {
                        $toilet = $conn->real_escape_string($_GET['toilet']);
                        $sql .= " AND toilet = '$toilet'";
                    }

                    // Add waterLine filter
                    if (isset($_GET['waterLine']) && $_GET['waterLine'] != "") {
                        $waterLine = $conn->real_escape_string($_GET['waterLine']);
                        $sql .= " AND waterLine = '$waterLine'";
                    }

                    // Query the database
                    $result = $conn->query($sql);

                    // Check if there are results
                    if ($result->num_rows > 0) {
                        echo "<table>";
                        echo "<tr>";
                        // Display column headers
                        $fields = $result->fetch_fields();
                        foreach ($fields as $field) {
                            echo "<th>" . htmlspecialchars($field->name ?? '') . "</th>";
                        }
                        echo "<th>Action</th>";  // Add action column for Edit
                        echo "</tr>";

                        // Display rows
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            foreach ($row as $value) {
                                echo "<td>" . htmlspecialchars($value ?? '') . "</td>";
                            }

                            // Add Edit button with link to edit.php
                            $residentID = $row['residentID'];
                            echo "<td><a href='edit_resident.php?residentID=$residentID' class='edit-btn'>Edit</a></td>";
                            echo "</tr>";
                        }
                        echo "</table>";
                    } else {
                        echo "<p>No records found.</p>";
                    }

                    // Close database connection
                    $conn->close();
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
