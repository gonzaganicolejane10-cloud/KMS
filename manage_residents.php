<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Residents - Barangay ProfilePlus</title>
    <link rel="stylesheet" href="manage_residents.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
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

        .form-group {
            margin-bottom: 15px;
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
            display: flex;
            justify-content: space-between;
        }
        
    </style>
    <script>
        function calculateAge() {
            const dob = document.getElementById('dateOfBirth').value;
            if (dob) {
                const today = new Date();
                const birthDate = new Date(dob);
                let age = today.getFullYear() - birthDate.getFullYear();
                const monthDiff = today.getMonth() - birthDate.getMonth();
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                document.getElementById('age').value = age;
            }
        }
    </script>
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <img src="logo.png" class="logo-sidebar">
            <h2>Barangay ProfilePlus</h2>
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="manage_residents.php" class="active"><i class="fas fa-users"></i> Manage Residents</a></li>
                <li><a href="analytics.php"><i class="fas fa-chart-pie"></i> Analytics</a></li>
                <li><a href="settings.php"><i class="fas fa-cogs"></i> Settings</a></li>
            </ul>
            <div class="logout">
                <a href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="main-content">
            <h1>Manage Residents</h1>
            <div class="form-container">
                <form action="saveRecord.php" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="photo">Upload Photo (optional)</label>
                        <input type="file" id="photo" name="photo">
                    </div>

                    <div class="form-group form-row">
                    <div class="form-group-inline">
                        <label for="lastName">Last Name*</label>
                        <input type="text" id="lastName" name="lastName" required>
                    </div>
                    <div class="form-group-inline">
                        <label for="firstName">First Name*</label>
                        <input type="text" id="firstName" name="firstName" required>
                    </div>
                    <div class="form-group-inline">
                        <label for="middleName">Middle Name*</label>
                        <input type="text" id="middleName" name="middleName">
                    </div>
                    </div>

                    <div class="form-group form-row">
    <div class="form-group-inline gender-group">
        <label>Sex*</label>
        <div class="gender-options">
            <label><input type="radio" name="gender" value="Male" required> Male</label>
            <label><input type="radio" name="gender" value="Female" required> Female</label>
        </div>
    </div>

                    <div class="form-group-inline">
                        <label for="civilStatus">Civil Status*</label>
                <select id="civilStatus" name="civilStatus" required>
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Widowed">Widowed</option>
                        <option value="Divorced">Divorced</option>
                </select>
                    </div>
                    <div class="form-group-inline">
                        <label for="dateOfBirth">Date of Birth*</label>
                        <input type="date" id="dateOfBirth" name="dateOfBirth" required onchange="calculateAge()">
                    </div>
                    <div class="form-group-inline">
                        <label for="age">Age*</label>
                        <input type="number" id="age" name="age" readonly>
                    </div>
                    </div>

                    <div class="form-group form-row">
                    <div class="form-group-inline">
                        <label for="address">Address*</label>
                        <input type="text" id="address" name="address" required>
                    </div>

                    <div class="form-group form-row">
                    <div class="form-group-inline checkbox-group">
                        <label>
                            <input type="checkbox" id="livingWithParents" name="livingWithParents">
                            Living with Parents
                        </label>
                    </div>

                    <div class="form-group-inline checkbox-group">
                        <label>
                            <input type="checkbox" id="soloParent" name="soloParent" value="1">
                            Solo Parent
                        </label>
                    </div>

                    <div class="form-group-inline checkbox-group">
                        <label>
                            <input type="checkbox" id="pwd" name="pwd" value="1">
                            PWD
                        </label>
                    </div>
                </div>
                        </div>
                        <div class="form-group form-row">
                        <div class="form-group-inline checkbox-group">
                            <label>
                                <input type="checkbox" id="outOfSchoolYouth" name="outOfSchoolYouth" value="1">
                                Out of School Youth
                            </label>
                        </div>
                        <div class="form-group-inline checkbox-group">
                            <label>
                                <input type="checkbox" id="ofw" name="ofw" value="1">
                                OFW
                            </label>
                        </div>
                        <div class="form-group-inline checkbox-group">
                            <label>
                                <input type="checkbox" id="voter" name="voter" value="1">
                                Voter
                            </label>
                        </div>
                    </div>
<div class="form-group form-row">
    <div class="form-group-inline">
        <label for="religion">Religion*</label>
        <input type="text" id="religion" name="religion">
    </div>

    <div class="form-group-inline">
        <label for="educationalAttainment">Educational Attainment*</label>
        <input type="text" id="educationalAttainment" name="educationalAttainment">
    </div>

    <div class="form-group-inline">
    <label for="employmentStatus">Employment Status*</label>
<select id="employmentStatus" name="employmentStatus" required>
    <option value="Employed">Employed</option>
    <option value="Unemployed">Unemployed</option>
    <option value="Student">Student</option>
    <option value="None">None</option>
</select>

    </div>
</div>


