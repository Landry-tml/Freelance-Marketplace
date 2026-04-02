<?php
require_once 'includes/dummy_data.php';

// Auth Check
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';
?>

<div style="margin-bottom: 2rem;">
    <h1>Recent Bids</h1>
    <p>Monitor your active bids on projects you're interested in.</p>
</div>

<div class="card" style="padding: 0;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead style="background: var(--bg-color); border-bottom: 1px solid var(--border);">
            <tr>
                <th style="padding: 1rem; text-align: left;">Project</th>
                <th style="padding: 1rem; text-align: left;">Freelancer</th>
                <th style="padding: 1rem; text-align: left;">Amount</th>
                <th style="padding: 1rem; text-align: left;">Status</th>
                <th style="padding: 1rem; text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bids as $bid): ?>
            <tr style="border-bottom: 1px solid var(--border);">
                <td style="padding: 1.25rem;">
                    <div style="font-weight: 500;"><?= $bid['project'] ?></div>
                </td>
                <td style="padding: 1.25rem;"><?= $bid['freelancer'] ?></td>
                <td style="padding: 1.25rem; font-weight: 600; color: var(--primary);"><?= $bid['amount'] ?></td>
                <td style="padding: 1.25rem;">
                    <span class="badge badge-<?= $bid['status'] ?>"><?= ucfirst($bid['status']) ?></span>
                </td>
                <td style="padding: 1.25rem; text-align: center;">
                    <button class="btn" style="padding: 0.5rem; background:#F3F4F6;"><i class="fa fa-eye"></i></button>
                    <button class="btn" style="padding: 0.5rem; background:#F3F4F6;"><i class="fa fa-envelope"></i></button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
