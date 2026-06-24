<?php
include("includes/db.php");
session_start();

class main { 
  function settings()
  {
    $settings_sql="SELECT * FROM  general_settings WHERE id='1' ";
    $settings_query=mysqli_query($con,$settings_sql);
    return $settings_rs=mysqli_fetch_array($settings_query);

  }
}


if($_POST['submit']=="Sign up") {
    
    $exist_sql="SELECT * FROM registration WHERE email='".$_POST['email']."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $row=mysqli_num_rows($exist_query);
    
    if($row>0) {
    header('Location:index?msg=exist');    
    } else {

    	$password=base64_encode($_POST['password'] . '-' . 'n4s'); 
    	$otp=rand(1111,9999);
   
 $sql="INSERT INTO `registration`(`title`,`first_name`, `last_name`, `email`, `gender`, `mobile_no`, `password`,`date`,`utype`,`otp`) VALUES('".$_POST['title']."','".$_POST['first_name']."','".$_POST['last_name']."','".$_POST['email']."','".$_POST['gender']."','".$_POST['mobile_no']."','".$password."','".date('Y-m-d')."','".$_POST['usertype']."','".$otp."')";
$query=mysqli_query($con,$sql);



$settings_sql="SELECT * FROM  general_settings WHERE id='1' ";
$settings_query=mysqli_query($con,$settings_sql);
$settings_rs=mysqli_fetch_array($settings_query);

/* Mail Process */
       
        $from_email=$_POST['email'];
        $from_name='OTP - '.$settings_rs['website_name']; 
        $url = $settings_rs['url'];   
        $website_name = $settings_rs['website_name'];
        $to = $settings_rs['admin_mail_id'];
        
        
 $body1  ='<table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%"><tr>
<td align="center" valign="top">
            <div id="template_header_image">
                          </div>
            <table border="0" cellpadding="0" cellspacing="0" width="600" id="template_container" style="background-color: #ffffff; border: 1px solid #dedede; box-shadow: 0 1px 4px rgba(0,0,0,0.1); border-radius: 3px;">
<tr>
<td align="center" valign="top">
                  <!-- Header -->
                  <table border="0" cellpadding="0" cellspacing="0" width="600" id="template_header" style="background-color: rgb(0,128,255); color: #ffffff; border-bottom: 0; font-weight: bold; line-height: 100%; vertical-align: middle; font-family: "Helvetica Neue", Helvetica, Roboto, Arial, sans-serif; border-radius: 3px 3px 0 0;"><tr>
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

                              <p>Dear '.$_POST['first_name'].',</p>
            
            <p>Enter the OTP to complete your registration on '.$settings_rs['website_name'].' site.</p>
            
            <p><b>OTP : </b>'.$otp.'</p>
           
            <br><br><p style="font-family:Verdana; font-size:10.5;">Regards by</p>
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
<td colspan="2" valign="right" id="credit" style="padding: 0 48px 48px 48px; -webkit-border-radius: 6px; border: 0; color: #c09bb9; font-family: Arial; font-size: 12px; line-height: 125%; text-align: left;"><img src="images/logo.png" width=100></td><td colspan="2" valign="right" id="credit" style="padding: 0 48px 48px 48px; -webkit-border-radius: 6px; border: 0; color: #c09bb9; font-family: Arial; font-size: 12px; line-height: 125%; text-align: right;">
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
            
            
            $mail1 =  new Phpmailer();
            $mail1->SetFrom($to,$from_name);
            $mail1->AddAddress($from_email);
            $mail1->Subject    = 'OTP - '.$settings_rs['website_name'];
            $mail1->MsgHTML($body1);
            $mail1->Send(); 
            
        /* Mail Process */  
        
    
header('Location:otp?msg=success&email='.$_POST['email']);
}

}

