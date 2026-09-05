<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
if (isLoggedIn()) { header("Location: " . (currentUser()['role']==='admin' ? 'admin/dashboard.php' : 'index.php')); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? ''); $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]); $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = ['id'=>$user['id'],'full_name'=>$user['full_name'],'email'=>$user['email'],'role'=>$user['role']];
        header("Location: " . ($user['role']==='admin' ? 'admin/dashboard.php' : 'index.php')); exit;
    }
    $error = "Invalid email or password.";
}
$pageTitle = "Login | Velvet Vogue"; require 'includes/header.php';
?>
<section class="auth-section"><div class="auth-card"><p class="eyebrow">WELCOME BACK</p><h1>Sign in to Velvet Vogue</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="post"><label>Email Address</label><input class="form-control mb-3" type="email" name="email" required><label>Password</label><input class="form-control mb-4" type="password" name="password" required><button class="btn btn-dark w-100">Login</button></form>
<p class="text-center mt-4">New here? <a href="register.php">Create an account</a></p></div></section>
<?php require 'includes/footer.php'; ?>