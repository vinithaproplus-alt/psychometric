<?php
session_start();
session_destroy();
unset($_SESSION['uid']);
unset($_SESSION['login']);
unset($_SESSION['flog_username']);
header('Location:login');
?>