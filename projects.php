<?php
require_once 'includes/dummy_data.php';

// Auth Check
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4" style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 1.5rem;">
    <h1>All Projects</h1>
    <a href="add_project.php" class="btn btn-primary"><i class="fa fa-plus"></i> Post a Project</a>
</div>

<div class="grid-2">
    <?php foreach ($_SESSION['projects'] as $project): ?>
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
            <h2 style="margin:0; font-size: 1.25rem;"><?= htmlspecialchars($project['title']) ?></h2>
            <span class="badge badge-<?= $project['status'] ?>"><?= ucfirst($project['status']) ?></span>
        </div>
        <p style="margin-bottom: 1.5rem; color: var(--text-muted);"><?= htmlspecialchars($project['desc']) ?></p>
        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid var(--border);">
            <div style="font-weight: 600; color: var(--text-main);"><?= htmlspecialchars($project['budget']) ?></div>
            <div style="display: flex; gap: 0.5rem;">
                <a href="edit_project.php?id=<?= $project['id'] ?>" class="btn" style="padding: 0.5rem 0.75rem; background: #F3F4F6;"><i class="fa fa-edit"></i></a>
                <a href="delete_project.php?id=<?= $project['id'] ?>" class="btn btn-danger" onclick="return confirm('Confirm deletion?')" style="padding: 0.5rem 0.75rem;"><i class="fa fa-trash"></i></a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>
