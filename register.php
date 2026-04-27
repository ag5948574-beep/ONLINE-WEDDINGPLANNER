<?php
session_start();
require_once '../config/db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['user_name']);
    $email = trim($_POST['user_email']);
    $mobile = trim($_POST['user_mobile']);
    $address = trim($_POST['user_address']);
    $dob = $_POST['user_dob'];
    $password = password_hash($_POST['user_password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (user_name, user_password, user_mobile, user_email, user_address, user_dob, user_role_id) VALUES (?, ?, ?, ?, ?, ?, 2)");
        $stmt->execute([$name, $password, $mobile, $email, $address, $dob]);
        $message = '<div class="message success">Registration successful. <a href="login.php">Login now</a></div>';
    } catch (PDOException $e) {
        $message = '<div class="message error">' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}
include '../includes/header.php';
?>
<div class="form-card">
<h2>User Registration</h2>
<?= $message; ?>
<form method="post">
<input type="text" name="user_name" placeholder="Full Name" required>
<input type="email" name="user_email" placeholder="Email" required>
<input type="text" name="user_mobile" placeholder="Mobile Number" required>
<input type="text" name="user_address" placeholder="Address">
<input type="date" name="user_dob" required>
<input type="password" name="user_password" placeholder="Password" required>
<button type="submit">Register</button>
</form>
</div>
<?php include '../includes/footer.php'; ?>
