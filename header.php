<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Online Wedding Planner</title>
<link rel="stylesheet" href="/wedding_plj/assets/css/style.css">
</head>
<body>
<header class="topbar">
<div class="container nav">
<h2>Online Wedding Planner</h2>
<nav>
<a href="/wedding_plj/index.php">Home</a>
<a href="/wedding_plj/auth/login.php">Login</a>
<a href="/wedding_plj/auth/register.php">Register</a>
<a href="/wedding_plj/admin/dashboard.php">Dashboard</a>
</nav>
</div>
</header>
<div class="container">