if($_POST['otp_submit']=="Submit") {
    
$exist_sql="SELECT * FROM registration WHERE otp='".$_POST['otp']."' and email='".$_POST['email']."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $user_rs=mysqli_fetch_array($exist_query);
    $row=mysqli_num_rows($exist_query);
    
$settings_sql="SELECT * FROM  general_settings WHERE id='1' ";
$settings_query=mysqli_query($con,$settings_sql);
$settings_rs=mysqli_fetch_array($settings_query);

$sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='registration' AND test_code='".$_POST['email']."' AND user_id='".$_POST['email']."' ";
$sms_exist_query=mysqli_query($con,$sms_exist_sql);
$sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {

$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2' ";
$sms_settings_query=mysqli_query($con,$sms_settings_sql);
while($sms_settings_rs=mysqli_fetch_array($sms_settings_query)) { 
if($sms_settings_rs['registration']==1) { 
  $mobile_number=$sms_settings_rs['reg_no'];
  $sms_text="".ucfirst($_POST['first_name'])."  ".ucfirst($_POST['last_name'])." registered on ".$settings_rs['website_name'];
  $message=urlencode($sms_text);
    //send_sms($mobile_number,$message);
    //send_sms($_POST['mobile_no'],"".$_POST['password']." is your password for ".$settings_rs['website_name'].". Don't share anyone");

     //$sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$_POST['email']."', 'registration', '".$message."', '".$_POST['email']."', '".date('Y-m-d')."', '1')");

  }
}
}
    
    if($row>0) {
        
         $sql="UPDATE registration SET status=1 WHERE otp='".$_POST['otp']."' and email='".$_POST['email']."' ";; 
$query=mysqli_query($con,$sql);

/* Mail Process */
       
        $from_email=$user_rs['email'];
        $from_name='Registration - '.$settings_rs['website_name']; 
        $url = $settings_rs['url'];   
        $website_name = $settings_rs['website_name'];
        $to = $settings_rs['admin_mail_id'];
        
        
        $password=explode('-',base64_decode($user_rs['password']));
          
          
       $body  ='<table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%"><tr>
<td align="center" valign="top">
            <div id="template_header_image">
                          </div>
            <table border="0" cellpadding="0" cellspacing="0" width="600" id="template_container" style="background-color: #ffffff; border: 1px solid #dedede; box-shadow: 0 1px 4px rgba(0,0,0,0.1); border-radius: 3px;">
<tr>
<td align="center" valign="top">
                  <!-- Header -->
                  <table border="0" cellpadding="0" cellspacing="0" width="600" id="template_header" style="background-color: rgb(0,128,255); color: #ffffff; border-bottom: 0; font-weight: bold; line-height: 100%; vertical-align: middle; font-family: "Helvetica Neue", Helvetica, Roboto, Arial, sans-serif; border-radius: 3px 3px 0 0;"><tr>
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

                              <p>Dear admin,</p>
            
            <p>User registered on '.$settings_rs['website_name'].' site. Details are as follows :</p>
            <p><b>First Name : </b>'.$user_rs['first_name'].'</p>
            <p><b>Last Name : </b>'.$user_rs['last_name'].'</p>
            <p><b>Email : </b>'.$user_rs['email'].'</p>
            <p><b>Gender : </b>'.$user_rs['gender'].'</p>
            <p><b>Mobile No: </b>'.$user_rs['mobile_no'].'</p>
            <p><b>Password: </b>'.$password['0'].'</p>
            <br><br><p style="font-family:Verdana; font-size:10.5;">Regards by</p>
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
<td colspan="2" valign="right" id="credit" style="padding: 0 48px 48px 48px; -webkit-border-radius: 6px; border: 0; color: #c09bb9; font-family: Arial; font-size: 12px; line-height: 125%; text-align: left;"><img src="images/logo.png" width=100></td><td colspan="2" valign="right" id="credit" style="padding: 0 48px 48px 48px; -webkit-border-radius: 6px; border: 0; color: #c09bb9; font-family: Arial; font-size: 12px; line-height: 125%; text-align: right;">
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
            $mail->Subject    = 'Registration - '.$settings_rs['website_name'];
            $mail->MsgHTML($body);
            $mail->Send();
            
            
            $body1  ='<table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%"><tr>
<td align="center" valign="top">
            <div id="template_header_image">
                          </div>
            <table border="0" cellpadding="0" cellspacing="0" width="600" id="template_container" style="background-color: #ffffff; border: 1px solid #dedede; box-shadow: 0 1px 4px rgba(0,0,0,0.1); border-radius: 3px;">
<tr>
<td align="center" valign="top">
                  <!-- Header -->
                  <table border="0" cellpadding="0" cellspacing="0" width="600" id="template_header" style="background-color: rgb(0,128,255); color: #ffffff; border-bottom: 0; font-weight: bold; line-height: 100%; vertical-align: middle; font-family: "Helvetica Neue", Helvetica, Roboto, Arial, sans-serif; border-radius: 3px 3px 0 0;"><tr>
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

                              <p>Dear '.$user_rs['first_name'].',</p>
            
            <p>You have registered on '.$settings_rs['website_name'].' site. Details are as follows :</p>
            <p><b>First Name : </b>'.$user_rs['first_name'].'</p>
            <p><b>Last Name : </b>'.$user_rs['last_name'].'</p>
            <p><b>Email : </b>'.$user_rs['email'].'</p>
            <p><b>Gender : </b>'.$user_rs['gender'].'</p>
            <p><b>Mobile No: </b>'.$user_rs['mobile_no'].'</p>
            <p><b>Password: </b>'.$password['0'].'</p>
            <br><br><p style="font-family:Verdana; font-size:10.5;">Regards by</p>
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
<td colspan="2" valign="right" id="credit" style="padding: 0 48px 48px 48px; -webkit-border-radius: 6px; border: 0; color: #c09bb9; font-family: Arial; font-size: 12px; line-height: 125%; text-align: left;"><img src="images/logo.png" width=100></td><td colspan="2" valign="right" id="credit" style="padding: 0 48px 48px 48px; -webkit-border-radius: 6px; border: 0; color: #c09bb9; font-family: Arial; font-size: 12px; line-height: 125%; text-align: right;">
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
            
            
            $mail1 =  new Phpmailer();
            $mail1->SetFrom($to,$from_name);
            $mail1->AddAddress($from_email);
            $mail1->Subject    = 'Registration - '.$settings_rs['website_name'];
            $mail1->MsgHTML($body1);
            $mail1->Send(); 
            
        /* Mail Process */ 
        
        header('Location:rsuccess?msg=success');
        
    } else {
       header('Location:otp?email='.$_POST['email'].'&msg=err'); 
    }
    
}

