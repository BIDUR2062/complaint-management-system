<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "Admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../config/database.php";

$sql = "SELECT
            COUNT(*) AS TotalComplaints,
            SUM(CASE WHEN Status = 'Pending' THEN 1 ELSE 0 END) AS PendingComplaints,
            SUM(CASE WHEN Status = 'In Progress' THEN 1 ELSE 0 END) AS InProgressComplaints,
            SUM(CASE WHEN Status = 'Resolved' THEN 1 ELSE 0 END) AS ResolvedComplaints,
            SUM(CASE WHEN Status = 'Rejected' THEN 1 ELSE 0 END) AS RejectedComplaints
        FROM Complaints";

$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    die("Unable to load dashboard statistics.");
}

$stats = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
sqlsrv_free_stmt($stmt);
$recentSql = "SELECT TOP 5
                  C.ComplaintID,
                  C.Title,
                  C.Category,
                  C.Status,
                  C.CreatedAt,
                  U.FullName
              FROM Complaints C
              INNER JOIN Users U ON C.UserID = U.UserID
              ORDER BY C.CreatedAt DESC";

$recentStmt = sqlsrv_query($conn, $recentSql);

if ($recentStmt === false) {
    die("Unable to retrieve recent complaints.");
}

$userSql = "SELECT COUNT(*) AS TotalUsers FROM Users WHERE Role = 'User'";
$userStmt = sqlsrv_query($conn, $userSql);

if ($userStmt === false) {
    die("Unable to load user statistics.");
}

$userStats = sqlsrv_fetch_array($userStmt, SQLSRV_FETCH_ASSOC);
sqlsrv_free_stmt($userStmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Grievance Portal</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <header class="navbar">
        <div class="logo">Grievance<span>Portal</span></div>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_complaints.php">Manage Complaints</a>
        </nav>

        <div class="nav-buttons">
            <a href="../logout.php" class="register-btn">Logout</a>
        </div>
    </header>

    <main class="admin-container">

        <div class="admin-heading">
            <h1>Admin Dashboard</h1>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>.</p>
        </div>

        <div class="admin-stats">

            <div class="stat-card">
                <h3>Total Users</h3>
                <h2><?php echo $userStats["TotalUsers"]; ?></h2>
            </div>

            <div class="stat-card">
                <h3>Total Complaints</h3>
                <h2><?php echo $stats["TotalComplaints"]; ?></h2>
            </div>

            <div class="stat-card pending-card">
                <h3>Pending</h3>
                <h2><?php echo $stats["PendingComplaints"]; ?></h2>
            </div>

            <div class="stat-card progress-card">
                <h3>In Progress</h3>
                <h2><?php echo $stats["InProgressComplaints"]; ?></h2>
            </div>

            <div class="stat-card resolved-card">
                <h3>Resolved</h3>
                <h2><?php echo $stats["ResolvedComplaints"]; ?></h2>
            </div>

            <div class="stat-card rejected-card">
                <h3>Rejected</h3>
                <h2><?php echo $stats["RejectedComplaints"]; ?></h2>
            </div>

        </div>

        <div class="admin-actions">
            <h2>Complaint Management</h2>
            <p>Review submitted complaints and update their status.</p>
            <a href="manage_complaints.php">Manage Complaints</a>
            <div class="admin-recent-section">

                <h2>Recent Complaint Activity</h2>

                <div class="admin-recent-table">

                    <table>
                        <thead>
                            <tr>
                                <th>Complaint ID</th>
                                <th>User Name</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (sqlsrv_has_rows($recentStmt)): ?>

                                <?php while ($complaint = sqlsrv_fetch_array($recentStmt, SQLSRV_FETCH_ASSOC)): ?>

                                    <tr>
                                        <td><?php echo $complaint["ComplaintID"]; ?></td>
                                        <td><?php echo htmlspecialchars($complaint["FullName"]); ?></td>
                                        <td><?php echo htmlspecialchars($complaint["Title"]); ?></td>
                                        <td><?php echo htmlspecialchars($complaint["Category"]); ?></td>
                                        <td>
                                            <span
                                                class="status <?php echo strtolower(str_replace(' ', '-', $complaint["Status"])); ?>">
                                                <?php echo htmlspecialchars($complaint["Status"]); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $complaint["CreatedAt"]->format("d M Y"); ?></td>
                                        <td>
                                            <a href="view_complaint.php?id=<?php echo $complaint["ComplaintID"]; ?>">
                                                View
                                            </a>
                                        </td>
                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="7">No complaints submitted yet.</td>
                                </tr>

                            <?php endif; ?>
                        </tbody>
                    </table>

                </div>

                <a href="manage_complaints.php" class="admin-view-all-btn">
                    View All Complaints
                </a>

            </div>
        </div>

    </main>

</body>

</html>