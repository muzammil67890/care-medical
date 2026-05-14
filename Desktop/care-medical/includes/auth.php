<?php
session_start();

function checkLogin($role = null) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    if ($role && $_SESSION['role'] != $role) {
        echo "Access Denied";
        exit();
    }
}
?>