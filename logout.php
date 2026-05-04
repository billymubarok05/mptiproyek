<?php
session_start();
session_unset();
session_destroy();
header("Location: login.php"); // Alihkan kembali ke halaman login
exit;
?>