<?php
session_start();
ini_set ('display_errors', 'Off');
date_default_timezone_set("Australia/Melbourne");

//Destory user session details
//============================
if(count($_SESSION) > 0) {
	foreach($_SESSION as $key => $value) {
		unset($_SESSION[$key]);
	}
}
header('Location: index.php');
die();

?>