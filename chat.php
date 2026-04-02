<?php
require_once 'includes/dummy_data.php';

// Auth Check
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';
?>

<h1 style="margin-bottom: 2rem;">Messages</h1>

<div class="chat-container">
    <div class="chat-sidebar">
        <div class="chat-user active">
            <div style="font-weight: 600;">Alice UX</div>
            <div style="font-size: 0.75rem; color: var(--text-muted);">Typing...</div>
        </div>
        <div class="chat-user">
            <div style="font-weight: 600;">Bob Dev</div>
            <div style="font-size: 0.75rem; color: var(--text-muted);">Great, let's start...</div>
        </div>
        <div class="chat-user">
            <div style="font-weight: 600;">Charlie SEO</div>
            <div style="font-size: 0.75rem; color: var(--text-muted);">The report is ready.</div>
        </div>
    </div>
    <div class="chat-main">
        <div class="chat-messages d-flex flex-column" style="display: flex; flex-direction: column;">
            <div class="message message-incoming">
                Hi! Is the project still open?
            </div>
            <div class="message message-outgoing">
                Hello Alice, yes it is. I've reviewed your portfolio and it looks impressive.
            </div>
            <div class="message message-incoming">
                Thanks! I'd love to discuss the details. When is a good time?
            </div>
            <div class="message message-outgoing">
                Tomorrow at 10 AM works for me.
            </div>
        </div>
        <div class="chat-input shadow-inner">
            <input type="text" class="form-control" placeholder="Type your message here..." style="background: white; border: 1px solid var(--border);">
            <button class="btn btn-primary"><i class="fa fa-paper-plane"></i></button>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
