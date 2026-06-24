<?php
session_start();
ini_set ('display_errors', 'Off');
define ('ROOT_PATH', '');
$page_title = 'Blog Management';
$module_name = 'blog';

// Upload Files
$file_field_name = 'image';
$folder_name = 'blog_image';  
// Upload Files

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
		$query="SELECT * FROM ".BLOG." ORDER BY id DESC"; 
		return $app->getrows($query);
	}

}


$app->access_table = BLOG;
switch($type)
{
	case 'exists':
		echo $query = "SELECT * FROM ".BLOG." WHERE id!='".$_POST['id']."' AND title = '".$_POST['title']."'";exit;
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
	
	 $date = main::explode_hyphen($pval[date]); 
	 
	$pval[date]=$date[2]. '-' .$date[0]. '-' .$date[1];

		if($type == 'add')
		{	
			$app->add($pval);
			$last_insert_id = $app->last_inserted_id();
			$alert = ucfirst(str_replace('_',' ',$module_name))." Details Added Successfully";
		}
		else
		{
			$last_insert_id=$uval['id'];
			
			/* Single Image Delete*/					
			if($_FILES[$file_field_name]['name']!='') 
			{ 	
				Upload::delete_single_images($folder_name,$last_insert_id,$file_field_name);
			}
			
			$app->save($pval, array('id = ' => $uval['id'])); 
			$alert = ucfirst(str_replace('_',' ',$module_name))." Details Updated Successfully";
		}
		
		// File Upload
		$id=$last_insert_id;
		if($_FILES[$file_field_name]['name']!='') 
		{ 	
		//$file_name,$tmp_file_name,$folder_name,$field_id,$id,$field_name,$type		
			Upload::single_image_upload($_FILES[$file_field_name]['name'],$_FILES[$file_field_name]['tmp_name'],$folder_name,$field_id='id',$id,$file_field_name,$_FILES[$file_field_name]['type']);
		}
		
		unset($type);
		$_SESSION['flash_msg'] = $alert;
		$_SESSION['color_msg'] = 1;	
		header('location:'.$module_name.'.php');
        break;
	 case 'delete':
	 	$file_field_name; 
	 	$id=$uval['id']; 
		Upload::delete_single_images($folder_name,$id,$file_field_name);
		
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

