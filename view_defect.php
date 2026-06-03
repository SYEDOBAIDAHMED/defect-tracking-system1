<?php
require_once 'config.php';
$pageTitle = 'View Defect';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

$defect = mysqli_fetch_assoc(mysqli_query($conn, "SELECT d.*, u.username as reporter, u2.username as assignee FROM defects d JOIN users u ON d.reported_by = u.id LEFT JOIN users u2 ON d.assigned_to = u2.id WHERE d.id = $id"));

if (!$defect) { echo "<div class='container'><p>Defect not found.</p></div>"; include 'includes/footer.php'; exit(); }

$success = '';

// Handle status update (admin/developer)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status']) && ($role === 'admin' || $role === 'developer')) {
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    $old_status = $defect['status'];
    mysqli_query($conn, "UPDATE defects SET status='$new_status', updated_at=NOW() WHERE id=$id");
    mysqli_query($conn, "INSERT INTO status_history (defect_id, changed_by, old_status, new_status) VALUES ($id, $user_id, '$old_status', '$new_status')");
    $success = "Status updated successfully.";
    $defect['status'] = $new_status;
}

// Handle assignment (admin only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign']) && $role === 'admin') {
    $assign_to = (int)$_POST['assign_to'];
    mysqli_query($conn, "UPDATE defects SET assigned_to=$assign_to, status='assigned', updated_at=NOW() WHERE id=$id");
    $success = "Defect assigned successfully.";
    $defect = mysqli_fetch_assoc(mysqli_query($conn, "SELECT d.*, u.username as reporter, u2.username as assignee FROM defects d JOIN users u ON d.reported_by = u.id LEFT JOIN users u2 ON d.assigned_to = u2.id WHERE d.id = $id"));
}

// Handle comment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {
    $comment = mysqli_real_escape_string($conn, trim($_POST['comment']));
    if ($comment) {
        mysqli_query($conn, "INSERT INTO comments (defect_id, user_id, comment) VALUES ($id, $user_id, '$comment')");
        $success = "Comment added.";
    }
}

// Get comments
$comments = mysqli_query($conn, "SELECT c.*, u.username FROM comments c JOIN users u ON c.user_id = u.id WHERE c.defect_id = $id ORDER BY c.created_at ASC");

// Get status history
$history = mysqli_query($conn, "SELECT sh.*, u.username FROM status_history sh JOIN users u ON sh.changed_by = u.id WHERE sh.defect_id = $id ORDER BY sh.changed_at DESC");

// Get developers for assignment
$developers = mysqli_query($conn, "SELECT id, username FROM users WHERE role='developer'");
?>

<div class="container">
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="defect-detail-grid">
        <!-- Main Defect Info -->
        <div class="defect-main">
            <div class="card">
                <div class="defect-title-row">
                    <h2>#<?= $defect['id'] ?> – <?= htmlspecialchars($defect['title']) ?></h2>
                </div>
                <div class="defect-meta">
                    <span class="badge priority-<?= $defect['priority'] ?>"><?= ucfirst($defect['priority']) ?> Priority</span>
                    <span class="badge status-<?= str_replace('_','-',$defect['status']) ?>"><?= ucfirst(str_replace('_',' ',$defect['status'])) ?></span>
                    <span>Reported by: <strong><?= htmlspecialchars($defect['reporter']) ?></strong></span>
                    <span>Assigned to: <strong><?= $defect['assignee'] ?? 'Unassigned' ?></strong></span>
                    <span>Date: <?= date('M d, Y H:i', strtotime($defect['created_at'])) ?></span>
                </div>
                <div class="defect-description">
                    <h4>Description</h4>
                    <p><?= nl2br(htmlspecialchars($defect['description'])) ?></p>
                </div>
            </div>

            <!-- Comments -->
            <div class="card">
                <h3>Comments</h3>
                <?php while ($c = mysqli_fetch_assoc($comments)): ?>
                <div class="comment">
                    <div class="comment-header"><strong><?= htmlspecialchars($c['username']) ?></strong> <span><?= date('M d, Y H:i', strtotime($c['created_at'])) ?></span></div>
                    <p><?= nl2br(htmlspecialchars($c['comment'])) ?></p>
                </div>
                <?php endwhile; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Add a Comment</label>
                        <textarea name="comment" rows="3" placeholder="Write your comment here..."></textarea>
                    </div>
                    <button type="submit" name="add_comment" class="btn btn-primary">Post Comment</button>
                </form>
            </div>
        </div>

        <!-- Sidebar Actions -->
        <div class="defect-sidebar">
            <!-- Update Status -->
            <?php if ($role === 'admin' || $role === 'developer'): ?>
            <div class="card">
                <h4>Update Status</h4>
                <form method="POST">
                    <div class="form-group">
                        <select name="status">
                            <?php foreach(['open','assigned','in_progress','resolved','closed'] as $s): ?>
                            <option value="<?= $s ?>" <?= $defect['status']===$s?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" name="update_status" class="btn btn-primary btn-full">Update Status</button>
                </form>
            </div>
            <?php endif; ?>

            <!-- Assign Defect (Admin only) -->
            <?php if ($role === 'admin'): ?>
            <div class="card">
                <h4>Assign Defect</h4>
                <form method="POST">
                    <div class="form-group">
                        <select name="assign_to">
                            <option value="">Select Developer</option>
                            <?php while ($dev = mysqli_fetch_assoc($developers)): ?>
                            <option value="<?= $dev['id'] ?>" <?= $defect['assigned_to']==$dev['id']?'selected':'' ?>><?= htmlspecialchars($dev['username']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" name="assign" class="btn btn-secondary btn-full">Assign</button>
                </form>
            </div>
            <?php endif; ?>

            <!-- Status History -->
            <div class="card">
                <h4>Status History</h4>
                <?php if (mysqli_num_rows($history) === 0): ?>
                <p><em>No status changes yet.</em></p>
                <?php endif; ?>
                <?php while ($h = mysqli_fetch_assoc($history)): ?>
                <div class="history-item">
                    <small><?= date('M d, Y H:i', strtotime($h['changed_at'])) ?></small><br>
                    <span><?= htmlspecialchars($h['username']) ?>: <em><?= $h['old_status'] ?></em> → <strong><?= $h['new_status'] ?></strong></span>
                </div>
                <?php endwhile; ?>
            </div>

            <a href="defects.php" class="btn btn-secondary btn-full">← Back to Defects</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
