<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Barangay ProfilePlus</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"> <!-- Add Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet"> <!-- FullCalendar CSS -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script> <!-- FullCalendar JS -->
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

        /* Style for the calendar */
        #calendar {
            font-size: 12px;
        }

        .fc .fc-daygrid-event {
            font-size: 10px; /* Small text for events */
        }
    </style>
</head>
<body>
    <?php
    // Database connection (update to new database connection)
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "Profiling"; // Make sure this matches your new database name

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Fetch total residents count from the 'resident_data' table
    $totalResidentsSql = "SELECT COUNT(*) as total FROM resident_data";
    $totalResidentsResult = $conn->query($totalResidentsSql);
    $totalResidents = $totalResidentsResult->fetch_assoc()['total'];

    // Fetch residents count per zone from the 'resident_data' table
    $zones = ["Zone 1", "Zone 2", "Zone 3", "Zone 4", "Zone 5", "Zone 6", "Zone 7"];
    $zoneCounts = [];

    foreach ($zones as $zone) {
        // Query to get the count of residents for each zone
        $zoneSql = "SELECT COUNT(*) as total FROM resident_data WHERE zone = '$zone'";
        $zoneResult = $conn->query($zoneSql);

        if ($zoneResult) {
            $zoneCounts[$zone] = $zoneResult->fetch_assoc()['total'];
        } else {
            // If there was an error with the query
            echo "Error executing query for zone: $zone";
        }
    }

    // Fetch announcements for the calendar
    $eventsSql = "SELECT event_name, event_date FROM announcements";
    $eventsResult = $conn->query($eventsSql);

    $events = [];
    while ($row = $eventsResult->fetch_assoc()) {
        $events[] = [
            'title' => $row['event_name'],
            'start' => $row['event_date']
        ];
    }

    $conn->close();
    ?>

    <div class="dashboard">
        <div class="sidebar">
            <img src="logo.png" class="logo-sidebar">
            <h2>Barangay ProfilePlus</h2>
            <ul>
                <li><a href="dashboard.php" class="active"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="manage_residents.php"><i class="fas fa-users"></i> Manage Residents</a></li>
                <li><a href="analytics.php"><i class="fas fa-chart-pie"></i> Analytics</a></li>
                <li><a href="settings.php"><i class="fas fa-cogs"></i> Settings</a></li>
            </ul>
            <div class="logout">
                <a href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="main-content">
            <h1>Dashboard</h1>
            <div class="dashboard-content">
                <div class="card">
                    <h3><i class="fas fa-user-friends"></i> Total Residents</h3>
                    <p><?php echo $totalResidents; ?></p>
                </div>
                <div class="card">
                    <h3><i class="fas fa-user-tie"></i> Barangay Officials</h3>
                    <p>HON. ERLINDA A. OSEA (CAPTAIN)</p>
                    <p>HON. WILLIAM REMODO (KAGAWAD)</p>
                    <p>HON. FREDERICK BOLO (KAGAWAD)</p>
                    <p>HON. NOEL NEBRAN (KAGAWAD)</p>
                    <p>HON. JOSEPH NEBRAN (KAGAWAD)</p>
                    <p>HON. EDMUNDO LOVETE (KAGAWAD)</p>
                    <p>HON. NILDA DELAROSA (KAGAWAD)</p>
                    <p>HON. JORIS JAY GAVARRA (SK CHAIRMAN)</p>
                </div>
                <div class="card">
                    <h3><i class="fas fa-map-marker-alt"></i> Barangay Zones</h3>
                    <table>
                        <tr>
                            <th>Zone No.</th>
                            <th>Population</th>
                        </tr>
                        <?php foreach ($zoneCounts as $zone => $count): ?>
                            <tr>
                                <td><?php echo $zone; ?></td>
                                <td><?php echo $count; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <div class="card calendar">
                    <h3><i class="fas fa-calendar-alt"></i> Calendar</h3>
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                events: <?php echo json_encode($events); ?>, // Load events dynamically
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
