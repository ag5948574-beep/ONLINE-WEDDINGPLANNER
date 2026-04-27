<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: ../auth/login.php'); exit; }
require_once '../config/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO payments (payment_user_id, payment_date, payment_amount, payment_method) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['payment_user_id'], $_POST['payment_date'], $_POST['payment_amount'], $_POST['payment_method']]);
    $message = '<div class="message success">Payment added successfully.</div>';
}
$users = $pdo->query("SELECT user_id, user_name FROM users ORDER BY user_name ASC")->fetchAll(PDO::FETCH_ASSOC);
$payments = $pdo->query("SELECT p.*, u.user_name FROM payments p JOIN users u ON p.payment_user_id = u.user_id ORDER BY p.payment_id DESC")->fetchAll(PDO::FETCH_ASSOC);
include '../includes/header.php';
?>
<div class="form-card"><h2>Manage Payments</h2><?= $message; ?><form method="post"><select name="payment_user_id" required><option value="">Select Customer</option><?php foreach ($users as $user): ?><option value="<?= $user['user_id']; ?>"><?= htmlspecialchars($user['user_name']); ?></option><?php endforeach; ?></select><input type="date" name="payment_date" required><input type="number" step="0.01" name="payment_amount" placeholder="Payment Amount" required><select name="payment_method" required><option value="Online">Online</option><option value="Cash">Cash</option><option value="Card">Card</option><option value="UPI">UPI</option></select><button type="submit">Add Payment</button></form></div>
<div class="card"><h3>Payment List</h3><table class="table"><tr><th>ID</th><th>Customer</th><th>Date</th><th>Amount</th><th>Method</th></tr><?php foreach ($payments as $payment): ?><tr><td><?= $payment['payment_id']; ?></td><td><?= htmlspecialchars($payment['user_name']); ?></td><td><?= htmlspecialchars($payment['payment_date']); ?></td><td>₹<?= number_format($payment['payment_amount'], 2); ?></td><td><?= htmlspecialchars($payment['payment_method']); ?></td></tr><?php endforeach; ?></table></div><?php include '../includes/footer.php'; ?>
