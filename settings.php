<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Barangay ProfilePlus</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Sidebar and navigation styling */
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

        /* Container for the 2-column layout */
        .container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            justify-items: center;
            align-items: flex-start;
            min-height: 70vh;
            margin-top: 20px;
            background-color: #f4f4f4;
            padding: 20px;
        }

        /* Profile settings and feedback form adjustments */
        .settings-form, .feedback-form {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 450px;
        }

        .settings-form div, .feedback-form div {
            margin-bottom: 20px;
        }

        .settings-form input, .feedback-form textarea {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .settings-form label, .feedback-form label {
            font-size: 16px;
            margin-bottom: 5px;
            display: block;
        }

        .settings-form button, .feedback-form button {
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        .settings-form .buttons button,
        .feedback-form .buttons button {
            width: 48%;
        }

        .settings-form button {
            background-color: #3498db;
            color: white;
        }

        .settings-form button:hover {
            background-color: #2980b9;
        }

        .feedback-form button {
            background-color: #3498db;
            color: white;
        }

        .feedback-form button:hover {
            background-color: #2980b9;
        }

        .cancel-button {
            background-color: #e74c3c;
            color: white;
        }

        .cancel-button:hover {
            background-color: #c0392b;
        }

        h3 {
            text-align: center;
            color: #333;
        }

        .rating {
            margin-top: 10px;
        }

        .rating label {
            font-size: 14px;
        }

        .rating input[type="radio"] {
            margin-right: 5px;
        }

        .rating-description {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            margin-top: 5px;
            text-align: center;
        }

    </style>
</head>
<body>
<div class="dashboard">
    <div class="sidebar">
        <img src="logo.png" class="logo-sidebar">
        <h2>Barangay ProfilePlus</h2>
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
            <li><a href="manage_residents.php"><i class="fas fa-users"></i> Manage Residents</a></li>
            <li><a href="analytics.php"><i class="fas fa-chart-pie"></i> Analytics</a></li>
            <li><a href="settings.php" class="active"><i class="fas fa-cogs"></i> Settings</a></li>
        </ul>
        <div class="logout">
            <a href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    <div class="main-content">
        <h1>Settings</h1>

        <div class="container">
            <!-- Profile Settings Form (Left Column) -->
            <form id="settings-form" class="settings-form" method="POST" action="update_settings.php">
                <h3><i class="fas fa-user"></i> Profile Settings</h3>
                <div>
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username" required>
                </div>
                <div>
                    <label for="current_password">Current Password:</label>
                    <input type="password" id="current_password" name="current_password" placeholder="Enter current password" required>
                </div>
                <div>
                    <label for="new_password">New Password:</label>
                    <input type="password" id="new_password" name="new_password" placeholder="Enter new password">
                </div>
                <div>
                    <label for="confirm_new_password">Confirm New Password:</label>
                    <input type="password" id="confirm_new_password" name="confirm_new_password" placeholder="Confirm new password">
                </div>
                <div class="buttons">
                    <button type="submit"><i class="fas fa-save"></i> Save Changes</button>
                    <button type="button" onclick="window.location.href='dashboard.php'" class="cancel-button"><i class="fas fa-times"></i> Cancel</button>
                </div>
            </form>

            <!-- Resident Feedback Submission Form (Right Column) -->
            <div class="feedback-form">
                <h3>Submit Your Feedback</h3>
                <form action="submit_feedback.php" method="POST">
                    <input type="hidden" name="residentID" value="<?php echo $residentID; ?>">

                    <div class="rating">
                        <label for="rating">Rate Us:</label>
                        <input type="radio" name="rating" value="5" id="rating-5" required> 5
                        <input type="radio" name="rating" value="4" id="rating-4"> 4
                        <input type="radio" name="rating" value="3" id="rating-3"> 3
                        <input type="radio" name="rating" value="2" id="rating-2"> 2
                        <input type="radio" name="rating" value="1" id="rating-1"> 1
                    </div>

                    <div class="rating-description">
                        <span>5. Excellent</span>
                        <span>4. Good</span>
                        <span>3. Average</span>
                        <span>2. Below Average</span>
                        <span>1. Poor</span>
                    </div>

                    <div>
                        <label for="feedback">Your Feedback:</label>
                        <textarea id="feedback" name="feedback" placeholder="Write your feedback here..." required></textarea>
                    </div>
                    <div class="buttons">
                        <button type="submit"><i class="fas fa-paper-plane"></i> Submit </button>
                        <button type="button" onclick="window.location.href='dashboard.php'" class="cancel-button"><i class="fas fa-times"></i> Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
