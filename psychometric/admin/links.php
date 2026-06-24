<?php
session_start();
ini_set ('display_errors', 'off');
date_default_timezone_set("Australia/Melbourne");

define ('ROOT_PATH', '');
$page_title = 'Send Links';
$module_name = 'links';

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
	static function explode_hyphen($date)  
	{
		return explode('/',$date);
	}
	static function explode_fun($date)  
	{
		return explode('-',$date);
	}
	static function listview()
	{
		$app = $GLOBALS['app'];		
		$query = "SELECT *	FROM ".TESTLIST."  WHERE status=1 AND (test_code!='OII_1' AND test_code!='Aptitude Test Batter' AND test_code!='OII_HINDI' ) LIMIT 0,10  ";		
		return $app->getrows($query);
	}
	static function link_restrict_count($test_count,$api_count)
	{
		$app = $GLOBALS['app'];		
		$query = "SELECT *	FROM ".RESTRICT_LINK." WHERE client_id='".$_GET['cid']."' LIMIT ".$api_count.",".$test_count." ";
		return $app->getrows($query);
	}
	static function api_link_restrict_count($count)
	{
		$app = $GLOBALS['app'];		
		$query = "SELECT *	FROM ".RESTRICT_LINK." WHERE client_id='".$_GET['cid']."' LIMIT 0,".$count." ";		
		return $app->getrows($query);
	}
}

Paging::set_per_page(ROWS_PER_PAGE);
Paging::set_current_page($page_no);
$seriol_no = Paging::get_first_id()+1;



$app->access_table = RESTRICT_LINK;

$change_status_array['status'] =  (isset($_GET['status'])) ? $_GET['status'] : $_POST['status'];

switch($type)
{
	case 'exists':
	
		$app = $GLOBALS['app'];
		$query = "SELECT * FROM ".RESTRICT_LINK." WHERE id!='".$uval['id']."' AND name = '".$_POST['name']."'";
		$data =  $app->getrows($query);		
		$rs = count($data);
		echo $rs;
		exit;
		
	break;
		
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
			
			$missing_data = explode('@@@', $missing_vals)   ;			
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
	
		 
	case 'add':

	case 'update':
			

		if($type == 'add')
		{


	    $api_query = "SELECT *	FROM ".RESTRICT_LINK." WHERE client_id='".$_POST['cid']."' LIMIT 0,".count($_POST['api_link'])." ";
		$api_rows=$app->getrows($api_query);


		if(count($api_rows)>0) {

			for($i=0;$i<count($_POST['api_link']);$i++) {

				$pval['client_id']=$_POST['cid'];
				$pval['test_code']=$_POST['api_test_code'][$i];
				$pval['no_of_links']=$_POST['api_link'][$i];
				$pval['status']=1;

					$app->save($pval, array('id = ' => $api_rows[$i]['id'])); 
			} 

		} else {


			for($i=0;$i<count($_POST['api_link']);$i++) {

				$pval['client_id']=$_POST['cid'];
				$pval['test_code']=$_POST['api_test_code'][$i];
				$pval['no_of_links']=$_POST['api_link'][$i];
				$pval['status']=1;

					$app->add($pval);
			} 

		}

		echo $query = "SELECT *	FROM ".RESTRICT_LINK." WHERE client_id='".$_POST['cid']."' LIMIT ".count($_POST['api_link']).",".count($_POST['link'])." ";
		$rows=$app->getrows($query);



		if(count($rows)>0) {

			for($j=0;$j<count($_POST['link']);$j++) {

				$pval['client_id']=$_POST['cid'];
				$pval['test_code']=$_POST['test_code'][$j];
				$pval['no_of_links']=$_POST['link'][$j];
				$pval['status']=1;

				$app->save($pval, array('id = ' => $rows[$j]['id'])); 
			} 


		} else {		

			for($j=0;$j<count($_POST['link']);$j++) {

				$pval['client_id']=$_POST['cid'];
				$pval['test_code']=$_POST['test_code'][$j];
				$pval['no_of_links']=$_POST['link'][$j];
				$pval['status']=1;

					$app->add($pval);
			}
		}
			
		
			$alert = ucfirst(str_replace('_',' ',$module_name))." Details Added Successfully";
		}
				
		unset($type);
		$_SESSION['flash_msg'] = $alert;
		$_SESSION['color_msg'] = 1;	
		header('location:client_list.php');
        break;


	 case 'delete':
	    $app->delete($uval);	
		$notice = $alert = ucfirst(str_replace('_',' ',$module_name))." Deleted Successfully";	 	
        unset($type);
		$_SESSION['flash_msg'] = $alert;
		$_SESSION['color_msg'] = 1;	
		header('location:'.$module_name.'.php');
  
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
		
			$data_test_list=main::listview();


			/* password */
			//$password=main::explode_fun(base64_decode($data[0][password]));
			/* password */
		
		include ADMIN_LAYOUT_PATH . 'common/header.html';
		include ADMIN_LAYOUT_PATH . $module_name.'.html';
		include ADMIN_LAYOUT_PATH . 'common/footer.html';
    break;
}

?>
