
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

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $category = $_POST["category"] ?? "";
    $description = trim($_POST["description"] ?? "");

    $allowedCategories = [
        "Education",
        "Infrastructure",
        "Water Supply",
        "Electricity",
        "Sanitation",
        "Other"
    ];

    if ($title === "" || $description === "" || !in_array($category, $allowedCategories, true)) {
        $message = "Please complete all fields correctly.";
    } else {
        $sql = "INSERT INTO Complaints (UserID, Title, Description, Category)
                VALUES (?, ?, ?, ?)";

        $params = [
            $_SESSION["user_id"],
            $title,
            $description,
            $category
        ];

        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            $message = "Unable to submit your complaint. Please try again.";
        } else {
            $success = true;
            $message = "Your complaint has been submitted successfully!";
            sqlsrv_free_stmt($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Complaint | Grievance Portal</title>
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

    <main class="complaint-container">
        <div class="complaint-card">

            <h1>Submit a Complaint</h1>
            <p class="complaint-description">
                Please provide accurate information about your issue.
            </p>

            <?php if ($message !== ""): ?>
                <div class="<?php echo $success ? 'success-message' : 'message'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="submit_complaint.php">

                <div class="form-group">
                    <label for="title">Complaint Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        placeholder="Enter complaint title"
                        maxlength="150"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="category">Complaint Category</label>
                    <select id="category" name="category" required>
                        <option value="">Select a category</option>
                        <option value="Education">Education</option>
                        <option value="Infrastructure">Infrastructure</option>
                        <option value="Water Supply">Water Supply</option>
                        <option value="Electricity">Electricity</option>
                        <option value="Sanitation">Sanitation</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="description">Complaint Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="6"
                        placeholder="Describe your complaint in detail..."
                        required
                    ></textarea>
                </div>

                <button type="submit" class="auth-btn">
                    Submit Complaint
                </button>

            </form>

        </div>
    </main>

</body>
</html>
