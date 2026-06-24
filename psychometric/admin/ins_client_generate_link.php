<?php
session_start();
ini_set ('display_errors', 'Off');
date_default_timezone_set("Australia/Melbourne");

define ('ROOT_PATH', '');
$page_title = 'Generate Links';
$module_name = 'ins_client_generate_link';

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
	function settings()
	{
		$app = $GLOBALS['app'];
		$app->access_table = GENERAL_SETTINGS;;
		return $data = $app->find(array('*'), array('conditions' => array('id  = ' =>1)));	
	}

	function test_list()
	{
		$app = $GLOBALS['app'];
		$query="SELECT * FROM ".TESTLIST." WHERE status=1 AND test_name!='' LIMIT 0,15 ";
		return $app->getrows($query);
	}
	
	
	function Listview()
	{
		$app = $GLOBALS['app'];
		$query="SELECT * FROM ".USERS." ";
		return $app->getrows($query);
	}

	function user_group()
	{
		$app = $GLOBALS['app'];
		$query="SELECT * FROM ".USERS." WHERE group_id!='0' AND client_id='".$_SESSION['admin_logged_id']."' GROUP BY group_id ";
		return $app->getrows($query);
	}


}

Paging::set_per_page(ROWS_PER_PAGE);
Paging::set_current_page($page_no);
$seriol_no = Paging::get_first_id()+1;

$app->access_table = USERS;


$test_list=main::test_list();


$change_status_array['status'] =  (isset($_GET['status'])) ? $_GET['status'] : $_POST['status'];

switch($type)
{
	case 'exists':
	
		$app = $GLOBALS['app'];
		$query = "SELECT * FROM ".USERS." WHERE id!='".$uval['id']."' AND name = '".$_POST['name']."'";
		$data =  $app->getrows($query);		
		$rs = count($data);
		echo $rs;
		exit;
		
	break;
    default:
		
			$users_list = main::Listview();
			/* password */
			//$password=main::explode_fun(base64_decode($data[0][password]));
			/* password */
		
		include ADMIN_LAYOUT_PATH . 'common/header.html';
		include ADMIN_LAYOUT_PATH . $module_name.'.html';
		include ADMIN_LAYOUT_PATH . 'common/footer.html';
    break;
}

?>
