<?php
session_start();
ini_set ('display_errors', 'Off');

date_default_timezone_set("Australia/Melbourne");

define ('ROOT_PATH', '');
$page_title = 'Report Management';
$module_name = 'cms_report';


include ROOT_PATH . 'includes/config.php';
$mod = (isset($_GET['mod'])) ? $_GET['mod'] : $_POST['mod'];

if($app->is_logged_in() !== true) 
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

/**
 * Get values from js
 **/
 
$pval = $_POST['pval'];
$uval['id'] = (isset($_GET['id'])) ? $_GET['id'] : $_POST['id'];
$type = (isset($_GET['type'])) ? $_GET['type'] : $_POST['type'];
$page_no =  (isset($_GET['page_no'])) ? $_GET['page_no'] : $_POST['page_no'];


$change_status_array['status'] =  (isset($_GET['status'])) ? $_GET['status'] : $_POST['status'];
if($page_no <= 0) 
{
	$page_no = 1;
}

class main
{
	function explode_hyphen($date)  
	{
		return explode('/',$date);
	}
	function explode_fun($date)  
	{
		return explode('-',$date);
	}

	function Listview()
	{
		$app = $GLOBALS['app'];
		$app->access_table = CMS_REPORT;
		$query = "SELECT *	FROM ".CMS_REPORT." WHERE id=1";
		return $app->getrows($query); 
	}
}


$app->access_table = CMS_REPORT;
switch($type)
{
	case 'add':
	case 'update':
		if($type == 'add')
		{
			//echo $pval['home']; exit;
			$app->add($pval);
			$alert = ucfirst(str_replace('_',' ',$module_name))." Added Successfully";
		}
		else
		{
			//echo $pval['home']; exit;
			$app->save($pval, array('id = ' => $uval['id']));
			$alert = ucfirst(str_replace('_',' ',$module_name))." Updated Successfully";
		}
		
		unset($type);
		$_SESSION['flash_msg'] = $alert;
		$_SESSION['color_msg'] = 1;	
		header('location:'.$module_name.'.php?page='.$_GET[page]);
        break;
    default:
		$data = main::Listview();
		include ADMIN_LAYOUT_PATH . 'common/header.html';
		include ADMIN_LAYOUT_PATH . $module_name.'.html';
		include ADMIN_LAYOUT_PATH . 'common/footer.html';
    break;
}

?>