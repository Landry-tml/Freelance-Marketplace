<?php
require_once 'includes/dummy_data.php';
check_auth();

if (isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    $_SESSION['projects'] = array_filter($_SESSION['projects'], function($p) use ($id_to_delete) {
        return $p['id'] != $id_to_delete;
    });
    // Re-index array
    $_SESSION['projects'] = array_values($_SESSION['projects']);
}

header("Location: projects.php");
exit();
?>
