<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
if (isLoggedIn()) { header("Location: index.php"); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? ''); $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? ''; $confirm = $_POST['confirm_password'] ?? '';
    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) $error = "Please provide valid information. Password must be at least 6 characters.";
    elseif ($password !== $confirm) $error = "Passwords do not match.";
    else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?"); $check->execute([$email]);
        if ($check->fetch()) $error = "An account with this email already exists.";
        else {
            $stmt = $pdo->prepare("INSERT INTO users (full_name,email,password,role) VALUES (?,?,?,'user')");
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
            header("Location: login.php?registered=1"); exit;
        }
    }
}
$pageTitle = "Register | Velvet Vogue"; require 'includes/header.php';
?>
<section class="auth-section"><div class="auth-card"><p class="eyebrow">JOIN THE EDIT</p><h1>Create your account</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="post"><label>Full Name</label><input class="form-control mb-3" name="full_name" required><label>Email Address</label><input class="form-control mb-3" type="email" name="email" required><label>Password</label><input class="form-control mb-3" type="password" name="password" minlength="6" required><label>Confirm Password</label><input class="form-control mb-4" type="password" name="confirm_password" required><button class="btn btn-dark w-100">Create Account</button></form>
<p class="text-center mt-4">Already have an account? <a href="login.php">Login</a></p></div></section>
<?php require 'includes/footer.php'; ?>