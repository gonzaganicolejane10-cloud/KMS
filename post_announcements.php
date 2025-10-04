<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "Profiling");

// Check if the delete request is made
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_sql = "DELETE FROM announcements WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        echo "<script>alert('Announcement deleted successfully!');</script>";
    } else {
        echo "<script>alert('Error deleting announcement: " . $stmt->error . "');</script>";
    }

    $stmt->close();
}

// Fetch existing announcements from the database
$sql = "SELECT * FROM announcements";
$result = $conn->query($sql);

$events = [];
while ($row = $result->fetch_assoc()) {
    $events[] = [
        'id' => $row['id'], // Add event id for deletion
        'title' => $row['event_name'],
        'start' => $row['event_date']
    ];
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Post Announcements - Barangay ProfilePlus</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"> <!-- Add Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@6.1.8/index.global.min.js"></script>
    <style>
        ul li a {
            display: flex;
            align-items: center;
            padding: 10px 15px;
        }

        ul li a i {
            margin-right: 10px;
        }

        .card h3 i {
            margin-right: 10px;
        }

        .card {
            margin: 15px 0;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .logout a {
            display: flex;
            align-items: center;
            padding: 10px 15px;
        }

        .logout a i {
            margin-right: 10px;
        }

        #calendar {
            max-width: 900px;
            margin: 30px auto;
            background-color: #fff;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .form-container {
            max-width: 900px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .form-row div {
            width: 48%;
        }

        .form-row label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .form-row input {
            width: 100%;
            padding: 8px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .form-row button {
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
        }

        .form-row button[type="submit"] {
            background-color: blue;
            color: white;
        }

        .form-row button.cancel {
            background-color: red;
            color: white;
        }

        .form-row button:hover {
            opacity: 0.9;
        }

        .form-row .cancel {
            background-color: red;
            margin-left: 10px;
        }

        .delete-btn {
            color: red;
            cursor: pointer;
            margin-top: 5px;
        }

        .existing-announcements {
            padding-left: 15px;
            display: none; /* Initially hide the existing announcements */
            font-size: 12px; /* Set smaller font size */
            max-height: 300px; /* Limit the height of the announcements container */
            overflow-y: auto; /* Add a scrollbar if the content exceeds max height */
        }

        .existing-announcements ul {
            list-style-type: none;
            padding: 0;
        }

        .existing-announcements li {
            margin-bottom: 10px;
            word-wrap: break-word; /* Prevent text from overflowing the container */
        }
        
        .toggle-btn {
            background-color: #007BFF;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            display: block;
            margin-top: 15px;
        }

        .toggle-btn:hover {
            opacity: 0.9;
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
            <h1>Post Announcement</h1>

            <div class="form-container">
                <!-- Left column: Form to post an announcement -->
                <div>
                    <form action="post_announcement_action.php" method="POST">
                        <div class="form-row">
                            <div>
                                <label for="event_name">WHAT</label>
                                <input type="text" id="event_name" name="event_name" required placeholder="Enter Event Name">
                            </div>
                            <div>
                                <label for="event_date">WHEN</label>
                                <input type="date" id="event_date" name="event_date" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <button type="button" class="cancel" onclick="window.location.href='admin_dashboard.php'">Cancel</button>
                            <button type="submit">Post Announcement</button>
                        </div>
                    </form>
                </div>

                <!-- Right column: Existing Announcements Button -->
                <div>
                    <button class="toggle-btn" onclick="toggleAnnouncements()">Show Existing Announcements</button>
                    <div class="existing-announcements" id="existingAnnouncements">
                        <h3>Existing Announcements</h3>
                        <ul>
                            <?php foreach ($events as $event): ?>
                                <li>
                                    <?php echo $event['title'] . ' - ' . $event['start']; ?>
                                    <!-- Delete Button -->
                                    <a href="post_announcements.php?delete_id=<?php echo $event['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this event?');">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Calendar Section -->
            <div id="calendar"></div>
        </div>
    </div>

    <script>
        // Toggle the visibility of the announcements
        function toggleAnnouncements() {
            var announcements = document.getElementById("existingAnnouncements");
            var button = document.querySelector(".toggle-btn");

            if (announcements.style.display === "none" || announcements.style.display === "") {
                announcements.style.display = "block";
                button.textContent = "Hide Existing Announcements"; // Change button text
            } else {
                announcements.style.display = "none";
                button.textContent = "Show Existing Announcements"; // Change button text
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                events: <?php echo json_encode($events); ?>, // Load events dynamically
                editable: false,
                selectable: true,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
            });

            calendar.render();
        });
    </script>
</body>
</html>
