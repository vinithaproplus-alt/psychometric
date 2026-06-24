<?php

session_start();

ini_set ('display_errors', 'Off');

date_default_timezone_set("Australia/Melbourne");



define ('ROOT_PATH', '');

$page_title = 'Profile List';

$module_name = 'profile_list';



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
	function settings()
	{
		$app = $GLOBALS['app'];
		$app->access_table = GENERAL_SETTINGS;;
		return $data = $app->find(array('*'), array('conditions' => array('id  = ' =>1)));	
	}

	function listview()

	{

		$app = $GLOBALS['app'];

		if($_GET['search_term']!='')

		{
		    
		    if($_SESSION['admin_logged_id']=="1") { 

			$query = "SELECT * FROM ".USERS." WHERE  first_name LIKE '%".trim($_GET['search_term'])."%' OR last_name LIKE '%".trim($_GET['search_term'])."%' OR email LIKE '%".trim($_GET['search_term'])."%' ORDER BY id DESC "; 
		    } else {
		       $query = "SELECT * FROM ".USERS." WHERE client_id='".$_SESSION['admin_logged_id']."' and (first_name LIKE '%".trim($_GET['search_term'])."%' OR last_name LIKE '%".trim($_GET['search_term'])."%' OR email LIKE '%".trim($_GET['search_term'])."%') ORDER BY id DESC "; 
		    }

			

		}

		else

		{
		    
		    if($_SESSION['admin_logged_id']=="1") { 

  $query = "SELECT * FROM ".USERS." ORDER BY id DESC ";
} else {
	 $query = "SELECT * FROM ".USERS." WHERE client_id='".$_SESSION['admin_logged_id']."' ORDER BY id DESC ";
}

		}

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

	function get_client_details($id)
	{
		$app = $GLOBALS['app'];
		$query="SELECT * FROM admin_user WHERE id='".$id."' ";
		return $client_info=$app->getrows($query);
		 
	}

}



Paging::set_per_page(ROWS_PER_PAGE);

Paging::set_current_page($page_no);

$seriol_no = Paging::get_first_id()+1;

 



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

	  

	 

	 case 'add':

	 case 'update':

	    $pval['date']=date('Y-m-d');
	    $pval['client_id']=$_SESSION['admin_logged_id'];

		$query = "SELECT * FROM ".USERS." WHERE id!='".$uval['id']."' AND email = '".$pval['email']."'"; 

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
            $pval['date']=date('Y-m-d');
         	$pval['client_id']=$_SESSION['admin_logged_id'];

				$app->add($pval);



				/* Mail Process */
			

			 $settings = main::settings();
			 
			  $from_email=$settings[0]['admin_mail_id'];
			  $from_name='Registration - '.$settings[0]['website_name'];	
			  $bcc_mail_id = $settings[0]['bcc_mail'];
			  $url = $settings[0]['url'];		
			  $website_name = $settings[0]['website_name'];
			  $to = $pval['email'];

			  echo $body  ='<table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%"><tr>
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

															<p>Dear '.$pval['first_name'].',</p>
            
            <p>Admin registered you as user on '.$settings[0]['website_name'].' site. Details are as follows :</p>
            <p><b>First Name : </b>'.$pval['first_name'].'</p>
            <p><b>Last Name : </b>'.$pval['last_name'].'</p>
            <p><b>Email : </b>'.$pval['email'].'</p>
            <p><b>Gender :</b>'.$pval['gender'].'</p>
            <p><b>Mobile No: </b>'.$pval['mobile_no'].'</p>
            <p><b>Password: </b>'.$pval['password'].'</p>
            <br><br><p style="font-family:Verdana; font-size:10.5;">Regards by</p>
            <p style="font-family:Verdana; font-size:10.5;">UPBRIGHT</p><br><br>
            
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
															<p>&copy; 2019 UP BRIGHT.Designed by <a href="https://www.propluslogics.com/" target="_blank">Web Design Company</a></p>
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
						$mail->Subject    = ' Registration - '.$settings_rs['website_name'];
						$mail->MsgHTML($body);
						$mail->Send(); 


						
				/* Mail Process */

					$alert = ucfirst(str_replace('_',' ',$module_name))." Details Added Successfully";

					header('Location:'.$module_name.'.php');


			 

			}

			else

			{

			
					$app->save($pval, array('id = ' => $uval['id'])); 

					$alert = ucfirst(str_replace('_',' ',$module_name))." Details Updated Successfully";

					unset($type);

					$_SESSION['flash_msg'] = $alert;

					$_SESSION['color_msg'] = 1;	

					header('Location:'.$module_name.'.php');

				
				

			}




		}

		

     break;

	case 'delete':

	 		 	


		$sql="DELETE FROM ".ORDERDETAILS."  WHERE user_id='".$uval['id']."' ";

		$app->execute($sql);



		$sql1="DELETE FROM ".SMSDETAILS." WHERE user_id='".$uval['id']."' ";

		$app->execute($sql1);



		$sql2="DELETE FROM ".TESTLINKS." WHERE user_id='".$uval['id']."' ";

		$app->execute($sql2);



		$sql3="DELETE FROM ".TESTSCORE." WHERE user_id='".$uval['id']."' ";

		$app->execute($sql3);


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