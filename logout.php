<?php
session_start();

// Hapus semua session variables
$_SESSION = array();

// Hapus cookie session jika ada
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-3600, '/');
}

session_destroy();

// Redirect ke halaman login
header('Location: login.php');
exit();
?>