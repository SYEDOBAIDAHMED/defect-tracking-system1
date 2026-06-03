<?php
require_once 'config.php';
$pageTitle = 'Dashboard';
include 'includes/header.php';

// Stats
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM defects"))['c'];
$open = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM defects WHERE status='open'"))['c'];
$in_progress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM defects WHERE status='in_progress'"))['c'];
$resolved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM defects WHERE status='resolved' OR status='closed'"))['c'];

// Recent defects
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if ($role === 'admin') {
    $recent = mysqli_query($conn, "SELECT d.*, u.username as reporter FROM defects d JOIN users u ON d.reported_by = u.id ORDER BY d.created_at DESC LIMIT 5");
} elseif ($role === 'developer') {
    $recent = mysqli_query($conn, "SELECT d.*, u.username as reporter FROM defects d JOIN users u ON d.reported_by = u.id WHERE d.assigned_to = $user_id ORDER BY d.created_at DESC LIMIT 5");
} else {
    $recent = mysqli_query($conn, "SELECT d.*, u.username as reporter FROM defects d JOIN users u ON d.reported_by = u.id WHERE d.reported_by = $user_id ORDER BY d.created_at DESC LIMIT 5");
}
?>

<div class="container">
    <div class="page-header">
        <h2>Dashboard</h2>
        <p>Welcome back, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card stat-total">
            <div class="stat-number"><?= $total ?></div>
            <div class="stat-label">Total Defects</div>
        </div>
        <div class="stat-card stat-open">
            <div class="stat-number"><?= $open ?></div>
            <div class="stat-label">Open</div>
        </div>
        <div class="stat-card stat-progress">
            <div class="stat-number"><?= $in_progress ?></div>
            <div class="stat-label">In Progress</div>
        </div>
        <div class="stat-card stat-resolved">
            <div class="stat-number"><?= $resolved ?></div>
            <div class="stat-label">Resolved/Closed</div>
        </div>
    </div>

    <!-- Recent Defects -->
    <div class="card">
        <div class="card-header">
            <h3>Recent Defects</h3>
            <a href="defects.php" class="btn btn-sm">View All</a>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Reported By</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($recent)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><span class="badge priority-<?= $row['priority'] ?>"><?= ucfirst($row['priority']) ?></span></td>
                    <td><span class="badge status-<?= str_replace('_', '-', $row['status']) ?>"><?= ucfirst(str_replace('_', ' ', $row['status'])) ?></span></td>
                    <td><?= htmlspecialchars($row['reporter']) ?></td>
                    <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                    <td><a href="view_defect.php?id=<?= $row['id'] ?>" class="btn btn-sm">View</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="quick-actions">
        <a href="submit_defect.php" class="btn btn-primary">+ Report New Defect</a>
        <a href="defects.php" class="btn btn-secondary">View All Defects</a>
        <a href="reports.php" class="btn btn-secondary">View Reports</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
