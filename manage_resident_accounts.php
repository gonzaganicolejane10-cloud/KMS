<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Resident Accounts - Barangay ProfilePlus</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* General styles */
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

        /* Form and Section Styling */
        .user-form, .overview-form, .users-form {
            margin-bottom: 20px;
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 5px;
            background-color: #f9f9f9;
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
        }

        .user-form h2, .overview-form h2, .users-form h2 {
            text-align: center;
            font-size: 1.5em;
        }

        .form-group {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .form-item {
            width: 23%;
            display: flex;
            flex-direction: column;
        }

        .form-item label {
            margin-bottom: 5px;
            font-weight: bold;
            text-align: center;
        }

        .form-item input,
        .form-item select {
            padding: 8px;
            font-size: 1em;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 100%;
        }

        .form-buttons {
            text-align: center;
            margin-top: 20px;
        }

        .form-buttons button {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            cursor: pointer;
        }

        .form-buttons button:hover {
            background-color: #0056b3;
        }

        /* Success Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 600px;
            text-align: center;
            border-radius: 8px;
        }

        .close-btn {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            position: absolute;
            top: 10px;
            right: 25px;
            cursor: pointer;
        }

        .close-btn:hover,
        .close-btn:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        /* Button Group Styles */
        .button-group {
            display: flex;
            justify-content: flex-start;
            gap: 10px;
            margin-bottom: 20px;
        }

        .button-group button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            cursor: pointer;
        }

        .button-group button:hover {
            background-color: #0056b3;
        }

        .button-group .active {
            background-color: #28a745;
        }

        /* Section Visibility */
        .section {
            display: none;
        }

        .section.active {
            display: block;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        table th {
            background-color: #f4f4f4;
            font-weight: bold;
        }

        /* Styled Delete Button similar to other buttons but in red */
        .delete-btn {
            padding: 10px 20px;
            background-color: #ff4d4d; /* Red color for delete */
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .delete-btn i {
            margin-right: 5px;
        }

        .delete-btn:hover {
            background-color: #e60000; /* Darker red on hover */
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
                <li><a href="admin_analytics.php" class="active"><i class="fas fa-chart-pie"></i> Analytics</a></li>
                <li><a href="post_announcements.php"><i class="fas fa-bullhorn"></i> Post Announcements</a></li>
                <li><a href="review_feedbacks.php"><i class="fas fa-comments"></i> Review Feedbacks</a></li>
            </ul>
            <div class="logout">
                <a href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        
        <div class="main-content">
            <h1>Manage Resident Accounts</h1>

            <!-- Button Group -->
            <div class="button-group">
                <button class="active" onclick="showSection('add-user')">Add User</button>
                <button onclick="showSection('admin-overview')">Admin Accounts</button>
                <button onclick="showSection('resident-overview')">Resident Accounts</button>
            </div>

            <!-- Add User Section -->
            <div id="add-user" class="section active">
                <div class="user-form">
                    <h2>Add User</h2>
                    <form action="save_resident_account.php" method="POST">
                        <div class="form-group">
                            <div class="form-item">
                                <label for="role">User Role</label>
                                <select id="role" name="role" required>
                                    <option value="Resident">Resident</option>
                                    <option value="Administrator">Administrator</option>
                                </select>
                            </div>
                            <div class="form-item">
                                <label for="residentID">Resident ID</label>
                                <input type="text" id="residentID" name="residentID" required>
                            </div>
                            <div class="form-item">
                                <label for="username">Username</label>
                                <input type="text" id="username" name="username" required>
                            </div>
                            <div class="form-item">
                                <label for="password">Password</label>
                                <input type="password" id="password" name="password" required>
                            </div>
                        </div>
                        <div class="form-buttons">
                            <button type="submit"><i class="fas fa-save"></i> Save / Publish</button>
                        </div>
                    </form>
                </div>
            </div>

<!-- Admin Overview Section -->
<div id="admin-overview" class="section">
    <div class="overview-form">
        <h2>Admin Accounts Overview</h2>
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Password</th> <!-- Added Password column -->
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Database connection for fetching admin accounts
                $conn = new mysqli("localhost", "root", "", "Profiling");

                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Query to fetch admin accounts
                $sql = "SELECT id, username, role, password FROM administrators";
                $result = $conn->query($sql);

                // Check if there are results
                if ($result->num_rows > 0) {
                    // Output each admin account
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>" . htmlspecialchars($row['username']) . "</td>
                                <td>" . htmlspecialchars($row['role']) . "</td>
                                <td>" . htmlspecialchars($row['password']) . "</td> <!-- Display password -->
                                <td class='actions'>
                                    <button type='button' class='delete-btn' onclick='showDeleteConfirmation({$row['id']})'><i class='fas fa-trash-alt'></i> Delete</button>
                                    <form class='delete-form' action='delete_admin_account.php' method='POST' style='display:none'>
                                        <input type='hidden' name='adminID' value='{$row['id']}' />
                                    </form>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No admin accounts found.</td></tr>";
                }

                // Close the connection
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
</div>


            <!-- Resident Overview Section -->
            <div id="resident-overview" class="section">
                <div class="users-form">
                    <h2>Resident Accounts</h2>
                    <table>
                        <tr>
                            <th>User Role</th>
                            <th>Resident ID</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>Action</th>
                        </tr>
                        <?php
                        $conn = new mysqli("localhost", "root", "", "Profiling");
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }

                        $sql = "SELECT * FROM resident_accounts";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                    <td>{$row['role']}</td>
                                    <td>{$row['residentID']}</td>
                                    <td>{$row['username']}</td>
                                    <td>{$row['password']}</td>
                                    <td>
                                        <button type='button' class='delete-btn' onclick='showDeleteConfirmation({$row['residentID']})'><i class='fas fa-trash-alt'></i> Delete</button>
                                        <form class='delete-form' action='delete_resident_account.php' method='POST' style='display:none'>
                                            <input type='hidden' name='residentID' value='{$row['residentID']}' />
                                        </form>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>No users found.</td></tr>";
                        }
                        $conn->close();
                        ?>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeSuccessModal();">&times;</span>
            <h2>Success!</h2>
            <p>Account created successfully.</p>
            <button onclick="closeSuccessModal();">Close</button>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteConfirmationModal" class="modal">
        <div class="modal-content">
            <h2>Are you sure you want to delete this account?</h2>
            <button id="confirmDelete" onclick="confirmDeleteAction();">Confirm</button>
            <button onclick="closeDeleteModal();">Cancel</button>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        let deleteForm = null; // To store the form for deletion

        // Show Section Function
        function showSection(sectionId) {
            document.querySelectorAll('.section').forEach(section => {
                section.classList.remove('active');
            });
            document.getElementById(sectionId).classList.add('active');
        }

        // Show delete confirmation modal
        function showDeleteConfirmation(residentId) {
            deleteForm = document.querySelector(`.delete-form input[value="${residentId}"]`).closest('.delete-form');
            document.getElementById('deleteConfirmationModal').style.display = 'block';
        }

        // Close delete modal
        function closeDeleteModal() {
            document.getElementById('deleteConfirmationModal').style.display = 'none';
        }

        // Confirm delete action and submit the form
        function confirmDeleteAction() {
            if (deleteForm) {
                deleteForm.submit(); // Submit the form to delete the account
            }
            closeDeleteModal();
        }

        // Success Modal after account creation
        window.onload = function () {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('success') && urlParams.get('success') === 'true') {
        document.getElementById('successModal').style.display = 'block';
    }
};


        function closeSuccessModal() {
            document.getElementById('successModal').style.display = 'none';
        }
    </script>
</body>
</html>