<div class="form-group form-row">
    <div class="form-group-inline">
        <label for="occupation">Occupation (if employed)</label>
        <input type="text" id="occupation" name="occupation">
    </div>

    <div class="form-group-inline">
        <label for="monthlyIncome">Monthly Income (if applicable)</label>
        <div class="input-wrapper">
            <i class="fas fa-peso-sign"></i>
            <input type="number" id="monthlyIncome" name="monthlyIncome" placeholder="Enter amount">
        </div>
    </div>

    <div class="form-group-inline">
        <label for="householdNumber">Household Number*</label>
        <input type="number" id="householdNumber" name="householdNumber">
    </div>
</div>
<div class="form-group form-row">
    <div class="form-group-inline">
        <label for="dateOfMarriage">Date of Marriage (if applicable)</label>
        <input type="date" id="dateOfMarriage" name="dateOfMarriage">
    </div>

    <div class="form-group-inline">
        <label for="toilet">Toilet*</label>
        <select id="toilet" name="toilet">
        <option value="Flush toilet w/septic tank">Flush toilet w/septic tank</option>
        <option value="Pour flush toilet w/septic tank">Pour flush toilet w/septic tank</option>
        <option value="Dug pit toilet">Dug pit toilet</option>
        <option value="No toilet">No toilet</option>
        <option value="Shared toilet">Shared toilet</option>
        </select>
    </div>

    <div class="form-group-inline">
        <label for="waterLine">Water Line*</label>
        <select id="waterLine" name="waterLine">
        <option value="Level 1 - Gripo">Level 1 - Gripo</option>
        <option value="Level 2 - Communal Faucet">Level 2 - Communal Faucet</option>
        <option value="Level 3 - W/PDA">Level 3 - W/PDA</option>
        </select>
    </div>
</div>

                   <!-- Parent Information Section -->
<h3>Parent Information (Emergency Contact)</h3>

<div class="form-row">
    <!-- Mother's Information -->
    <div class="form-left">
        <div class="form-group-inline">
            <label for="motherLastName">Mother's Last Name</label>
            <input type="text" id="motherLastName" name="motherLastName">
        </div>

        <div class="form-group-inline">
            <label for="motherFirstName">Mother's First Name</label>
            <input type="text" id="motherFirstName" name="motherFirstName">
        </div>

        <div class="form-group-inline">
            <label for="motherMiddleName">Mother's Middle Name</label>
            <input type="text" id="motherMiddleName" name="motherMiddleName">
        </div>

        <div class="form-group-inline">
            <label for="motherPhone">Mother's Phone</label>
            <input type="text" id="motherPhone" name="motherPhone" placeholder="N/A (if no number)">
        </div>
    </div>

    <!-- Father's Information -->
    <div class="form-right">
        <div class="form-group-inline">
            <label for="fatherLastName">Father's Last Name</label>
            <input type="text" id="fatherLastName" name="fatherLastName">
        </div>

        <div class="form-group-inline">
            <label for="fatherFirstName">Father's First Name</label>
            <input type="text" id="fatherFirstName" name="fatherFirstName">
        </div>

        <div class="form-group-inline">
            <label for="fatherMiddleName">Father's Middle Name</label>
            <input type="text" id="fatherMiddleName" name="fatherMiddleName">
        </div>

        <div class="form-group-inline">
            <label for="fatherPhone">Father's Phone</label>
            <input type="text" id="fatherPhone" name="fatherPhone" placeholder="N/A (if no number)">
        </div>
    </div>
</div>  
<!-- Resident ID and Contact Information -->
<!-- Resident ID, Contact Number, Email Address, and Zone -->
<h3>Resident Information</h3>
<div class="form-row">
    <!-- Resident ID and Contact Details -->
    <div class="form-left">
        <div class="form-group-inline">
            <label for="residentID">Resident ID*</label>
            <input type="text" id="residentID" name="residentID" required>
        </div>

        <div class="form-group-inline">
            <label for="contactNumber">Contact Number*</label>
            <input type="text" id="contactNumber" name="contactNumber">
        </div>
    </div>

    <!-- Email Address, Zone, and Membership -->
    <div class="form-right">
        <div class="form-group-inline">
            <label for="emailAddress">Email Address*</label>
            <input type="email" id="emailAddress" name="emailAddress">
        </div>

        <div class="form-group-inline">
            <label for="zone">Zone*</label>
            <select id="zone" name="zone" required>
                <option value="Zone 1">Zone 1</option>
                <option value="Zone 2">Zone 2</option>
                <option value="Zone 3">Zone 3</option>
                <option value="Zone 4">Zone 4</option>
                <option value="Zone 5">Zone 5</option>
                <option value="Zone 6">Zone 6</option>
                <option value="Zone 7">Zone 7</option>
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
    <button type="button" class="btn-cancel" onclick="window.location.href='dashboard.php';">Cancel</button>
    <button type="submit" class="btn-submit">Submit</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>