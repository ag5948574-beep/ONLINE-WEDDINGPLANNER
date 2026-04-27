<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: ../auth/login.php'); exit; }
require_once '../config/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO bookings (booking_user_id, booking_venue_id, booking_title, booking_type, booking_date, booking_description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $_POST['booking_venue_id'], $_POST['booking_title'], $_POST['booking_type'], $_POST['booking_date'], $_POST['booking_description']]);
    $message = '<div class="message success">Booking created successfully.</div>';
}
$venues = $pdo->query("SELECT venue_id, venue_name FROM venues ORDER BY venue_name ASC")->fetchAll(PDO::FETCH_ASSOC);
$bookings = $pdo->query("SELECT b.*, v.venue_name, u.user_name FROM bookings b JOIN venues v ON b.booking_venue_id = v.venue_id JOIN users u ON b.booking_user_id = u.user_id ORDER BY b.booking_id DESC")->fetchAll(PDO::FETCH_ASSOC);
include '../includes/header.php';
?>
<div class="form-card"><h2>Manage Bookings</h2><?= $message; ?><form method="post">
<input type="text" name="booking_title" placeholder="Booking Title" required>
<input type="text" name="booking_type" placeholder="Booking Type" required>
<input type="date" name="booking_date" required>
<select name="booking_venue_id" required><option value="">Select Venue</option><?php foreach ($venues as $venue): ?><option value="<?= $venue['venue_id']; ?>"><?= htmlspecialchars($venue['venue_name']); ?></option><?php endforeach; ?></select>
<textarea name="booking_description" placeholder="Booking Description"></textarea><button type="submit">Create Booking</button></form></div>
<div class="card"><h3>Booking List</h3><table class="table"><tr><th>ID</th><th>Customer</th><th>Venue</th><th>Title</th><th>Date</th><th>Status</th></tr>
<?php foreach ($bookings as $booking): ?><tr><td><?= $booking['booking_id']; ?></td><td><?= htmlspecialchars($booking['user_name']); ?></td><td><?= htmlspecialchars($booking['venue_name']); ?></td><td><?= htmlspecialchars($booking['booking_title']); ?></td><td><?= htmlspecialchars($booking['booking_date']); ?></td><td><?= htmlspecialchars($booking['booking_status']); ?></td></tr><?php endforeach; ?>
</table></div><?php include '../includes/footer.php'; ?>
