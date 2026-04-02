<?php
require_once 'includes/dummy_data.php';
check_auth();

$id_to_edit = $_GET['id'] ?? null;
$project = null;

// Find project
foreach ($_SESSION['projects'] as $p) {
    if ($p['id'] == $id_to_edit) {
        $project = $p;
        break;
    }
}

if (!$project) {
    header("Location: projects.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_SESSION['projects'] as &$p) {
        if ($p['id'] == $id_to_edit) {
            $p['title'] = $_POST['title'];
            $p['budget'] = $_POST['budget']; // Keeping existing format if not changed
            $p['desc'] = $_POST['desc'];
            $p['status'] = $_POST['status'];
            break;
        }
    }
    header("Location: projects.php");
    exit();
}

include 'includes/header.php';
?>

<h1>Edit Project</h1>
<div class="card" style="max-width: 600px;">
    <form method="POST">
        <div class="form-group">
            <label class="form-label">Project Title</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($project['title']) ?>" required>
        </div>
        <div class="form-group">
            <label class="form-label">Budget (FCFA)</label>
            <input type="text" name="budget" class="form-control" value="<?= htmlspecialchars($project['budget']) ?>" required>
        </div>
        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="active" <?= $project['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                <option value="pending" <?= $project['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="completed" <?= $project['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="desc" class="form-control" rows="5" required><?= htmlspecialchars($project['desc']) ?></textarea>
        </div>
        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Update Project</button>
            <a href="projects.php" class="btn" style="background: var(--bg-color);">Cancel</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