if($_POST['forgot_pwd']=="Submit") {

    $exist_sql="SELECT * FROM registration WHERE email='".$_POST['email']."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $exist_query_rs=mysqli_fetch_array($exist_query);
    $row=mysqli_num_rows($exist_query);

$settings_sql="SELECT * FROM  general_settings WHERE id='1' ";
$settings_query=mysqli_query($con,$settings_sql);
$settings_rs=mysqli_fetch_array($settings_query);

if($row>0) { 


  /* Mail Process */
       
        $from_email=$settings_rs['from_email'];
        $from_name='Forgot Password - '.$settings_rs['website_name']; 
        $url = $settings_rs['url'];   
        $website_name = $settings_rs['website_name'];
        $to = $_POST['email'];

        $pwd=explode('-',base64_decode($exist_query_rs['password']));
        
          
          
       $body  ='<table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%"><tr>
<td align="center" valign="top">
            <div id="template_header_image">
                          </div>
            <table border="0" cellpadding="0" cellspacing="0" width="600" id="template_container" style="background-color: #ffffff; border: 1px solid #dedede; box-shadow: 0 1px 4px rgba(0,0,0,0.1); border-radius: 3px;">
<tr>
<td align="center" valign="top">
                  <!-- Header -->
                  <table border="0" cellpadding="0" cellspacing="0" width="600" id="template_header" style="background-color: rgb(0,128,255); color: #ffffff; border-bottom: 0; font-weight: bold; line-height: 100%; vertical-align: middle; font-family: "Helvetica Neue", Helvetica, Roboto, Arial, sans-serif; border-radius: 3px 3px 0 0;"><tr>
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

                              <p>Dear '.$exist_query_rs['first_name'].',</p>
            
            <p>Your credentials details on '.$settings_rs['website_name'].' site is as follows :</p>            
            <p><b>Email : </b>'.$exist_query_rs['email'].'</p>
            <p><b>Password : </b>'.$pwd['0'].'</p>
            <br><br><p style="font-family:Verdana; font-size:10.5;">Regards by</p>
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
<td colspan="2" valign="right" id="credit" style="padding: 0 48px 48px 48px; -webkit-border-radius: 6px; border: 0; color: #c09bb9; font-family: Arial; font-size: 12px; line-height: 125%; text-align: left;"><img src="images/logo.png" width=100></td><td colspan="2" valign="right" id="credit" style="padding: 0 48px 48px 48px; -webkit-border-radius: 6px; border: 0; color: #c09bb9; font-family: Arial; font-size: 12px; line-height: 125%; text-align: right;">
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
            $mail->AddBCC($settings_rs['bcc_mail']);
            $mail->Subject    = 'Registration - '.$settings_rs['website_name'];
            $mail->MsgHTML($body);
            $mail->Send(); 
   
            
        /* Mail Process */ 
        
         header('Location:forgot_pwd?msg=success');
         
      } else {

        header('Location:forgot_pwd?msg=err');

      }

     


  }


