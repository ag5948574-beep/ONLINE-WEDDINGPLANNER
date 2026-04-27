<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: ../auth/login.php'); exit; }
require_once '../config/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO planners (planner_name, planner_mobile, planner_email, planner_user_name, planner_password, planner_address) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([trim($_POST['planner_name']), trim($_POST['planner_mobile']), trim($_POST['planner_email']), trim($_POST['planner_user_name']), password_hash($_POST['planner_password'], PASSWORD_DEFAULT), trim($_POST['planner_address'])]);
    $message = '<div class="message success">Planner added successfully.</div>';
}
$planners = $pdo->query("SELECT * FROM planners ORDER BY planner_id DESC")->fetchAll(PDO::FETCH_ASSOC);
include '../includes/header.php';
?>
<div class="form-card"><h2>Manage Planners</h2><?= $message; ?><form method="post">
<input type="text" name="planner_name" placeholder="Planner Name" required><input type="text" name="planner_mobile" placeholder="Planner Mobile" required><input type="email" name="planner_email" placeholder="Planner Email" required><input type="text" name="planner_user_name" placeholder="Planner Username" required><input type="password" name="planner_password" placeholder="Planner Password" required><textarea name="planner_address" placeholder="Planner Address"></textarea><button type="submit">Add Planner</button></form></div>
<div class="card"><h3>Planner List</h3><table class="table"><tr><th>ID</th><th>Name</th><th>Mobile</th><th>Email</th><th>Username</th><th>Address</th></tr>
<?php foreach ($planners as $planner): ?><tr><td><?= $planner['planner_id']; ?></td><td><?= htmlspecialchars($planner['planner_name']); ?></td><td><?= htmlspecialchars($planner['planner_mobile']); ?></td><td><?= htmlspecialchars($planner['planner_email']); ?></td><td><?= htmlspecialchars($planner['planner_user_name']); ?></td><td><?= htmlspecialchars($planner['planner_address']); ?></td></tr><?php endforeach; ?>
</table></div><?php include '../includes/footer.php'; ?>
