<?php
// session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

// check if user connected is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// check if user connected is employe
function isEmploye() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'employe';
}
