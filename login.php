<?php
session_start();
require_once '../config/db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['user_email']);
    $password = $_POST['user_password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['user_password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_name'] = $user['user_name'];
        $_SESSION['role_id'] = $user['user_role_id'];
        header('Location: ../admin/dashboard.php');
        exit;
    } else {
        $message = '<div class="message error">Invalid email or password.</div>';
    }
}
include '../includes/header.php';
?>
<div class="form-card">
<h2>Login</h2>
<?= $message; ?>
<form method="post">
<input type="email" name="user_email" placeholder="Email" required>
<input type="password" name="user_password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
<p>Default admin: admin@weddingplanner.com / admin123</p>
</div>
<?php include '../includes/footer.php'; ?>
