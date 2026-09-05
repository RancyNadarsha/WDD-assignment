<?php
require_once 'config/db.php'; require_once 'includes/auth.php';
$user = currentUser(); $success = ''; $error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $subject=trim($_POST['subject']??''); $message=trim($_POST['message']??'');
    if (!$name || !filter_var($email,FILTER_VALIDATE_EMAIL) || !$subject || !$message) $error="Please complete all fields correctly.";
    else { $stmt=$pdo->prepare("INSERT INTO feedback (name,email,subject,message) VALUES (?,?,?,?)"); $stmt->execute([$name,$email,$subject,$message]); $success="Thank you! Your message has been submitted successfully."; }
}
$pageTitle="Contact | Velvet Vogue"; require 'includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">LET'S CONNECT</p><h1>We'd love to hear from you.</h1><p>Questions, feedback or just want to say hello? Send us a message.</p></div></section>
<section class="section-padding"><div class="container"><div class="row g-5"><div class="col-lg-5"><h2>Contact Velvet Vogue</h2><p>Our team is here to help with your questions and feedback.</p><div class="contact-detail"><i class="bi bi-envelope"></i><div><strong>Email</strong><p>hello@velvetvogue.lk</p></div></div><div class="contact-detail"><i class="bi bi-telephone"></i><div><strong>Phone</strong><p>+94 77 000 0000</p></div></div></div><div class="col-lg-7"><div class="form-card"><?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?><?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?><form method="post"><label>Name</label><input class="form-control mb-3" name="name" value="<?= htmlspecialchars($user['full_name']??'') ?>" required><label>Email</label><input class="form-control mb-3" type="email" name="email" value="<?= htmlspecialchars($user['email']??'') ?>" required><label>Subject</label><input class="form-control mb-3" name="subject" required><label>Message</label><textarea class="form-control mb-4" name="message" rows="6" required></textarea><button class="btn btn-dark">Send Message <i class="bi bi-send"></i></button></form></div></div></div></div></section>
<?php require 'includes/footer.php'; ?>