<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? esc($page_title) . ' | ' : ''; ?>BloodBridge - Donor Network</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="navbar">
    <a href="index.php" class="logo"><span class="drop">🩸</span> Blood<span>Bridge</span></a>
    <nav>
        <a href="index.php">Home</a>
        <a href="search.php">Find Donors</a>
        <a href="request-blood.php">Request Blood</a>
        <a href="camps.php">Blood Camps</a>
        <?php if (is_logged_in()): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php" class="btn btn-outline">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php" class="btn btn-primary">Become a Donor</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
