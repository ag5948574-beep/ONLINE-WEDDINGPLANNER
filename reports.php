<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: ../auth/login.php'); exit; }
require_once '../config/db.php'; include '../includes/header.php';
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE user_role_id = 2")->fetchColumn();
$totalPlanners = $pdo->query("SELECT COUNT(*) FROM planners")->fetchColumn();
$totalVenues = $pdo->query("SELECT COUNT(*) FROM venues")->fetchColumn();
$totalBookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$totalPackages = $pdo->query("SELECT COUNT(*) FROM packages")->fetchColumn();
$totalBlogs = $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
$totalPayments = $pdo->query("SELECT IFNULL(SUM(payment_amount),0) FROM payments")->fetchColumn();
$recentBookings = $pdo->query("SELECT booking_title, booking_date, booking_status FROM bookings ORDER BY booking_id DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="card"><h2>System Reports</h2><p>Summary report for the Wedding Planner Management System.</p><table class="table"><tr><th>Total Customers</th><td><?= $totalUsers; ?></td></tr><tr><th>Total Planners</th><td><?= $totalPlanners; ?></td></tr><tr><th>Total Venues</th><td><?= $totalVenues; ?></td></tr><tr><th>Total Bookings</th><td><?= $totalBookings; ?></td></tr><tr><th>Total Packages</th><td><?= $totalPackages; ?></td></tr><tr><th>Total Blogs</th><td><?= $totalBlogs; ?></td></tr><tr><th>Total Payment Collection</th><td>₹<?= number_format($totalPayments, 2); ?></td></tr></table></div>
<div class="card"><h3>Recent Booking Report</h3><table class="table"><tr><th>Booking Title</th><th>Date</th><th>Status</th></tr><?php foreach ($recentBookings as $booking): ?><tr><td><?= htmlspecialchars($booking['booking_title']); ?></td><td><?= htmlspecialchars($booking['booking_date']); ?></td><td><?= htmlspecialchars($booking['booking_status']); ?></td></tr><?php endforeach; ?></table></div><?php include '../includes/footer.php'; ?>
