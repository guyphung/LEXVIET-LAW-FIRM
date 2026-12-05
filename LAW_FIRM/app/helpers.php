<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function isLawyer(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'Lawyer';
}

function requireLawyerRole(): void {
    if (!isLoggedIn()) {
        header("Location: ../auth/login.php");
        exit;
    }
    if (!isLawyer()) {
        die("<div style='text-align:center; padding:50px;'><h2>Access Denied: Lawyer Role Required</h2></div>");
    }
}