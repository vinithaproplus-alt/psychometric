<?php
session_start();
ini_set ('display_errors', 'Off');

date_default_timezone_set("Australia/Melbourne");

define ('ROOT_PATH', '');
$page_title = 'Contact';
$module_name = 'contact';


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
		
		if($_GET['search_term']!='')
		{
			$sql = "SELECT * FROM ".CONTACT." WHERE status=1 AND first_name LIKE '%".trim($_GET['search_term'])."%' OR password LIKE '%".trim($_GET['search_term'])."%' OR email LIKE '%".trim($_GET['search_term'])."%' OR phone LIKE '%".trim($_GET['search_term'])."%' OR date LIKE '%".trim($_GET['search_term'])."%' ORDER BY id DESC "; 
		}
		else
		{
			$sql = "SELECT * FROM ".CONTACT." ORDER BY id DESC ";  
		}
		
		
		
		$data_cnt = $app->getrows($sql);
		$count = count($data_cnt);	
		if ($count > 0) 
		{
			Paging::set_max( $count );
			Paging::calc();// calculation for paging
			$query = $sql.' '.Paging::get_sql_limit();
			return $app->getrows($query);
		}
	}
	
	function country_list($id)
	{
		$app = $GLOBALS['app'];
		$query="SELECT * FROM ".COUNTRY." WHERE status=1 AND id=".$id;
		$data = $app->getrows($query);
		return $data[0]['country'];
	}

}

Paging::set_per_page(ROWS_PER_PAGE);
Paging::set_current_page($page_no);
$seriol_no = Paging::get_first_id()+1;

$app->access_table = CONTACT;
switch($type)
{
	case 'exists':
		/*$query = "SELECT property FROM ".USERS." WHERE id!='".$uval['id']."' AND property = '".$_POST['property']."'";	
		$data =  $app->getrows($query);		
		echo count($data);*/		
		exit;
		
	case 'edit':
		$data = $app->find(array('*'), array('conditions' => array('id = ' => $uval['id'])));
		$pval = $data[0];
	 case 'create':
		include ADMIN_LAYOUT_PATH . 'forms/'.$module_name.'.html';
        break;
	 case 'validation':
		$missing_vals = Validator::validate_data("'".$module_name."'");
        if (!empty( $missing_vals )) 
		{
			
			$missing_data = explode('@@@', $missing_vals);			
			$require_data = main::${$missing_data[1]};
		    echo '~~'.$require_data.'~~' . $missing_data[0] . '~~0';	
			exit;
		}
		else
	    {
			echo "~~~~~~1";
			exit;
		}
	break;
		 
	case 'delete':
		$notice = $alert = ucfirst(str_replace('_',' ',$module_name))." Deleted successfully!";	
		$app->delete($uval);
			
	case 'paging':
    case 'back':
		//Get event records with pagination
		//=================================
        $data = main::Listview();
		include ADMIN_LAYOUT_PATH . $module_name.'.html';
        if($type == 'delete') echo '~~'.$notice;
        if($type == 'back') {
			echo '~~';
			include ADMIN_LAYOUT_PATH . 'common/bread_crumbs.html';
		}
        exit;
        break;
  case 'change_status':
        $app->save($change_status_array, array('id = ' => $uval['id']));
        echo $change_status_array['status'];
        exit;
        break;
  default:
		$data = main::Listview();
		include ADMIN_LAYOUT_PATH . 'common/header.html';
		include ADMIN_LAYOUT_PATH . $module_name.'.html';
		include ADMIN_LAYOUT_PATH . 'common/footer.html';
}

?>