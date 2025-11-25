<?php
session_start();
include 'config.php';
include 'auth_config.php';

// Redirect to login if not authenticated
if (!isLoggedIn() && basename($_SERVER['PHP_SELF']) != 'login.php' && basename($_SERVER['PHP_SELF']) != 'register.php') {
    header("Location: login.php");
    exit();
}

$current_admin = getCurrentAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Gym Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">University Gym System</div>
            <nav>
                <ul>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="index.php">Dashboard</a></li>
                        <li><a href="members.php">Members</a></li>
                        <li><a href="trainers.php">Trainers</a></li>
                        <li><a href="classes.php">Classes</a></li>
                        <li><a href="payments.php">Payments</a></li>
                        <li><a href="equipment.php">Equipment</a></li>
                        <li class="user-menu">
                            <a href="#" class="user-dropdown">
                                👤 <?php echo $current_admin['username']; ?> ▼
                            </a>
                            <ul class="dropdown-menu">
                                <li><a href="#">Profile</a></li>
                                <li><a href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    
    <div class="container">