if($_POST['submit']=="Update") {
    
    $exist_sql="SELECT * FROM registration WHERE id!='".$_POST['uid']."' AND email='".$_POST['email']."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $row=mysqli_num_rows($exist_query);
   
    if($row<0) {
    header('Location:signup?msg=exist');    
    } else {

    $password=base64_encode($_POST['password'] . '-' . 'n4s'); 
   
  $sql="UPDATE registration SET title='".$_POST['title']."', first_name='".$_POST['first_name']."', last_name='".$_POST['last_name']."', email='".$_POST['email']."', gender='".$_POST['gender']."', mobile_no='".$_POST['mobile_no']."', password='".$password."' WHERE id='".$_POST['uid']."' ";; 
$query=mysqli_query($con,$sql);
header('Location:signup?msg=success');
}

}

if($_POST['submit']=="Login") {

	$password=base64_encode($_POST['password'] . '-' . 'n4s'); 

     $sql="select * from registration where email='".$_POST['email']."' and password='".$password."' and status='1' ";
     $query=mysqli_query($con,$sql);
     $rs=mysqli_fetch_array($query);
       
     if(mysqli_num_rows($query)>0)
		{
		    
			$_SESSION['login'] = $rs['email'];
			$_SESSION['flog_username'] = $rs['first_name'];
			$_SESSION['uid'] = $rs['id'];
			
			if(!empty($_POST["rememberme"])) {
			setcookie ("user_login", $_POST['email'], time()+ (10 * 365 * 24 * 60 * 60));  
			setcookie ("user_password",	$password,	time()+ (10 * 365 * 24 * 60 * 60));
		} else {
			setcookie ("user_login",""); 
			setcookie ("user_password","");
		}
		
		
			header('Location:dashboard');
		}
		else 
		{
			header('Location:login?msg=err');
		}
		
		
}


