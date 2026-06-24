<?php
session_start();
ini_set ('display_errors', 'off');
date_default_timezone_set("Australia/Melbourne");

define ('ROOT_PATH', '');
$page_title = 'Set Price';
$module_name = 'price';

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
		$query="SELECT * FROM ".TESTLIST." WHERE test_code='".$_GET['test_code']."' ";	  
		return $app->getrows($query);
	}
}



Paging::set_per_page(ROWS_PER_PAGE);
Paging::set_current_page($page_no);
$seriol_no = Paging::get_first_id()+1;

$app->access_table = TESTLIST;

$change_status_array['status'] =  (isset($_GET['status'])) ? $_GET['status'] : $_POST['status'];

switch($type)
{
	case 'exists':
	
		$app = $GLOBALS['app'];
		$query = "SELECT * FROM ".TESTLIST." WHERE id!='".$uval['id']."' AND name = '".$_POST['name']."'";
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
	
	case 'change_status':
	$app->save($change_status_array, array('id = ' => $uval['id']));
	echo $change_status_array['status'];
	exit;
     break;    
	 
	case 'add':

	$app->access_table = TESTLIST;

	$pval['status']=1;
	$pval['report_id']=$_POST['rid'];

	case 'update':


		if($type == 'add')
		{

		$query = "SELECT * FROM ".TESTLIST." WHERE test_code = '".$pval['test_code']."'"; 
		$data =  $app->getrows($query);		
		$rs = count($data);

		if($rs>0) {

			echo "<script>alert('Price Aleady Set')</script>";

			$alert = ucfirst(str_replace('_',' ',$module_name))."Price Aleady Set";

		} else {


			/*print_r($pval);
			exit;*/
			$app->add($pval);
			$alert = ucfirst(str_replace('_',' ',$module_name))." Details Added Successfully";

		}


		}
		else
		{

		$query = "SELECT * FROM ".TESTLIST." WHERE test_code = '".$_POST['id']."'"; 
		$data =  $app->getrows($query);		
		$rs = count($data);

		if($rs>0) {

			echo "<script>alert('Price Aleady Set')</script>";

			$alert = ucfirst(str_replace('_',' ',$module_name))."Price Aleady Set";

		} else {

			$pval['test_code']=$_POST['id'];
			$pval['report_id']=$_POST['rid'];


			/*print_r($pval);
			exit;*/
			$app->add($pval);
			$alert = ucfirst(str_replace('_',' ',$module_name))." Details Added Successfully";

		}


		    $sql="UPDATE ".TESTLIST." SET price='".$pval['price']."', report_id='".$_POST['rid']."' WHERE test_code='".$_POST['id']."' "; 
			$app->execute($sql); 
			$alert = ucfirst(str_replace('_',' ',$module_name))." Details Updated Successfully";
		}
				
		unset($type);
		$_SESSION['flash_msg'] = $alert;
		$_SESSION['color_msg'] = 1;	
		header('location:list_test.php');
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

    if($_GET['test_code']!='')
		{
			$data = main::Listview();
		} 

			/* password */
			//$password=main::explode_fun(base64_decode($data[0][password]));
			/* password */
		
		include ADMIN_LAYOUT_PATH . 'common/header.html';
		include ADMIN_LAYOUT_PATH . $module_name.'.html';
		include ADMIN_LAYOUT_PATH . 'common/footer.html';
    break;
}

?>
