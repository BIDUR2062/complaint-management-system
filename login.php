<?php
session_start();
require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $message = "Please enter your email and password.";
    } else {
        $sql = "SELECT UserID, FullName, Email, PasswordHash, Role
                FROM Users
                WHERE Email = ?";

        $stmt = sqlsrv_query($conn, $sql, [$email]);

        if ($stmt === false) {
            $message = "Something went wrong. Please try again.";
        } else {
            $user = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
            sqlsrv_free_stmt($stmt);

            if ($user && password_verify($password, $user["PasswordHash"])) {
                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["UserID"];
                $_SESSION["full_name"] = $user["FullName"];
                $_SESSION["email"] = $user["Email"];
                $_SESSION["role"] = $user["Role"];

                if ($user["Role"] === "Admin") {
                    header("Location: admin/dashboard.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit;
            } else {
                $message = "Invalid email or password.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Grievance Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="auth-container">
        <div class="auth-card">
            <h1>Welcome Back</h1>
            <p class="auth-description">
                Login to manage and track your complaints.
            </p>

            <?php if (isset($_GET["registered"])): ?>
                <div class="success-message">
                    Registration successful! Please login.
                </div>
            <?php endif; ?>

            <?php if ($message !== ""): ?>
                <div class="message">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>

                        <button type="button" id="togglePassword" class="toggle-password">
                            Show
                        </button>
                    </div>
                </div>
                <button type="submit" class="auth-btn">
                    Login
                </button>
            </form>

            <p class="auth-footer">
                Don't have an account?
                <a href="register.php">Register</a>
            </p>

            <a href="index.php" class="back-home">Back to Home</a>
        </div>
    </div>
    <script src="js/script.js"></script>
</body>

</html>