<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../includes/auth_middleware.php';
check_auth();
?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DeyDospagoda - ប្រព័ន្ធគ្រប់គ្រងវត្តដីដុះ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<header class="pagoda-header d-flex justify-content-between align-items-center">
    <div class="pagoda-logo d-flex align-items-center">
        <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" style="width:50px; height:50px; border:2px solid var(--accent-color);">
            <i class="fa-solid fa-gopuram text-danger fs-3"></i>
        </div>
    </div>
    <div class="org-title text-center">
        <h4 class="m-0 m-khmer">វត្តដីដុះ - DeyDospagoda</h4>
    </div>
    <div>
        <button type="button" id="sidebarCollapse" class="btn text-white fs-4">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</header>

<div class="wrapper">