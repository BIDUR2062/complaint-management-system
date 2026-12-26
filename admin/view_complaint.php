
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "Admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../config/database.php";

$complaintID = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$complaintID) {
    die("Invalid complaint ID.");
}

$sql = "SELECT
            c.ComplaintID,
            c.Title,
            c.Description,
            c.Category,
            c.Status,
            c.CreatedAt,
            u.FullName,
            u.Email
        FROM Complaints c
        INNER JOIN Users u ON c.UserID = u.UserID
        WHERE c.ComplaintID = ?";

$stmt = sqlsrv_query($conn, $sql, [$complaintID]);

if ($stmt === false) {
    die("Unable to retrieve complaint details.");
}

$complaint = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

sqlsrv_free_stmt($stmt);

if (!$complaint) {
    die("Complaint not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Details | Grievance Portal</title>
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

    <main class="details-container">

        <div class="details-heading">
            <h1>Complaint Details</h1>
            <p>Complete information about the submitted complaint.</p>
        </div>

        <div class="details-card">

            <div class="details-top">
                <h2><?php echo htmlspecialchars($complaint["Title"]); ?></h2>

                <span class="status <?php echo strtolower(str_replace(' ', '-', $complaint["Status"])); ?>">
                    <?php echo htmlspecialchars($complaint["Status"]); ?>
                </span>
            </div>

            <div class="details-grid">

                <div class="detail-item">
                    <label>Complaint ID</label>
                    <p><?php echo $complaint["ComplaintID"]; ?></p>
                </div>

                <div class="detail-item">
                    <label>Category</label>
                    <p><?php echo htmlspecialchars($complaint["Category"]); ?></p>
                </div>

                <div class="detail-item">
                    <label>Submitted By</label>
                    <p><?php echo htmlspecialchars($complaint["FullName"]); ?></p>
                </div>

                <div class="detail-item">
                    <label>Email Address</label>
                    <p><?php echo htmlspecialchars($complaint["Email"]); ?></p>
                </div>

                <div class="detail-item">
                    <label>Submission Date</label>
                    <p><?php echo $complaint["CreatedAt"]->format("d M Y, h:i A"); ?></p>
                </div>

            </div>

            <div class="description-section">
                <label>Complaint Description</label>
                <p><?php echo nl2br(htmlspecialchars($complaint["Description"])); ?></p>
            </div>

            <div class="details-actions">
                <a href="manage_complaints.php" class="back-btn">Back to Complaints</a>
            </div>

        </div>

    </main>

</body>
</html>