if($_POST['send_link']=="Send Mail") {


	$email=$_SESSION['login'];
	$link=$_POST['final_test_code'];
	$invite_code=$_POST['final_invite_code'];


$sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='link_generation' AND test_code='".$link."' AND user_id='".$_SESSION['uid']."' ";
$sms_exist_query=mysqli_query($con,$sms_exist_sql);
$sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {

$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2' ";
$sms_settings_query=mysqli_query($con,$sms_settings_sql);
while($sms_settings_rs=mysqli_fetch_array($sms_settings_query)) { 
if($sms_settings_rs['link_gen']==1) { 
  $mobile_number=$sms_settings_rs['link_gen_no'];
  $sms_text="".ucfirst($_SESSION['flog_username'])." generated test link : ";
  $sms_text.=$link;
  $message=urlencode($sms_text);
    send_sms($mobile_number,$message);

     $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', 'link_generation', '".$message."', '".$link."', '".date('Y-m-d')."', '1')");

  }
}
}
	
$settings_sql="SELECT * FROM  general_settings WHERE id='1' ";
$settings_query=mysqli_query($con,$settings_sql);
$settings_rs=mysqli_fetch_array($settings_query);

/* Mail Process */
       
        $from_email=$settings_rs['from_email'];
        $from_name='Test Link - '.$settings_rs['website_name']; 
        $url = $settings_rs['url'];   
        $website_name = $settings_rs['website_name'];
        $to = $_SESSION['login'];
        
          
          
       $body  ='<table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%"><tr>
<td align="center" valign="top">
            <div id="template_header_image">
                          </div>
            <table border="0" cellpadding="0" cellspacing="0" width="600" id="template_container" style="background-color: #ffffff; border: 1px solid #dedede; box-shadow: 0 1px 4px rgba(0,0,0,0.1); border-radius: 3px;">
<tr>
<td align="center" valign="top">
                  <!-- Header -->
                  <table border="0" cellpadding="0" cellspacing="0" width="600" id="template_header" style="background-color: rgb(0,128,255); color: #ffffff; border-bottom: 0; font-weight: bold; line-height: 100%; vertical-align: middle; font-family: "Helvetica Neue", Helvetica, Roboto, Arial, sans-serif; border-radius: 3px 3px 0 0;"><tr>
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

                              <p>Dear '.$_SESSION['flog_username'].',</p>
            
           <p>You can start your assessment by the following link:</p>
            <p><b>Link :</b> <a href='.$link.'>'.$link.'</a></p>
            <br><br><p style="font-family:Verdana; font-size:10.5;">Regards by</p>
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
<td colspan="2" valign="right" id="credit" style="padding: 0 48px 48px 48px; -webkit-border-radius: 6px; border: 0; color: #c09bb9; font-family: Arial; font-size: 12px; line-height: 125%; text-align: left;"><img src="images/logo.png" width=100></td><td colspan="2" valign="right" id="credit" style="padding: 0 48px 48px 48px; -webkit-border-radius: 6px; border: 0; color: #c09bb9; font-family: Arial; font-size: 12px; line-height: 125%; text-align: right;">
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
            $mail->AddBCC($settings_rs['bcc_mail']);
            $mail->Subject    = 'Test Link - Prosper Theories';
            $mail->MsgHTML($body);
            $mail->Send(); 
            
        /* Mail Process */  


	  $exist_sql="SELECT * FROM test_link WHERE test_code='".$_POST['test_code']."' AND user_id='".$_SESSION['uid']."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $row=mysqli_num_rows($exist_query);
    
    if($row<=0) {

    	$sql=mysqli_query($con,"INSERT INTO `test_link`(`user_id`, `test_code`, `test_link`, `invite_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', '".$_POST['test_code']."', '".$link."', '".$invite_code."', '".date('Y-m-d')."', '1')");


    }



	 $exist_sql="UPDATE order_details SET mail='1', link='".$link."' WHERE user_id='".$_SESSION['uid']."' AND test_code='".$_POST['test_code']."' "; 
    $exist_query=mysqli_query($con,$exist_sql);



	echo "<script>alert('Link send to your mail.');</script>";
	header('Location:available_test?msg=sent');
	}

  if($_GET['type']=="download_report") {
 

$curl = curl_init();
curl_setopt_array($curl, array(
 CURLOPT_URL => "http://api.onlinepsychometrictest.com/report_pdf",
 CURLOPT_RETURNTRANSFER => true,
 CURLOPT_ENCODING => "",
 CURLOPT_MAXREDIRS => 10,
 CURLOPT_TIMEOUT => 30,
 CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
 CURLOPT_CUSTOMREQUEST => "POST",
 CURLOPT_POSTFIELDS =>
"secretCode=107b4d42ab435980e40d22bdd1e175a1&inviteCode=".$_GET[invitecode]."&reportID=".$_GET[rid]." ",

));

$destination = dirname(__FILE__) . '/pdf/file.pdf';
$file = fopen($destination, "w+");
fputs($file, $data);
fclose($file);
$filename = ''.$_GET[user_name].'_'.$_GET[testcode].'_report.pdf';

header("Cache-Control: public");
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/pdf");
header("Content-Transfer-Encoding: binary");
$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);
if ($err) {
 echo "cURL Error #:" . $err;
} else {
 echo $response;
}


  }


?>

