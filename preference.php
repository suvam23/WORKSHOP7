<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $theme = $_POST['theme'];
    setcookie('theme', $theme, time() + 86400 * 30);
    $_COOKIE['theme'] = $theme;
}

$page_title = 'Preferences';

include 'header.php';

$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
?>

<h2>User Preferences</h2>

<nav>
    <a href="dashboard.php">Dashboard</a> | 
    <a href="preference.php">Preferences</a> | 
    <a href="logout.php">Logout</a>
</nav>

<h3>Select Theme</h3>
<form method="POST" action="">
    <label>
        <input type="radio" name="theme" value="light" <?php echo ($theme == 'light') ? 'checked' : ''; ?>>
        Light Mode
    </label><br>
    
    <label>
        <input type="radio" name="theme" value="dark" <?php echo ($theme == 'dark') ? 'checked' : ''; ?>>
        Dark Mode
    </label><br><br>
    
    <input type="submit" value="Save Preference">
</form>

<p class="current-theme">Current theme: <?php echo ucfirst($theme); ?> Mode</p>

<?php include 'footer.php'; ?>