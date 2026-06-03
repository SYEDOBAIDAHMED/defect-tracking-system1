<?php
require_once 'config.php';
$pageTitle = 'Report Defect';
include 'includes/header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $reported_by = $_SESSION['user_id'];

    if (empty($title) || empty($description)) {
        $error = "Title and description are required.";
    } else {
        $sql = "INSERT INTO defects (title, description, priority, status, reported_by) VALUES ('$title', '$description', '$priority', 'open', $reported_by)";
        if (mysqli_query($conn, $sql)) {
            $success = "Defect reported successfully!";
        } else {
            $error = "Error submitting defect. Please try again.";
        }
    }
}
?>

<div class="container">
    <div class="page-header">
        <h2>Report a Defect</h2>
        <p>Fill out the form below to report a new defect or issue.</p>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?> <a href="defects.php">View all defects</a></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="submit_defect.php">
            <div class="form-group">
                <label for="title">Defect Title *</label>
                <input type="text" id="title" name="title" placeholder="Brief summary of the defect" required>
            </div>
            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" rows="5" placeholder="Describe the defect in detail. Include steps to reproduce, expected vs actual behavior." required></textarea>
            </div>
            <div class="form-group">
                <label for="priority">Priority Level *</label>
                <select id="priority" name="priority" required>
                    <option value="low">Low – Minor issue, no immediate impact</option>
                    <option value="medium" selected>Medium – Moderate impact on functionality</option>
                    <option value="high">High – Significant impact, needs prompt attention</option>
                    <option value="critical">Critical – System unusable, immediate fix required</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Submit Defect</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
