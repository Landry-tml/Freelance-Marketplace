<?php
session_start();

// Initialize projects from session for CRUD
if (!isset($_SESSION['projects'])) {
    $_SESSION['projects'] = [
        ['id' => 1, 'title' => 'E-commerce Website Design', 'budget' => '1.500.000 FCFA', 'status' => 'active', 'desc' => 'Looking for a clean, modern e-commerce UI design.'],
        ['id' => 2, 'title' => 'React Native App Development', 'budget' => '3.000.000 FCFA', 'status' => 'pending', 'desc' => 'Need a mobile app developer to build a grocery delivery app.'],
        ['id' => 3, 'title' => 'SEO Optimization', 'budget' => '500.000 FCFA', 'status' => 'active', 'desc' => 'Increase organic traffic for a small business blog.']
    ];
}

$projects = $_SESSION['projects'];

if (!isset($_SESSION['bids'])) {
    $_SESSION['bids'] = [
        ['id' => 1, 'project' => 'E-commerce Website Design', 'freelancer' => 'Alice UX', 'amount' => '1.400.000 FCFA', 'status' => 'pending'],
        ['id' => 2, 'project' => 'React Native App Development', 'freelancer' => 'Bob Dev', 'amount' => '2.800.000 FCFA', 'status' => 'accepted'],
        ['id' => 3, 'project' => 'SEO Optimization', 'freelancer' => 'Charlie SEO', 'amount' => '450.000 FCFA', 'status' => 'rejected']
    ];
}

$bids = $_SESSION['bids'];

if (!isset($_SESSION['payments'])) {
    $_SESSION['payments'] = [
        ['id' => 1, 'client' => 'John Doe', 'project' => 'E-commerce Website Design', 'amount' => '500.000 FCFA (Milestone 1)', 'date' => '2023-10-25', 'status' => 'completed'],
        ['id' => 2, 'client' => 'Jane Smith', 'project' => 'React Native App Development', 'amount' => '1.400.000 FCFA (50% Deposit)', 'date' => '2023-10-26', 'status' => 'pending']
    ];
}

$payments = $_SESSION['payments'];

function check_auth() {
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit();
    }
}
?>
