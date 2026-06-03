<?php
require_once 'config.php';
$pageTitle = 'Admin Panel';
include 'includes/header.php';

if (!isAdmin()) {
    echo "<div class='container'><div class='alert alert-error'>Access denied. Admins only.</div></div>";
    include 'includes/footer.php';
    exit();
}

$success = '';

// Handle add user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $uname = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $urole = mysqli_real_escape_string($conn, $_POST['role']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, password, email, role) VALUES ('$uname', '$pass', '$email', '$urole')";
    if (mysqli_query($conn, $sql)) $success = "User added successfully.";
}

// Handle delete user
if (isset($_GET['delete_user'])) {
    $del_id = (int)$_GET['delete_user'];
    if ($del_id != $_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id=$del_id");
        $success = "User deleted.";
    }
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY role, username");
$defect_stats = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total, SUM(status='open') as open_c, SUM(status='resolved') as resolved_c, SUM(status='closed') as closed_c FROM defects"));
?>

<div class="container">
    <div class="page-header">
        <h2>Admin Panel</h2>
        <p>Manage users and view system statistics.</p>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <!-- System Stats -->
    <div class="card">
        <h3>System Overview</h3>
        <div class="stats-grid">
            <div class="stat-card stat-total"><div class="stat-number"><?= $defect_stats['total'] ?></div><div class="stat-label">Total Defects</div></div>
            <div class="stat-card stat-open"><div class="stat-number"><?= $defect_stats['open_c'] ?></div><div class="stat-label">Open</div></div>
            <div class="stat-card stat-resolved"><div class="stat-number"><?= $defect_stats['resolved_c'] ?></div><div class="stat-label">Resolved</div></div>
            <div class="stat-card stat-progress"><div class="stat-number"><?= $defect_stats['closed_c'] ?></div><div class="stat-label">Closed</div></div>
        </div>
    </div>

    <!-- User Management -->
    <div class="card">
        <h3>User Management</h3>
        <table class="table">
            <thead>
                <tr><th>#</th><th>Username</th><th>Email</th><th>Role</th><th>Created</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php while ($u = mysqli_fetch_assoc($users)): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= htmlspecialchars($u['username']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><span class="badge badge-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
                    <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                        <a href="admin.php?delete_user=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
                        <?php else: ?>
                        <em>You</em>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Add New User -->
    <div class="card">
        <h3>Add New User</h3>
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required placeholder="Username">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required placeholder="Email">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Password">
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="role">
                        <option value="user">General User</option>
                        <option value="developer">Developer</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            <button type="submit" name="add_user" class="btn btn-primary">Add User</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
