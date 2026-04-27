<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: ../auth/login.php'); exit; }
require_once '../config/db.php';
include '../includes/header.php';

$userCount = $pdo->query("SELECT COUNT(*) FROM users WHERE user_role_id = 2")->fetchColumn();
$plannerCount = $pdo->query("SELECT COUNT(*) FROM planners")->fetchColumn();
$venueCount = $pdo->query("SELECT COUNT(*) FROM venues")->fetchColumn();
$bookingCount = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$packageCount = $pdo->query("SELECT COUNT(*) FROM packages")->fetchColumn();
$blogCount = $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
$paymentTotal = $pdo->query("SELECT IFNULL(SUM(payment_amount),0) FROM payments")->fetchColumn();
?>
<div class="card">
<h2>Welcome, <?= htmlspecialchars($_SESSION['user_name']); ?></h2>
<p>Use the modules below to manage the wedding planner portal.</p>
<div class="dashboard-links">
<a href="venues.php">Venues</a>
<a href="bookings.php">Bookings</a>
<a href="planners.php">Planners</a>
<a href="packages.php">Packages</a>
<a href="payments.php">Payments</a>
<a href="blogs.php">Blogs</a>
<a href="reports.php">Reports</a>
<a href="../auth/logout.php">Logout</a>
</div>
</div>
<div class="card">
<h3>Dashboard Summary</h3>
<table class="table">
<tr><th>Total Customers</th><td><?= $userCount; ?></td></tr>
<tr><th>Total Planners</th><td><?= $plannerCount; ?></td></tr>
<tr><th>Total Venues</th><td><?= $venueCount; ?></td></tr>
<tr><th>Total Bookings</th><td><?= $bookingCount; ?></td></tr>
<tr><th>Total Packages</th><td><?= $packageCount; ?></td></tr>
<tr><th>Total Blogs</th><td><?= $blogCount; ?></td></tr>
<tr><th>Total Payments</th><td>₹<?= number_format($paymentTotal, 2); ?></td></tr>
</table>
</div>
<?php include '../includes/footer.php'; ?>
