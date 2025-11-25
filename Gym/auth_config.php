<?php
session_start();
include 'config.php';

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Redirect if already logged in
function requireLogout() {
    if (isLoggedIn()) {
        header("Location: index.php");
        exit();
    }
}

// Get current admin info
function getCurrentAdmin() {
    global $conn;
    if (isset($_SESSION['admin_id'])) {
        $admin_id = $_SESSION['admin_id'];
        $result = mysqli_query($conn, "SELECT * FROM admins WHERE id = '$admin_id'");
        return mysqli_fetch_assoc($result);
    }
    return null;
}
?>