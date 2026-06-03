<?php requireLogin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' – ' : '' ?>Defect Tracker</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar">
    <div class="nav-brand">🐛 Defect Tracker</div>
    <div class="nav-links">
        <a href="dashboard.php" <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'class="active"' : '' ?>>Dashboard</a>
        <a href="defects.php" <?= basename($_SERVER['PHP_SELF']) === 'defects.php' ? 'class="active"' : '' ?>>All Defects</a>
        <a href="submit_defect.php" <?= basename($_SERVER['PHP_SELF']) === 'submit_defect.php' ? 'class="active"' : '' ?>>Report Defect</a>
        <?php if (isAdmin()): ?>
        <a href="admin.php" <?= basename($_SERVER['PHP_SELF']) === 'admin.php' ? 'class="active"' : '' ?>>Admin Panel</a>
        <?php endif; ?>
        <a href="reports.php" <?= basename($_SERVER['PHP_SELF']) === 'reports.php' ? 'class="active"' : '' ?>>Reports</a>
    </div>
    <div class="nav-user">
        👤 <?= htmlspecialchars($_SESSION['username']) ?>
        <span class="badge badge-<?= $_SESSION['role'] ?>"><?= ucfirst($_SESSION['role']) ?></span>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>
