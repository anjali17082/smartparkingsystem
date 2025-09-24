<?php
session_start();
require_once 'config/database.php';

if($_SERVER['REQUEST_METHOD']=="POST"){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if($user && password_verify($password,$user['password'])){
        $_SESSION['user_id']=$user['id'];
        $_SESSION['username']=$user['username'];
        header("Location: dashboard.php");
        exit();
    } else $_SESSION['error']="Invalid username or password.";
}
?>

<?php include 'includes/header.php'; ?>
<div class="container mt-5">
<div class="form-container">
<h2 class="text-center mb-4">Login</h2>
<?php if(isset($_SESSION['error'])) { echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>'; unset($_SESSION['error']); } ?>
<form method="POST">
<div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" required></div>
<div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
<button type="submit" class="btn btn-primary w-100">Login</button>
<p class="mt-3 text-center">Don't have an account? <a href="register.php">Register</a></p>
</form>
</div></div>
<?php include 'includes/footer.php'; ?>
