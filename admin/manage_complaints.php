<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "Admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $complaintID = filter_input(INPUT_POST, "complaintID", FILTER_VALIDATE_INT);
    $status = $_POST["status"] ?? "";

    $allowedStatuses = ["Pending", "In Progress", "Resolved", "Rejected"];

    if (!$complaintID || !in_array($status, $allowedStatuses, true)) {
        $message = "Invalid complaint information.";
    } else {
        $sql = "UPDATE Complaints SET Status = ? WHERE ComplaintID = ?";
        $stmt = sqlsrv_query($conn, $sql, [$status, $complaintID]);

        if ($stmt === false) {
            $message = "Unable to update complaint status.";
        } else {
            $message = "Complaint status updated successfully!";
            sqlsrv_free_stmt($stmt);
        }
    }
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
        ORDER BY c.CreatedAt DESC";

$stmt = sqlsrv_query($conn, $sql);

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
    <title>Manage Complaints | Grievance Portal</title>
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

    <main class="manage-container">

        <div class="manage-heading">
            <h1>Manage Complaints</h1>
            <p>Review complaints and update their status.</p>
        </div>

        <?php if ($message !== ""): ?>
            <div class="success-message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if (count($complaints) > 0): ?>

            <div class="table-wrapper">
                <table class="complaints-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Complaint</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Details</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($complaints as $complaint): ?>
                            <tr>
                                <td><?php echo $complaint["ComplaintID"]; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($complaint["FullName"]); ?>
                                    <br>
                                    <small><?php echo htmlspecialchars($complaint["Email"]); ?></small>
                                </td>

                                <td>
                                    <strong><?php echo htmlspecialchars($complaint["Title"]); ?></strong>
                                    <br>
                                    <small><?php echo htmlspecialchars($complaint["Description"]); ?></small>
                                </td>

                                <td><?php echo htmlspecialchars($complaint["Category"]); ?></td>

                                <td>
                                    <span class="status <?php echo strtolower(str_replace(' ', '-', $complaint["Status"])); ?>">
                                        <?php echo htmlspecialchars($complaint["Status"]); ?>
                                    </span>
                                </td>

                                <td><?php echo $complaint["CreatedAt"]->format("d M Y"); ?></td>

                                <td>
                                    <a href="view_complaint.php?id=<?php echo $complaint["ComplaintID"]; ?>"
                                        class="view-details-btn">
                                        View Details
                                    </a>
                                </td>

                                <td>
                                    <form method="POST" action="manage_complaints.php" class="status-form">
                                        <input type="hidden" name="complaintID"
                                            value="<?php echo $complaint["ComplaintID"]; ?>">

                                        <select name="status" required>
                                            <?php
                                            $statuses = ["Pending", "In Progress", "Resolved", "Rejected"];
                                            foreach ($statuses as $status):
                                                ?>
                                                <option value="<?php echo $status; ?>" <?php echo $complaint["Status"] === $status ? "selected" : ""; ?>>
                                                    <?php echo $status; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>

                                        <button type="submit">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php else: ?>

            <div class="empty-state">
                <h2>No Complaints Found</h2>
                <p>There are currently no complaints to manage.</p>
            </div>

        <?php endif; ?>

    </main>

</body>

</html>