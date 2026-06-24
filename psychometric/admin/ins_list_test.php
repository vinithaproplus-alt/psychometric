<?php
session_start();
ini_set ('display_errors', 'Off');
date_default_timezone_set("Australia/Melbourne");

define ('ROOT_PATH', '');
$page_title = 'List Test';
$module_name = 'ins_list_test';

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
		$query = "SELECT *	FROM ".TESTLIST." WHERE status=1 AND (test_code!='OII_1' AND test_code!='Aptitude Test Batter' AND test_code!='OII_HINDI' )   LIMIT 0,10 ";
		/*$data_cnt = $app->getrows($query);
		$count = count($data_cnt);					
		if ($count > 0) 
		 {
				Paging::set_max( $count );
				Paging::calc();
				$query1 = $query.' '.Paging::get_sql_limit();
				return $app->getrows($query1);
		 }*/
		return $app->getrows($query);
	}
	function get_api_price($id)
	{
		$app = $GLOBALS['app'];		
		$query = "SELECT *	FROM ".TESTLIST." WHERE test_code='".$id."' ";
		$data = $app->getrows($query);
		return $data[0]['price'];
	}
}

Paging::set_per_page(ROWS_PER_PAGE);
Paging::set_current_page($page_no);
$seriol_no = Paging::get_first_id()+1;
$data_test_list=main::listview();

$app->access_table = USERS;
switch($type)
{
	case 'exists':
		$query = "SELECT email FROM ".USERS." WHERE id!='".$uval['id']."' AND status=1 AND email = '".$_POST['email']."'";	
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
	 
	 case 'add':
	 case 'update':
	 
		$query = "SELECT * FROM ".USERS." WHERE id!='".$uval['id']."' AND username = '".$pval['username']."'"; 
		$data =  $app->getrows($query);		
		$count = count($data);
		
		if($count>=1)
		{
		    header('Location:profile_list.php?is_exists=yes');
		}
		else
		{
			if($type == 'add')
			{			 
				if($_POST[submit]!='Save & Preview')
				{
					$app->add($pval);
					$alert = ucfirst(str_replace('_',' ',$module_name))." Details Added Successfully";
					header('Location:'.$module_name.'.php'); 
				}
				else
				{
					$app->add($pval);
					$last_insert_id = $app->last_inserted_id();
					$alert = ucfirst(str_replace('_',' ',$module_name))." Details Added Successfully";
					header('Location:profile_edit.php?is_page_load=yes&id='.$last_insert_id); 
				}
				 
			}
			else
			{
				if($_POST[submit]!='Save & Preview')
				{
					$app->save($pval, array('id = ' => $uval['id'])); 
					$alert = ucfirst(str_replace('_',' ',$module_name))." Details Updated Successfully";
					unset($type);
					$_SESSION['flash_msg'] = $alert;
					$_SESSION['color_msg'] = 1;	
					header('Location:'.$module_name.'.php');
				}
				else
				{
					$app->save($pval, array('id = ' => $uval['id'])); 
					$alert = ucfirst(str_replace('_',' ',$module_name))." Details Updated Successfully";				
					header('Location:profile_edit.php?is_page_load=yes&id='.$uval['id']); 			
				}
			}
		}
		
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
		include ADMIN_LAYOUT_PATH . 'common/header.html';
		include ADMIN_LAYOUT_PATH . $module_name.'.html';
		include ADMIN_LAYOUT_PATH . 'common/footer.html';
        break;
}
?>