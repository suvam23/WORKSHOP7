
<?php
session_start(); 
require_once 'db.php';

$page_title = 'Register';
$error = '';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = trim($_POST['student_id']);
    $full_name = trim($_POST['full_name']);
    $password = $_POST['password'];
    
    if (empty($student_id) || empty($full_name) || empty($password)) {
        $error = "All fields are required";
    } else {
        $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE student_id = :student_id");
        $check_stmt->bindParam(':student_id', $student_id);
        $check_stmt->execute();
        $count = $check_stmt->fetchColumn();
        
        if ($count > 0) {
            $error = "Student ID '$student_id' is already registered. Please use a different ID or login.";
        } else {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);
            
            $stmt = $pdo->prepare("INSERT INTO students (student_id, full_name, password_hash) VALUES (:student_id, :full_name, :password_hash)");
            $stmt->bindParam(':student_id', $student_id);
            $stmt->bindParam(':full_name', $full_name);
            $stmt->bindParam(':password_hash', $password_hash);
            
            if ($stmt->execute()) {
                header('Location: login.php');
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}

include 'header.php';
?>

<h2>Student Registration</h2>

<?php if ($error): ?>
    <p class="error-message"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="POST" action="">
    <label>Student ID:</label><br>
    <input type="text" name="student_id" value="<?php echo isset($_POST['student_id']) ? htmlspecialchars($_POST['student_id']) : ''; ?>" required><br><br>
    
    <label>Name:</label><br>
    <input type="text" name="full_name" value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" required><br><br>
    
    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>
    
    <input type="submit" value="Register">
</form>

<p>Already have an account? <a href="login.php">Login here</a></p>

<?php include 'footer.php'; ?>
