<?php
session_start();
ini_set ('display_errors', 'Off');
date_default_timezone_set("Australia/Melbourne");

define ('ROOT_PATH', '');
$page_title = 'Price List';
$module_name = 'price_list';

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

/*if($pval['name'])
{
	echo $pval['name'];
	echo $_POST['submit']; echo "1<br>";
	echo $_POST['submit2']; echo "2<br>";
	exit;	
}*/


class main
{
   function explode_fun($date)  
	{
		return explode('-',$date);
	}
	function listview()
	{
		$app = $GLOBALS['app'];
		
		$query = "(SELECT *	FROM ".TESTPRICE.")  UNION (SELECT * FROM ".TESTLIST." ORDER BY id DESC)";
		$data_cnt = $app->getrows($query);
		$count = count($data_cnt);					
		if ($count > 0) 
		 {
				Paging::set_max( $count );
				Paging::calc();
				$query1 = $query.' '.Paging::get_sql_limit();
				return $app->getrows($query1);
		 }
		/*return $app->getrows($query);*/
	}


}

Paging::set_per_page(ROWS_PER_PAGE);
Paging::set_current_page($page_no);
$seriol_no = Paging::get_first_id()+1;

$app->access_table = TESTLIST;
switch($type)
{
	case 'exists':
		$query = "SELECT email FROM ".TESTLIST." WHERE id!='".$uval['id']."' AND status=1 AND email = '".$_POST['email']."'";	
		$data =  $app->getrows($query);		
		echo count($data);		
		exit;
		
	case 'edit':
		$data = $app->find(array('*'), array('conditions' => array('id = ' => $uval['id'])));
		$pval = $data[0];
	case 'create':
		include ADMIN_LAYOUT_PATH . 'forms/'.$module_name.'.html';
     break;
	 
	case 'staff':
	 
	 $pval['tips_staff']="yes"; 
	 $app->save($pval, array('id = ' => $uval['id']));
	 $notice = $alert = ucfirst(str_replace('_',' ',$module_name))." User Added as a TIPS STAFF";
	 header('Location:'.$module_name.'.php'); 	
	 
	  break;
	  
	  
	  case 'unstaff':
	 
	  $pval['tips_staff']="no";
	  $app->save($pval, array('id = ' => $uval['id']));
	  $notice = $alert = ucfirst(str_replace('_',' ',$module_name))." User Removed From TIPS STAFF";
	  header('Location:'.$module_name.'.php'); 	
	 
	  break;
	 
	
	case 'delete':
	 		 	
		$notice = $alert = ucfirst(str_replace('_',' ',$module_name))." Deleted successfully!";	
		$app->delete($uval);
			
	case 'paging':
	case 'back':
		//Get category records with pagination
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
		$data = main::listview();
		include ADMIN_LAYOUT_PATH . 'common/header.html';
		include ADMIN_LAYOUT_PATH . $module_name.'.html';
		include ADMIN_LAYOUT_PATH . 'common/footer.html';
        break;
}
?>