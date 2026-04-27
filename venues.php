<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: ../auth/login.php'); exit; }
require_once '../config/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO venues (venue_name, venue_description, venue_type, venue_address, venue_price) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['venue_name'], $_POST['venue_description'], $_POST['venue_type'], $_POST['venue_address'], $_POST['venue_price']]);
    $message = '<div class="message success">Venue added successfully.</div>';
}
$venues = $pdo->query("SELECT * FROM venues ORDER BY venue_id DESC")->fetchAll(PDO::FETCH_ASSOC);
include '../includes/header.php';
?>
<div class="form-card"><h2>Manage Venues</h2><?= $message; ?><form method="post">
<input type="text" name="venue_name" placeholder="Venue Name" required>
<input type="text" name="venue_type" placeholder="Venue Type" required>
<input type="text" name="venue_address" placeholder="Venue Address" required>
<input type="number" step="0.01" name="venue_price" placeholder="Venue Price" required>
<textarea name="venue_description" placeholder="Venue Description"></textarea>
<button type="submit">Add Venue</button></form></div>
<div class="card"><h3>Venue List</h3><table class="table"><tr><th>ID</th><th>Name</th><th>Type</th><th>Address</th><th>Price</th></tr>
<?php foreach ($venues as $venue): ?><tr><td><?= $venue['venue_id']; ?></td><td><?= htmlspecialchars($venue['venue_name']); ?></td><td><?= htmlspecialchars($venue['venue_type']); ?></td><td><?= htmlspecialchars($venue['venue_address']); ?></td><td>₹<?= number_format($venue['venue_price'], 2); ?></td></tr><?php endforeach; ?>
</table></div><?php include '../includes/footer.php'; ?>
