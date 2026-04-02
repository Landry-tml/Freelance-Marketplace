<?php
require_once 'includes/dummy_data.php';
check_auth();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_project = [
        'id' => time(), // Simple unique ID
        'title' => $_POST['title'],
        'budget' => $_POST['budget'] . ' FCFA',
        'status' => 'active',
        'desc' => $_POST['desc']
    ];
    $_SESSION['projects'][] = $new_project;
    header("Location: projects.php");
    exit();
}

include 'includes/header.php';
?>

<h1>Post a New Project</h1>
<div class="card" style="max-width: 600px;">
    <form method="POST">
        <div class="form-group">
            <label class="form-label">Project Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Budget (FCFA)</label>
            <input type="text" name="budget" class="form-control" placeholder="e.g. 500.000" required>
        </div>
        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="desc" class="form-control" rows="5" required></textarea>
        </div>
        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Create Project</button>
            <a href="projects.php" class="btn" style="background: var(--bg-color);">Cancel</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
