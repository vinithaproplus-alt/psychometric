<?php
session_start();
ini_set ('display_errors', 'Off');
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