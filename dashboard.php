
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["role"] !== "User") {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Grievance Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header class="navbar">
        <div class="logo">Grievance<span>Portal</span></div>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="submit_complaint.php">Submit Complaint</a>
            <a href="my_complaints.php">My Complaints</a>
        </nav>

        <div class="nav-buttons">
            <a href="logout.php" class="register-btn">Logout</a>
        </div>
    </header>

    <main class="dashboard-container">

        <div class="welcome-section">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!</h1>
            <p>Manage your complaints and track their progress.</p>
        </div>

        <div class="dashboard-cards">

            <div class="dashboard-card">
                <h2>Submit Complaint</h2>
                <p>Have an issue? Submit a new complaint through our portal.</p>
                <a href="submit_complaint.php">Submit Now</a>
            </div>

            <div class="dashboard-card">
                <h2>My Complaints</h2>
                <p>View all your submitted complaints and their current status.</p>
                <a href="my_complaints.php">View Complaints</a>
            </div>

            <div class="dashboard-card">
                <h2>Track Progress</h2>
                <p>Stay updated on the progress of your submitted complaints.</p>
                <a href="my_complaints.php">Track Now</a>
            </div>

        </div>

    </main>

</body>
</html>
