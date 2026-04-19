<?php
include 'config.php';

// If user already logged in
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit();
} else {
    header("Location: login.php");
    exit();
}
?>