<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header('Location: /index.php');
    exit();
}
function check_role($role) {
    if ($_SESSION['role'] !== $role) {
        header('Location: /index.php');
        exit();
    }
}
?>
