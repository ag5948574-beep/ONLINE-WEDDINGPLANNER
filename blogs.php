<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: ../auth/login.php'); exit; }
require_once '../config/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO blogs (blog_user_id, blog_title, blog_type, blog_content, blog_description) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $_POST['blog_title'], $_POST['blog_type'], $_POST['blog_content'], $_POST['blog_description']]);
    $message = '<div class="message success">Blog added successfully.</div>';
}
$blogs = $pdo->query("SELECT b.*, u.user_name FROM blogs b LEFT JOIN users u ON b.blog_user_id = u.user_id ORDER BY b.blog_id DESC")->fetchAll(PDO::FETCH_ASSOC);
include '../includes/header.php';
?>
<div class="form-card"><h2>Manage Blogs</h2><?= $message; ?><form method="post"><input type="text" name="blog_title" placeholder="Blog Title" required><input type="text" name="blog_type" placeholder="Blog Type" required><textarea name="blog_content" placeholder="Blog Content" rows="5" required></textarea><textarea name="blog_description" placeholder="Blog Description"></textarea><button type="submit">Publish Blog</button></form></div>
<div class="card"><h3>Blog List</h3><table class="table"><tr><th>ID</th><th>Author</th><th>Title</th><th>Type</th><th>Created</th></tr><?php foreach ($blogs as $blog): ?><tr><td><?= $blog['blog_id']; ?></td><td><?= htmlspecialchars($blog['user_name'] ?? 'Admin'); ?></td><td><?= htmlspecialchars($blog['blog_title']); ?></td><td><?= htmlspecialchars($blog['blog_type']); ?></td><td><?= htmlspecialchars($blog['created_at']); ?></td></tr><?php endforeach; ?></table></div><?php include '../includes/footer.php'; ?>
