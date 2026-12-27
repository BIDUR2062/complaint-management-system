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

require_once "config/database.php";

$sql = "SELECT
            COUNT(*) AS TotalComplaints,
            SUM(CASE WHEN Status = 'Pending' THEN 1 ELSE 0 END) AS PendingComplaints,
            SUM(CASE WHEN Status = 'In Progress' THEN 1 ELSE 0 END) AS InProgressComplaints,
            SUM(CASE WHEN Status = 'Resolved' THEN 1 ELSE 0 END) AS ResolvedComplaints
        FROM Complaints
        WHERE UserID = ?";

$stmt = sqlsrv_query($conn, $sql, [$_SESSION["user_id"]]);

if ($stmt === false) {
    die("Unable to retrieve complaint statistics.");
}

$userStats = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

sqlsrv_free_stmt($stmt);
$profileSql = "SELECT FullName, Email, Role, CreatedAt
              FROM Users
              WHERE UserID = ?";

$profileStmt = sqlsrv_query($conn, $profileSql, [$_SESSION["user_id"]]);

if ($profileStmt === false) {
    die("Unable to retrieve user profile.");
}

$userProfile = sqlsrv_fetch_array($profileStmt, SQLSRV_FETCH_ASSOC);

sqlsrv_free_stmt($profileStmt);
$recentSql = "SELECT TOP 5
                  ComplaintID,
                  Title,
                  Category,
                  Status,
                  CreatedAt
              FROM Complaints
              WHERE UserID = ?
              ORDER BY CreatedAt DESC";

$recentStmt = sqlsrv_query($conn, $recentSql, [$_SESSION["user_id"]]);

if ($recentStmt === false) {
    die("Unable to retrieve recent complaints.");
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
            <div class="user-profile-section">

    <h2>My Profile</h2>

    <div class="profile-details">

        <div class="profile-item">
            <span>Full Name</span>
            <strong><?php echo htmlspecialchars($userProfile["FullName"]); ?></strong>
        </div>

        <div class="profile-item">
            <span>Email Address</span>
            <strong><?php echo htmlspecialchars($userProfile["Email"]); ?></strong>
        </div>

        <div class="profile-item">
            <span>Account Role</span>
            <strong><?php echo htmlspecialchars($userProfile["Role"]); ?></strong>
        </div>

        <div class="profile-item">
            <span>Member Since</span>
            <strong><?php echo $userProfile["CreatedAt"]->format("d M Y"); ?></strong>
        </div>

    </div>

</div>
        </div>

        <div class="user-stats-container">

            <div class="user-stat-card">
                <h2><?php echo $userStats["TotalComplaints"]; ?></h2>
                <p>Total Complaints</p>
            </div>

            <div class="user-stat-card">
                <h2><?php echo $userStats["PendingComplaints"]; ?></h2>
                <p>Pending Complaints</p>
            </div>

            <div class="user-stat-card">
                <h2><?php echo $userStats["InProgressComplaints"]; ?></h2>
                <p>In Progress</p>
            </div>

            <div class="user-stat-card">
                <h2><?php echo $userStats["ResolvedComplaints"]; ?></h2>
                <p>Resolved Complaints</p>
            </div>

        </div>
        <div class="recent-complaints-section">

            <h2>Recent Complaint Activity</h2>

            <div class="recent-complaints-table">

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Date Submitted</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (sqlsrv_has_rows($recentStmt)): ?>

                            <?php while ($complaint = sqlsrv_fetch_array($recentStmt, SQLSRV_FETCH_ASSOC)): ?>

                                <tr>
                                    <td><?php echo $complaint["ComplaintID"]; ?></td>
                                    <td><?php echo htmlspecialchars($complaint["Title"]); ?></td>
                                    <td><?php echo htmlspecialchars($complaint["Category"]); ?></td>
                                    <td>
                                        <span
                                            class="status <?php echo strtolower(str_replace(' ', '-', $complaint["Status"])); ?>">
                                            <?php echo htmlspecialchars($complaint["Status"]); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $complaint["CreatedAt"]->format("d M Y"); ?></td>
                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5">You haven't submitted any complaints yet.</td>
                            </tr>

                        <?php endif; ?>
                    </tbody>
                </table>

            </div>

            <a href="my_complaints.php" class="view-all-btn">View All Complaints</a>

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