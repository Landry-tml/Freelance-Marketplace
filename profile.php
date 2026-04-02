<?php
require_once 'includes/dummy_data.php';

// Auth Check
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';
?>

<div style="margin-bottom: 2.5rem; display: flex; align-items: center; gap: 2rem;">
    <div style="width: 100px; height: 100px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: 700;">
        TL
    </div>
    <div>
        <h1 style="margin: 0; font-size: 2.5rem;"><?= $_SESSION['user'] ?></h1>
        <p style="font-size: 1.125rem;">Student | Freelance Enthusiast</p>
        <span class="badge badge-active" style="display: inline-flex; align-items: center; gap: 0.5rem;"><i class="fa fa-check-circle"></i> Verified Profile</span>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <h3>Assignment Requirements</h3>
        <p>Details for <strong>Assignment #54 - Freelance Marketplace</strong>.</p>
        <ul style="list-style: none; margin-top: 1rem; color: var(--text-muted); line-height: 2;">
            <li><i class="fa fa-check" style="color: var(--secondary); margin-right: 0.5rem;"></i> Login Screen/Feature</li>
            <li><i class="fa fa-check" style="color: var(--secondary); margin-right: 0.5rem;"></i> Projects Screen/Feature</li>
            <li><i class="fa fa-check" style="color: var(--secondary); margin-right: 0.5rem;"></i> Bids Screen/Feature</li>
            <li><i class="fa fa-check" style="color: var(--secondary); margin-right: 0.5rem;"></i> Chat Screen/Feature</li>
            <li><i class="fa fa-check" style="color: var(--secondary); margin-right: 0.5rem;"></i> Payments Screen/Feature</li>
            <li><i class="fa fa-check" style="color: var(--secondary); margin-right: 0.5rem;"></i> Profile | Requirements Screen</li>
        </ul>
        <button class="btn btn-primary" style="margin-top: 1rem; width: 100%;">View Grading Rubric</button>
    </div>

    <div class="card">
        <h3>Account Settings</h3>
        <form style="margin-top: 1rem;">
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" class="form-control" value="TEMOLONG LANDRY">
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" value="landry@example.com">
            </div>
            <div class="form-group">
                <label class="form-label">Your Bio</label>
                <textarea class="form-control" rows="3" style="resize: none;">Building robust freelance solutions using modern web technologies like PHP, HTML5 and CSS3.</textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Save Changes</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
