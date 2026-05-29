<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function check_auth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit;
    }
}

function verify_access($allowed_page) {
    check_auth();
    $role = $_SESSION['user_role'];
    
    if ($role === 'Admin') return true;
    
    if ($role === 'Permission User') {
        if ($_SESSION['assigned_page'] === $allowed_page) {
            return true;
        }
    }
    
    return false; // Returns status flag; page elements adjust dynamically
}

function can_modify($allowed_page) {
    return ($_SESSION['user_role'] === 'Admin' || ($_SESSION['user_role'] === 'Permission User' && $_SESSION['assigned_page'] === $allowed_page));
}
?>