<?php
require_once 'config.php';
$pageTitle = 'Reports';
include 'includes/header.php';

// Stats by status
$by_status = mysqli_query($conn, "SELECT status, COUNT(*) as count FROM defects GROUP BY status");
// Stats by priority
$by_priority = mysqli_query($conn, "SELECT priority, COUNT(*) as count FROM defects GROUP BY priority");
// Stats by assignee
$by_assignee = mysqli_query($conn, "SELECT u.username, COUNT(d.id) as count FROM users u LEFT JOIN defects d ON u.id = d.assigned_to WHERE u.role='developer' GROUP BY u.id");
// Recent resolved
$recent_resolved = mysqli_query($conn, "SELECT d.*, u.username as reporter FROM defects d JOIN users u ON d.reported_by=u.id WHERE d.status IN ('resolved','closed') ORDER BY d.updated_at DESC LIMIT 5");

$status_data = [];
$priority_data = [];
while ($r = mysqli_fetch_assoc($by_status)) $status_data[$r['status']] = $r['count'];
while ($r = mysqli_fetch_assoc($by_priority)) $priority_data[$r['priority']] = $r['count'];
$total = array_sum($status_data);
?>

<div class="container">
    <div class="page-header">
        <h2>Reports & Analytics</h2>
        <p>Overview of defect tracking statistics.</p>
    </div>

    <div class="reports-grid">
        <!-- Status Breakdown -->
        <div class="card">
            <h3>Defects by Status</h3>
            <table class="table">
                <thead><tr><th>Status</th><th>Count</th><th>Percentage</th></tr></thead>
                <tbody>
                    <?php foreach(['open','assigned','in_progress','resolved','closed'] as $s):
                        $count = $status_data[$s] ?? 0;
                        $pct = $total > 0 ? round(($count/$total)*100) : 0;
                    ?>
                    <tr>
                        <td><span class="badge status-<?= str_replace('_','-',$s) ?>"><?= ucfirst(str_replace('_',' ',$s)) ?></span></td>
                        <td><?= $count ?></td>
                        <td>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width:<?= $pct ?>%"></div>
                            </div>
                            <?= $pct ?>%
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Priority Breakdown -->
        <div class="card">
            <h3>Defects by Priority</h3>
            <table class="table">
                <thead><tr><th>Priority</th><th>Count</th><th>Percentage</th></tr></thead>
                <tbody>
                    <?php foreach(['critical','high','medium','low'] as $p):
                        $count = $priority_data[$p] ?? 0;
                        $pct = $total > 0 ? round(($count/$total)*100) : 0;
                    ?>
                    <tr>
                        <td><span class="badge priority-<?= $p ?>"><?= ucfirst($p) ?></span></td>
                        <td><?= $count ?></td>
                        <td>
                            <div class="progress-bar">
                                <div class="progress-fill priority-fill-<?= $p ?>" style="width:<?= $pct ?>%"></div>
                            </div>
                            <?= $pct ?>%
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Developer Workload -->
    <div class="card">
        <h3>Developer Workload</h3>
        <table class="table">
            <thead><tr><th>Developer</th><th>Assigned Defects</th></tr></thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($by_assignee)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= $row['count'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Recently Resolved -->
    <div class="card">
        <h3>Recently Resolved Defects</h3>
        <table class="table">
            <thead><tr><th>#</th><th>Title</th><th>Priority</th><th>Resolved Date</th></tr></thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($recent_resolved)): ?>
                <tr>
                    <td>#<?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><span class="badge priority-<?= $row['priority'] ?>"><?= ucfirst($row['priority']) ?></span></td>
                    <td><?= date('M d, Y', strtotime($row['updated_at'])) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div style="text-align:center; margin-top:1rem; color:#888;">
        <p>Total Defects in System: <strong><?= $total ?></strong> | Report generated: <?= date('M d, Y H:i') ?></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
