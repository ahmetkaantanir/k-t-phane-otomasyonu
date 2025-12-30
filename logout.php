<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    addLog($_SESSION['user_id'], 'Çıkış', 'Kullanıcı sistemden çıkış yaptı');
}

session_destroy();
header('Location: login.php');
exit;
?>

