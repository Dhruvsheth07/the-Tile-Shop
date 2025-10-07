<?php
require_once __DIR__ . '/auth.php';
start_secure_session();
logout_user();
header('Location: login.php?success=You+have+been+logged+out');
exit;
?>
