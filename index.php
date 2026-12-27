<?php
require_once "config/database.php";

$sql = "SELECT
            (SELECT COUNT(*) FROM Complaints) AS TotalComplaints,
            (SELECT COUNT(*) FROM Complaints WHERE Status = 'Resolved') AS ResolvedComplaints,
            (SELECT COUNT(*) FROM Users WHERE Role = 'User') AS TotalUsers,
            (SELECT COUNT(*) FROM Complaints WHERE Status = 'In Progress') AS InProgressComplaints";

$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    die("Unable to retrieve homepage statistics.");
}

$stats = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

sqlsrv_free_stmt($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header class="navbar">
        <div class="logo"><u><i>Grievance<span>Portal</span></i></u></div>

        <nav>
            <a href="index.php">Home</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
            <a href="#how-it-works">How It Works</a>
        </nav>

        <div class="nav-buttons">
            <a href="login.php" class="login-btn">Login</a>
            <a href="register.php" class="register-btn">Register</a>
        </div>
    </header>

    <main class="hero">
        <div class="hero-content">
            <p class="tagline">YOUR VOICE MATTERS</p>

            <h1>Speak Up. We’re Here to <span>Listen.</span></h1>

            <p class="description">
                Submit your complaints, share your concerns, and track
                their progress through one simple and transparent platform.
            </p>

            <div class="hero-buttons">
                <a href="submit_complaint.php" class="primary-btn">Submit a Complaint</a>
                <a href="my_complaints.php" class="secondary-btn">Track Complaint</a>
            </div>
        </div>
    </main>

    <section class="stats-section">

        <div class="stats-heading">
            <p class="tagline">OUR IMPACT</p>
            <h2>Grievance Portal at a Glance</h2>
            <p>Real-time statistics from our complaint management system.</p>
        </div>

        <div class="stats-container">

            <div class="stat-card">
                <h3><?php echo $stats["TotalComplaints"]; ?></h3>
                <p>Total Complaints</p>
            </div>

            <div class="stat-card">
                <h3><?php echo $stats["ResolvedComplaints"]; ?></h3>
                <p>Resolved Complaints</p>
            </div>

            <div class="stat-card">
                <h3><?php echo $stats["TotalUsers"]; ?></h3>
                <p>Registered Users</p>
            </div>

            <div class="stat-card">
                <h3><?php echo $stats["InProgressComplaints"]; ?></h3>
                <p>In Progress</p>
            </div>

        </div>

    </section>

    <section class="about-section" id="about">

        <section class="how-it-works" id="how-it-works">

            <div class="section-heading">
                <p class="tagline">SIMPLE PROCESS</p>
                <h2>How It <span>Works</span></h2>
                <p>
                    Submitting and tracking complaints is simple.
                    Follow these three easy steps.
                </p>
            </div>

            <div class="steps-container">

                <div class="step-card">
                    <div class="step-number">01</div>
                    <h3>Create an Account</h3>
                    <p>
                        Register on the Grievance Portal and log in
                        using your account credentials.
                    </p>
                </div>

                <div class="step-card">
                    <div class="step-number">02</div>
                    <h3>Submit a Complaint</h3>
                    <p>
                        Describe your problem, select a category,
                        and submit your complaint online.
                    </p>
                </div>

                <div class="step-card">
                    <div class="step-number">03</div>
                    <h3>Track Your Progress</h3>
                    <p>
                        Visit your dashboard to check the current
                        status of your submitted complaint.
                    </p>
                </div>

            </div>

        </section>

        <div class="section-heading">
            <p class="tagline">ABOUT OUR PLATFORM</p>
            <h2>Making Your Voice <span>Matter</span></h2>
            <p>
                Grievance Portal is an online platform designed to make
                complaint submission and management simple, transparent,
                and accessible.
            </p>
        </div>

        <div class="about-content">

            <div class="about-card">
                <h3>Easy Complaint Submission</h3>
                <p>
                    Users can submit complaints online without visiting
                    an office physically.
                </p>
            </div>

            <div class="about-card">
                <h3>Transparent Tracking</h3>
                <p>
                    Users can monitor the progress and current status
                    of their submitted complaints.
                </p>
            </div>

            <div class="about-card">
                <h3>Efficient Management</h3>
                <p>
                    Administrators can review complaints and update
                    their status efficiently.
                </p>
            </div>

        </div>

    </section>

    <section class="contact-section" id="contact">

        <div class="section-heading">
            <p class="tagline">GET IN TOUCH</p>
            <h2>Contact <span>Us</span></h2>
            <p>
                Have questions or need assistance?
                Get in touch with our support team.
            </p>
        </div>

        <div class="contact-content">

            <div class="contact-card">
                <h3>Email Support</h3>
                <p>bidurkhanal111@gmail.com</p>
            </div>

            <div class="contact-card">
                <h3>Phone Support</h3>
                <p>+977-9746449474</p>
            </div>

            <div class="contact-card">
                <h3>Office Hours</h3>
                <p>Monday - Friday</p>
                <p>10:00 AM - 5:00 PM</p>
            </div>

        </div>

    </section>

    <footer class="footer">

        <div class="footer-content">

            <div class="footer-about">
                <h2>Grievance<span>Portal</span></h2>
                <p>
                    Your voice matters. We provide a simple and transparent
                    platform to submit complaints and track their progress.
                </p>
            </div>

            <div class="footer-links">
                <h3>Quick Links</h3>
                <a href="index.php">Home</a>
                <a href="#about">About</a>
                <a href="#contact">Contact</a>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            </div>

            <div class="footer-contact">
                <h3>Contact Information</h3>
                <p>Email: support@grievanceportal.com</p>
                <p>Phone: +977-9800000000</p>
                <p>Office Hours: 10 AM - 5 PM</p>
            </div>

        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 Grievance Portal. All Rights Reserved.</p>
        </div>

    </footer>
    <button id="backToTop" title="Back to Top">↑</button>
    <script src="js/script.js"></script>
</body>

</html>