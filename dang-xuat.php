<?php
session_start();
unset($_SESSION['nguoi_dung']);
header('Location: index.php');
exit;
?>
