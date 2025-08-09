<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require 'db.php'; // Include the database connection file

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function redirectIfNotAdmin() {
    if (!isAdmin()) {
        header('Location: logout.php');
        exit();
    }
}
?>
