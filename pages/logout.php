<?php
// Xóa session
$_SESSION = [];
session_destroy();

// Xóa cookie auto-login
setcookie('tiencute', '', time() - 3600, '/');
setcookie('name', '', time() - 3600, '/');
setcookie('avt', '', time() - 3600, '/');
setcookie('us', '', time() - 3600, '/');
chuyentrang('login.php');

