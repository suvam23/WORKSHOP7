<?php
session_start();
require_once 'db.php';

$page_title = 'Login';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = :student_id");
    $stmt->bindParam(':student_id', $student_id);
    $stmt->execute();
    
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($student && password_verify($password, $student['password_hash'])) {
        $_SESSION['logged_in'] = true;
        $_SESSION['student_id'] = $student['student_id'];
        $_SESSION['full_name'] = $student['full_name'];
        header('Location: dashboard.php');
        exit();
    } else {
        $error = "Invalid student ID or password";
    }
}

include 'header.php';
?>

<h2>Student Login</h2>
<?php if (isset($error)): ?>
    <p class="error-message"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST" action="">
    <label>Student ID:</label><br>
    <input type="text" name="student_id" required><br><br>
    
    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>
    
    <input type="submit" value="Login">
</form>
<p>Don't have an account? <a href="register.php">Register here</a></p>

<?php include 'footer.php'; ?>