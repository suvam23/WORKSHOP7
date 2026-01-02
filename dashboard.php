<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$page_title = 'Dashboard';

include 'header.php';
?>

<h2>Welcome, <?php echo $_SESSION['full_name']; ?>!</h2>

<nav>
    <a href="dashboard.php">Dashboard</a> | 
    <a href="preference.php">Preferences</a> | 
    <a href="logout.php">Logout</a>
</nav>

<h3>Student Dashboard</h3>
<p>You are logged in as Student ID: <?php echo $_SESSION['student_id']; ?></p>

<?php include 'footer.php'; ?>