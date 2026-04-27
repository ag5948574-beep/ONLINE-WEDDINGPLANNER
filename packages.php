<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: ../auth/login.php'); exit; }
require_once '../config/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO packages (package_planner_id, package_name, package_amount, package_total, package_type, package_description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['package_planner_id'], $_POST['package_name'], $_POST['package_amount'], $_POST['package_total'], $_POST['package_type'], $_POST['package_description']]);
    $message = '<div class="message success">Package added successfully.</div>';
}
$planners = $pdo->query("SELECT planner_id, planner_name FROM planners ORDER BY planner_name ASC")->fetchAll(PDO::FETCH_ASSOC);
$packages = $pdo->query("SELECT p.*, pl.planner_name FROM packages p LEFT JOIN planners pl ON p.package_planner_id = pl.planner_id ORDER BY p.package_id DESC")->fetchAll(PDO::FETCH_ASSOC);
include '../includes/header.php';
?>
<div class="form-card"><h2>Manage Packages</h2><?= $message; ?><form method="post"><select name="package_planner_id" required><option value="">Select Planner</option><?php foreach ($planners as $planner): ?><option value="<?= $planner['planner_id']; ?>"><?= htmlspecialchars($planner['planner_name']); ?></option><?php endforeach; ?></select><input type="text" name="package_name" placeholder="Package Name" required><input type="number" step="0.01" name="package_amount" placeholder="Base Amount" required><input type="number" step="0.01" name="package_total" placeholder="Total Amount" required><input type="text" name="package_type" placeholder="Package Type" required><textarea name="package_description" placeholder="Package Description"></textarea><button type="submit">Add Package</button></form></div>
<div class="card"><h3>Package List</h3><table class="table"><tr><th>ID</th><th>Planner</th><th>Package</th><th>Type</th><th>Amount</th><th>Total</th></tr><?php foreach ($packages as $package): ?><tr><td><?= $package['package_id']; ?></td><td><?= htmlspecialchars($package['planner_name'] ?? 'Not Assigned'); ?></td><td><?= htmlspecialchars($package['package_name']); ?></td><td><?= htmlspecialchars($package['package_type']); ?></td><td>₹<?= number_format($package['package_amount'], 2); ?></td><td>₹<?= number_format($package['package_total'], 2); ?></td></tr><?php endforeach; ?></table></div><?php include '../includes/footer.php'; ?>
