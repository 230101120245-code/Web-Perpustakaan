<?php
/* ==========================================
   LOGOUT.PHP - V5 PREMIUM
   Sistem Perpustakaan
========================================== */

/* START SESSION */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* HAPUS SEMUA SESSION */
$_SESSION = [];

/* HAPUS COOKIE SESSION JIKA ADA */
if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

/* DESTROY SESSION */
session_destroy();

/* REDIRECT KE LOGIN */
header("Location: index.php");
exit;
?>