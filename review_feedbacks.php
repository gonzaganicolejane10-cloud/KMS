<?php
// Assuming you're already connected to the database as you provided earlier
$servername = "localhost";
$username = "root";
$password = "";
$database = "Profiling";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if a delete action is requested
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $delete_sql = "DELETE FROM feedbacks WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<script>alert('Feedback deleted successfully!');</script>";
    } else {
        echo "<script>alert('Error deleting feedback.');</script>";
    }

    $stmt->close();
}

// Fetch the feedback data from the database
$sql = "SELECT * FROM feedbacks ORDER BY date_submitted DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Error retrieving feedbacks: " . $conn->error);
}

// Initialize variables for calculating ratings
$totalRatings = 0;
$totalReviews = 0;
$ratingCounts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];

// Loop through all feedbacks to calculate total rating and count each rating
while ($row = $result->fetch_assoc()) {
    $totalRatings += $row['rating'];
    $totalReviews++;

    // Increment the count for the corresponding rating
    $ratingCounts[$row['rating']]++;
}

// Calculate the overall rating (average)
$overallRating = $totalReviews > 0 ? $totalRatings / $totalReviews : 0;

// Calculate the percentage for each rating
$ratingPercentages = [];
foreach ($ratingCounts as $rating => $count) {
    $ratingPercentages[$rating] = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Feedbacks - Barangay ProfilePlus</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Custom Styles for Review Feedbacks */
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

        .reviews-section {
            padding: 20px;
        }

        .reviews-overview {
            text-align: center;
            margin-bottom: 30px;
        }

        .average-rating h1 {
            font-size: 4em;
            margin: 0;
        }

        .stars {
            display: flex;
            justify-content: center;
            gap: 5px;
        }

        .stars i {
            color: #FFD700;
            font-size: 1.5em;
        }

        .rating-breakdown {
            margin: 20px 0;
            font-size: 0.9em;
        }

        .rating-breakdown p {
            margin: 5px 0;
        }

        .bar {
            background-color: #ddd;
            height: 8px;
            margin-bottom: 10px;
            position: relative;
            border-radius: 5px;
            overflow: hidden;
        }

        .bar span {
            display: block;
            height: 100%;
            background-color: #4caf50;
            border-radius: 5px;
        }

        .feedback-card {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 10px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .avatar {
            width: 50px;
            height: 50px;
            background-color: #ddd;
            border-radius: 50%;
            margin-right: 15px;
        }

        .details h3 {
            margin: 0;
            font-size: 1.1em;
        }

        .user-stars {
            color: #FFD700;
        }

        .actions {
            margin-top: 10px;
            display: flex;
            gap: 15px;
        }

        .actions a {
            color: #007BFF;
            text-decoration: none;
            font-size: 0.9em;
        }

        .actions a:hover {
            text-decoration: underline;
        }

        .delete-btn {
            color: red;
            cursor: pointer;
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
            <h1>Review Feedbacks</h1>
            <div class="reviews-section">
                <div class="reviews-overview">
                    <h2>Reviews</h2>
                    <div class="average-rating">
                        <h1><?php echo number_format($overallRating, 1); ?></h1>
                        <div class="stars">
                            <?php
                            $wholeStars = floor($overallRating);
                            $halfStar = ($overallRating - $wholeStars) >= 0.5;
                            for ($i = 0; $i < $wholeStars; $i++) {
                                echo '<i class="fas fa-star"></i>';
                            }
                            if ($halfStar) {
                                echo '<i class="fas fa-star-half-alt"></i>';
                            }
                            while ($wholeStars + $halfStar < 5) {
                                echo '<i class="far fa-star"></i>';
                                $wholeStars++;
                            }
                            ?>
                        </div>
                    </div>
                    <div class="rating-breakdown">
                        <p>Excellent (5)</p><div class="bar"><span style="width: <?php echo $ratingPercentages[5]; ?>%;"></span></div>
                        <p>Good (4)</p><div class="bar"><span style="width: <?php echo $ratingPercentages[4]; ?>%;"></span></div>
                        <p>Average (3)</p><div class="bar"><span style="width: <?php echo $ratingPercentages[3]; ?>%;"></span></div>
                        <p>Below Average (2)</p><div class="bar"><span style="width: <?php echo $ratingPercentages[2]; ?>%;"></span></div>
                        <p>Poor (1)</p><div class="bar"><span style="width: <?php echo $ratingPercentages[1]; ?>%;"></span></div>
                    </div>
                </div>

                <!-- Loop through feedbacks -->
                <?php 
                // Reset the result pointer to loop again
                $result->data_seek(0);
                while ($row = $result->fetch_assoc()) { ?>
<div class="feedback-card">
    <div class="user-info">
        <div class="avatar"></div>
        <div class="details">
            <h3><?php echo isset($row['username']) && !empty($row['username']) ? htmlspecialchars($row['username']) : ''; ?></h3>
            <div class="user-stars">
                <?php 
                $rating = $row['rating'];
                for ($i = 0; $i < 5; $i++) {
                    if ($i < $rating) {
                        echo '<i class="fas fa-star"></i>';
                    } else {
                        echo '<i class="fas fa-star-half-alt"></i>';
                    }
                }
                ?>
            </div>
            <small><?php echo date('F j, Y', strtotime($row['date_submitted'])); ?></small>
        </div>
    </div>
    <p class="comment"><?php echo nl2br(htmlspecialchars($row['feedback'])); ?></p>
    <div class="actions">
        <a href="?delete_id=<?php echo $row['id']; ?>" class="delete-btn">Delete</a>
    </div>
</div>

                <?php } ?>
            </div>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>
