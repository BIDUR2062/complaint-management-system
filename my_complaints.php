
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

$sql = "SELECT ComplaintID, Title, Category, Description, Status, CreatedAt
        FROM Complaints
        WHERE UserID = ?
        ORDER BY CreatedAt DESC";

$stmt = sqlsrv_query($conn, $sql, [$_SESSION["user_id"]]);

if ($stmt === false) {
    die("Unable to retrieve complaints.");
}

$complaints = [];

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $complaints[] = $row;
}

sqlsrv_free_stmt($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Complaints | Grievance Portal</title>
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

    <main class="complaints-container">

        <div class="complaints-heading">
            <h1>My Complaints</h1>
            <p>View and track all your submitted complaints.</p>
        </div>

        <?php if (count($complaints) > 0): ?>

            <div class="table-wrapper">
                <table class="complaints-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Submitted Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($complaints as $complaint): ?>
                            <tr>
                                <td><?php echo $complaint["ComplaintID"]; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($complaint["Title"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($complaint["Category"]); ?>
                                </td>

                                <td>
                                    <span class="status <?php echo strtolower(str_replace(' ', '-', $complaint["Status"])); ?>">
                                        <?php echo htmlspecialchars($complaint["Status"]); ?>
                                    </span>
                                </td>

                                <td>
                                    <?php echo $complaint["CreatedAt"]->format("d M Y"); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php else: ?>

            <div class="empty-state">
                <h2>No Complaints Found</h2>
                <p>You haven't submitted any complaints yet.</p>
                <a href="submit_complaint.php">Submit Your First Complaint</a>
            </div>

        <?php endif; ?>

    </main>

</body>
</html>
