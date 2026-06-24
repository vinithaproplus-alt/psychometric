<?php
session_start();
ini_set ('display_errors', 'Off');
date_default_timezone_set("Australia/Melbourne");

define ('ROOT_PATH', '');
$page_title = 'General Settings';
$module_name = 'general_settings';

include ROOT_PATH . 'includes/config.php';

$mod = (isset($_GET['mod'])) ? $_GET['mod'] : $_POST['mod'];


if($app->is_logged_in() !== true ) {

	if($mod == 'Ajax') {
			echo "session_timed_out";
			exit;
	}
	else{
		header('Location: index.php');
		exit;
	}	
}

$title_array = getGeneralSettings('website_name');
$title=$title_array[0]['website_name']; 

$pval = $_POST['pval']; 
$uval['id'] = (isset($_GET['id'])) ? $_GET['id'] : $_POST['id'];
$type = (isset($_GET['type'])) ? $_GET['type'] : $_POST['type'];


/*
 * Class Instances
 */

$app->access_table = GENERAL_SETTINGS;

/*
 * Assign limit for display record
 */

$type_frm = $type;
switch($type)
{

	case 'add':
    case 'update':
	
		if($type_frm == 'add')
		{
			 $app->add($pval); //Insert values into database
		}
		else if($type_frm == 'update')		
		{	
			$app->save($pval, array('id = ' => $uval['id'])); //Update values into database
		}
		
		unset($type);
		$_SESSION['flash_msg'] = $alert;
		$_SESSION['color_msg'] = 1;	
		header('Location:general_settings.php');
        break;
    default:
		include ADMIN_LAYOUT_PATH . 'common/header.html';
		$data_settings = $app->find(array('*'), array('conditions' => array('id = ' => 1)));
		include ADMIN_LAYOUT_PATH . $module_name.'.html';
		include ADMIN_LAYOUT_PATH . 'common/footer.html';
        break;
}
?>