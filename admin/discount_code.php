<?php
session_start();
ini_set ('display_errors', 'Off');
define ('ROOT_PATH', '');
$page_title = 'Discount Code Management';
$module_name = 'discount_code';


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
	function explode_comma($data)
	{
		return explode(',',$data);
	}
	function Listview()
	{
		$app = $GLOBALS['app'];
		$query="SELECT * FROM ".DISCOUNTCODE." ORDER BY id DESC"; 
		return $app->getrows($query);
	}

}


$app->access_table = DISCOUNTCODE;
switch($type)
{
	case 'exists':
		$query = "SELECT * FROM ".DISCOUNTCODE." WHERE id!='".$_POST['id']."' AND code = '".$_POST['code']."'";
		$data =  $app->getrows($query);		
		echo count($data);		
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
	
	//$date = main::explode_hyphen($pval[date]); 
	 


		if($type == 'add')
		{	
			$pval[created_at]=date('Y-m-d H:i:s');
				
			$app->add($pval);
			$last_insert_id = $app->last_inserted_id();
			$alert = ucfirst(str_replace('_',' ',$module_name))." Details Added Successfully";
		}
		else
		{
			$last_insert_id=$uval['id'];
			
			$pval[updated_at]=date('Y-m-d H:i:s');
			$app->save($pval, array('id = ' => $uval['id'])); 
			$alert = ucfirst(str_replace('_',' ',$module_name))." Details Updated Successfully";
		}
		
		// File Upload
		$id=$last_insert_id;
		
		unset($type);
		$_SESSION['flash_msg'] = $alert;
		$_SESSION['color_msg'] = 1;	
		header('location:'.$module_name.'.php');
        break;
	 case 'delete':
	 	$file_field_name; 
	 	$id=$uval['id']; 
		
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
    break;
}
?>

