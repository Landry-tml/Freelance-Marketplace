<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freelance Marketplace</title>
    <link rel="stylesheet" href="style.css">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <a href="index.php" class="sidebar-logo">
                <i class="fa-solid fa-briefcase"></i>
                Freelance Hub
            </a>
            <ul class="nav-links">
                <?php
                $current_page = basename($_SERVER['PHP_SELF']);
                ?>
                <li><a href="projects.php" class="nav-item <?= $current_page == 'projects.php' ? 'active' : '' ?>"><i class="fa-solid fa-list-check"></i> Projects</a></li>
                <li><a href="bids.php" class="nav-item <?= $current_page == 'bids.php' ? 'active' : '' ?>"><i class="fa-solid fa-gavel"></i> Bids</a></li>
                <li><a href="chat.php" class="nav-item <?= $current_page == 'chat.php' ? 'active' : '' ?>"><i class="fa-solid fa-comments"></i> Chat</a></li>
                <li><a href="payments.php" class="nav-item <?= $current_page == 'payments.php' ? 'active' : '' ?>"><i class="fa-solid fa-credit-card"></i> Payments</a></li>
                <li><a href="profile.php" class="nav-item <?= $current_page == 'profile.php' ? 'active' : '' ?>"><i class="fa-solid fa-user"></i> Profile | Requirements</a></li>
                <br><br>
                <li><a href="logout.php" class="nav-item text-danger"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
