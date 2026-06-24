<?php
session_start();
ini_set ('display_errors', 'Off');
date_default_timezone_set("Australia/Melbourne");

define ('ROOT_PATH', '');
$page_title = 'Change Password';
$module_name = 'client_change_password';

include ROOT_PATH . 'includes/config.php';
$mod = (isset($_GET['mod'])) ? $_GET['mod'] : $_POST['mod'];

if($app->is_logged_in() !== true ) 
{
	if($mod == 'Ajax') 
	{
			echo "session_timed_out";
			exit;
	}
	else
	{
		header('Location: index.php');
		exit;
	}	
}

$title_array = getGeneralSettings('website_name');
$title=$title_array[0]['website_name']; 

/**
 * Get values from js
 **/

$id = (isset($_GET['id'])) ? $_GET['id'] : $_POST['id'];
$type = (isset($_GET['type'])) ? $_GET['type'] : $_POST['type'];
$pval = (isset($_GET['pval'])) ? $_GET['pval'] : $_POST['pval'];
/*
 * Class Instances
 */
 
$app->access_table = ADMIN;

/*
 * Assign limit for display record
 */
 
switch($type)
{
	case 'exists';
		$old_psw = Application::encrypt_password($_POST[old_password]);
		$sql="SELECT * FROM ".ADMIN." WHERE password  = '".$old_psw."' AND id =1";
		$data = $app->getrows($sql);
		echo count($data);			
		exit;
			
	case 'add':
	
    case 'update':
		$app->save($pval, array('id = ' => $_SESSION['admin_logged_id']));			
		$_SESSION['flash_msg'] = 'Password has been changed successfully!';
		$_SESSION['color_msg'] = 1;
	include 'logout.php';
		
	default:
		include ADMIN_LAYOUT_PATH . 'common/header.html';
		include ADMIN_LAYOUT_PATH . 'client_change_password.html';
		include ADMIN_LAYOUT_PATH . 'common/footer.html';
    break;
}
?>