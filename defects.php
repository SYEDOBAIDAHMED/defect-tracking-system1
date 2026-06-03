<?php
require_once 'config.php';
$pageTitle = 'All Defects';
include 'includes/header.php';

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// Filters
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$priority_filter = isset($_GET['priority']) ? mysqli_real_escape_string($conn, $_GET['priority']) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$where = [];
if ($role === 'developer') $where[] = "d.assigned_to = $user_id";
if ($role === 'user') $where[] = "d.reported_by = $user_id";
if ($status_filter) $where[] = "d.status = '$status_filter'";
if ($priority_filter) $where[] = "d.priority = '$priority_filter'";
if ($search) $where[] = "(d.title LIKE '%$search%' OR d.description LIKE '%$search%')";

$where_clause = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$sql = "SELECT d.*, u.username as reporter, u2.username as assignee
        FROM defects d
        JOIN users u ON d.reported_by = u.id
        LEFT JOIN users u2 ON d.assigned_to = u2.id
        $where_clause
        ORDER BY d.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="container">
    <div class="page-header">
        <h2>All Defects</h2>
        <a href="submit_defect.php" class="btn btn-primary">+ Report New Defect</a>
    </div>

    <!-- Filters -->
    <div class="card filter-bar">
        <form method="GET" action="defects.php" class="filter-form">
            <input type="text" name="search" placeholder="Search defects..." value="<?= htmlspecialchars($search) ?>">
            <select name="status">
                <option value="">All Statuses</option>
                <option value="open" <?= $status_filter==='open'?'selected':'' ?>>Open</option>
                <option value="assigned" <?= $status_filter==='assigned'?'selected':'' ?>>Assigned</option>
                <option value="in_progress" <?= $status_filter==='in_progress'?'selected':'' ?>>In Progress</option>
                <option value="resolved" <?= $status_filter==='resolved'?'selected':'' ?>>Resolved</option>
                <option value="closed" <?= $status_filter==='closed'?'selected':'' ?>>Closed</option>
            </select>
            <select name="priority">
                <option value="">All Priorities</option>
                <option value="critical" <?= $priority_filter==='critical'?'selected':'' ?>>Critical</option>
                <option value="high" <?= $priority_filter==='high'?'selected':'' ?>>High</option>
                <option value="medium" <?= $priority_filter==='medium'?'selected':'' ?>>Medium</option>
                <option value="low" <?= $priority_filter==='low'?'selected':'' ?>>Low</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="defects.php" class="btn btn-secondary">Clear</a>
        </form>
    </div>

    <!-- Defects Table -->
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Title</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Reported By</th>
                    <th>Assigned To</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) === 0): ?>
                <tr><td colspan="8" style="text-align:center;">No defects found.</td></tr>
                <?php endif; ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>#<?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><span class="badge priority-<?= $row['priority'] ?>"><?= ucfirst($row['priority']) ?></span></td>
                    <td><span class="badge status-<?= str_replace('_','-',$row['status']) ?>"><?= ucfirst(str_replace('_',' ',$row['status'])) ?></span></td>
                    <td><?= htmlspecialchars($row['reporter']) ?></td>
                    <td><?= $row['assignee'] ? htmlspecialchars($row['assignee']) : '<em>Unassigned</em>' ?></td>
                    <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                    <td><a href="view_defect.php?id=<?= $row['id'] ?>" class="btn btn-sm">View</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
