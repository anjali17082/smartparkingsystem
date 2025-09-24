<?php
session_start();
require_once 'config/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    $errors = [];

    if(strlen($username) < 3) $errors[] = "Username must be at least 3 characters.";
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email.";
    if(strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if($password !== $confirmPassword) $errors[] = "Passwords do not match.";

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username=? OR email=?");
    $stmt->execute([$username, $email]);
    if($stmt->rowCount() > 0) $errors[] = "Username or email already exists.";

    if(empty($errors)){
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
        if($stmt->execute([$username,$email,$hashed])){
            $_SESSION['success']="Registration successful. Login.";
            header("Location: login.php");
            exit();
        } else $errors[]="Registration failed. Try again.";
    }

    $_SESSION['error'] = implode("<br>",$errors);
}
?>

<?php include 'includes/header.php'; ?>
<div class="container mt-5">
<div class="form-container">
<h2 class="text-center mb-4">Register</h2>
<?php if(isset($_SESSION['error'])) { echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>'; unset($_SESSION['error']); } ?>
<form method="POST">
<div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" required></div>
<div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
<div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
<div class="mb-3"><label>Confirm Password</label><input type="password" name="confirmPassword" class="form-control" required></div>
<button type="submit" class="btn btn-primary w-100">Register</button>
<p class="mt-3 text-center">Already have an account? <a href="login.php">Login</a></p>
</form>
</div></div>
<?php include 'includes/footer.php'; ?>
