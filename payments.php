<?php
require_once 'includes/dummy_data.php';

// Auth Check
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 2rem;">
    <h1>Recent Payments</h1>
    <div style="font-size: 1.25rem; font-weight: 700; background: var(--surface); padding: 0.75rem 1.5rem; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow);">
        <span style="font-weight: 400; color: var(--text-muted);">Total Balance:</span> 4.350.000 FCFA
    </div>
</div>

<div class="card" style="padding: 0;">
    <?php foreach ($payments as $payment): ?>
    <div class="payment-item">
        <div style="display: flex; align-items: center; gap: 1.5rem;">
            <div style="width: 48px; height: 48px; background: #EEF2FF; color: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                <i class="fa fa-receipt"></i>
            </div>
            <div>
                <div style="font-weight: 600; font-size: 1.125rem;"><?= $payment['project'] ?></div>
                <div style="font-size: 0.875rem; color: var(--text-muted);">From: <?= $payment['client'] ?> • <?= $payment['date'] ?></div>
            </div>
        </div>
        <div style="text-align: right;">
            <div class="amount"><?= $payment['amount'] ?></div>
            <span class="badge badge-<?= $payment['status'] ?>"><?= ucfirst($payment['status']) ?></span>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div style="margin-top: 2rem;">
    <h2>Add New Payment Method</h2>
    <div class="grid-2">
        <div class="card" style="border: 1px dashed var(--primary); background: transparent; display: flex; align-items: center; justify-content: center; padding: 2.5rem; cursor: pointer; color: var(--primary); font-weight: 600;">
            <i class="fa fa-plus" style="margin-right: 0.5rem;"></i> Add Credit/Debit Card
        </div>
        <div class="card" style="border: 1px dashed var(--secondary); background: transparent; display: flex; align-items: center; justify-content: center; padding: 2.5rem; cursor: pointer; color: var(--secondary); font-weight: 600;">
            <i class="fa-brands fa-paypal" style="margin-right: 0.5rem;"></i> Connect with PayPal
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
