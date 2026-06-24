<?php

// Include the random string file
require 'rand.php';

// Begin a new session
session_start();
ini_set ('display_errors', 'Off');

// Set the session contents
$_SESSION['captcha_id'] = $str;

?>