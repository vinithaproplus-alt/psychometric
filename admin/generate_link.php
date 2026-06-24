<?php
session_start();
ini_set ('display_errors', 'Off');
date_default_timezone_set("Australia/Melbourne");

define ('ROOT_PATH', '');
$page_title = 'Generate Links';
$module_name = 'generate_link';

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
		$query="SELECT * FROM ".USERS." order by first_name ASC ";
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

     case 'sent_mail':

     $user_query = "SELECT * FROM ".USERS." WHERE email ='".$_POST['email']."' ";
     $user_data=$app->getrows($user_query);

     $email=$user_data[0]['email'];

	/* $test_query = "SELECT * FROM ".TESTLINKS." WHERE user_id='".$user_data[0]['id']."' AND invite_code ='".$_POST['final_invite_code']."' ";
     $test_query_data=$app->getrows($test_query);

     if(count($test_query_data)==0) {

     $pval['user_id']=$user_data[0]['id'];
	 $pval['test_link']=$_POST['final_test_code']; 
	 $pval['invite_code']=$_POST['final_invite_code']; 
	 $pval['date']=date('Y-m-d');
	 $pval['status']=1;
	 $pval['test_code']=$_POST['test_code'];

     	$app->access_table = TESTLINKS;
	    $app->add($pval); 
     }*/ 

	/* Mail Process */
			

			 $settings = main::settings();
			 
			  $from_email=$settings[0]['admin_mail_id'];
			  $from_name='Test Link - '.$settings[0]['website_name'];	
			  $bcc_mail_id = $settings[0]['bcc_mail'];
			  $url = $settings[0]['url'];		
			  $website_name = $settings[0]['website_name'];
			  $to = $_POST['email'];



			  $body  ='<table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%"><tr>
<td align="center" valign="top">
						<div id="template_header_image">
													</div>
						<table border="0" cellpadding="0" cellspacing="0" width="600" id="template_container" style="background-color: #ffffff; border: 1px solid #dedede; box-shadow: 0 1px 4px rgba(0,0,0,0.1); border-radius: 3px;">
<tr>
<td align="center" valign="top">
									<!-- Header -->
									<table border="0" cellpadding="0" cellspacing="0" width="600" id="template_header" style="background-color: #0080ff; color: #ffffff; border-bottom: 0; font-weight: bold; line-height: 100%; vertical-align: middle; font-family: "Helvetica Neue", Helvetica, Roboto, Arial, sans-serif; border-radius: 3px 3px 0 0;"><tr>
<td id="header_wrapper" style="padding: 36px 48px; display: block;">
												<h1 style="color: #ffffff; font-family: "Helvetica Neue", Helvetica, Roboto, Arial, sans-serif; font-size: 30px; font-weight: 300; line-height: 150%; margin: 0; text-align: left; text-shadow: 0 1px 0 #ab79a1;">'.$from_name.'</h1>
											</td>
										</tr></table>
<!-- End Header -->
</td>
							</tr>
<tr>
<td align="center" valign="top">
									<!-- Body -->
									<table border="0" cellpadding="0" cellspacing="0" width="600" id="template_body"><tr>
<td valign="top" id="body_content" style="background-color: #ffffff;">
												<!-- Content -->
												<table border="0" cellpadding="20" cellspacing="0" width="100%"><tr>
<td valign="top" style="padding: 48px 48px 0;">
															<div id="body_content_inner" style="color: #636363; font-family: "Helvetica Neue", Helvetica, Roboto, Arial, sans-serif; font-size: 14px; line-height: 150%; text-align: left;margin: 0 0 16px;"">

															<p>Dear '.ucfirst($user_data[0]['first_name']).',</p>
            
            <p>You can start your assessment by the following link:</p>
						<p><b>Details are as follows :</p>';

						$final_test_code=explode(',',$_POST['final_test_code']);
						for($t=0;$t<count($final_test_code);$t++) {

						$body.='<p><b>Link :</b> <a href='.$final_test_code[$t].'>'.$final_test_code[$t].'</a></p>';
						}
						
           $body.=' <br><br><p style="font-family:Verdana; font-size:10.5;">Regards by</p>
            <p style="font-family:Verdana; font-size:10.5;">Prosper Theories</p><br><br>
            
															</div>
														</td>
													</tr></table>
<!-- End Content -->
</td>
										</tr></table>
<!-- End Body -->
</td>
							</tr>
<tr>
<td align="center" valign="top">
									<!-- Footer -->
									<table border="0" cellpadding="10" cellspacing="0" width="600" id="template_footer"><tr>
<td valign="top" style="padding: 0; -webkit-border-radius: 6px;">
												<table border="0" cellpadding="10" cellspacing="0" width="100%"><tr>
<td colspan="2" valign="right" id="credit" style="padding: 0 48px 48px 48px; -webkit-border-radius: 6px; border: 0; color: #c09bb9; font-family: Arial; font-size: 12px; line-height: 125%; text-align: left;"><img src="../images/logo.png" width=100></td><td colspan="2" valign="right" id="credit" style="padding: 0 48px 48px 48px; -webkit-border-radius: 6px; border: 0; color: #c09bb9; font-family: Arial; font-size: 12px; line-height: 125%; text-align: right;">
															<p>&copy; '.date('Y').' Prosper Theories.Designed by <a href="https://www.propluslogics.com/" target="_blank">Web Design Company</a></p>
														</td>
													</tr></table>
</td>
										</tr></table>
<!-- End Footer -->
</td>
							</tr>
</table>
</td></tr></table>';
			  
    			
					
				

				
				        $mail =  new Phpmailer();
						$mail->SetFrom($from_email,$from_name);
						$mail->AddAddress($to);
						$mail->AddBCC($bcc_mail_id);
						$mail->Subject    = 'Test Link - Prosper Theories';
						$mail->MsgHTML($body);
						$mail->Send(); 
						
				/* Mail Process */	


				
				unset($type);
				$alert = "Mail Send Successfully.";
				$_SESSION['flash_msg'] = $alert;
				$_SESSION['color_msg'] = 1;	

	 header('Location:'.$module_name.'.php?msg=success'); 


	 break;
	 
	case 'add':

	case 'update':
		if($type == 'add')
		{
			/*print_r($pval);
			exit;*/
			$app->add($pval);
			$alert = ucfirst(str_replace('_',' ',$module_name))." Details Added Successfully";
		}
		else
		{
			$app->save($pval, array('id = ' => $uval['id'])); 
			$alert = ucfirst(str_replace('_',' ',$module_name))." Details Updated Successfully";
		}
				
		unset($type);
		$_SESSION['flash_msg'] = $alert;
		$_SESSION['color_msg'] = 1;	
		header('location:'.str_replace('_edit','_list',$module_name).'.php');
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
        $users_list = main::Listview();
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
		
			$users_list = main::Listview();
			/* password */
			//$password=main::explode_fun(base64_decode($data[0][password]));
			/* password */
		
		include ADMIN_LAYOUT_PATH . 'common/header.html';
		include ADMIN_LAYOUT_PATH . $module_name.'.html';
		//include ADMIN_LAYOUT_PATH . 'common/footer.html';
    break;
}

?>
