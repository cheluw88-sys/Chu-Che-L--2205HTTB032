<?php
session_start();
$_SESSION['subject'] = 'PHP';
$_SESSION['grade'] = 'A+';
echo "Session đã được thiết lập.";
?>
