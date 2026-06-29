<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? e($pageTitle) : 'Fitness Tracker'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>
<div class="app-shell">
    <?php if (!empty($showSidebar)) { include __DIR__ . '/sidebar.php'; } ?>
    <div class="main-panel">
        <header class="topbar">
            <div>
                <p class="eyebrow">Fitness Tracker</p>
                <h1><?php echo isset($pageTitle) ? e($pageTitle) : 'Welcome'; ?></h1>
            </div>
            <div class="topbar-actions">
                <button class="icon-btn" id="themeToggle" type="button">☀️</button>
                <?php if (!empty($_SESSION['user'])): ?>
                    <a class="btn btn-secondary" href="logout.php">Logout</a>
                <?php else: ?>
                    <a class="btn btn-primary" href="login.php">Sign In</a>
                <?php endif; ?>
            </div>
        </header>
