<?php
include("includes/db.php");
session_start();


$n=10; 
function getName($n) { 
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'; 
    $randomString = ''; 
  
    for ($i = 0; $i < $n; $i++) { 
        $index = rand(0, strlen($characters) - 1); 
        $randomString .= $characters[$index]; 
    } 
  
    return $randomString; 
} 

  $serverName = $_SERVER['SERVER_NAME'];
  $serverPort = $_SERVER['SERVER_PORT'];
  $site_url = dirname('https://' . $serverName . '' . $_SERVER['REQUEST_URI']);
  

    $exist_test_sql="SELECT * FROM test_link WHERE test_code='".$_GET['tid']."' AND user_id='".$_GET['uid']."' ";
    $exist_test_query=mysqli_query($con,$exist_test_sql);
    $exist_query_rs=mysqli_fetch_array($exist_test_query);
    $exist_test_row=mysqli_num_rows($exist_test_query);

     if($exist_test_row>0) {
      $unique_code=$exist_query_rs['invite_code'];
     } else {
      $unique_code=getName($n);
     }


  if($_GET['tid']=='CP1') {

    $unique_link=$site_url. '/career_preference?' .$unique_code; 

  }
  if($_GET['tid']=='CD') {

    $unique_link=$site_url. '/career_drivers?' .$unique_code; 

  }
  if($_GET['tid']=='CO') {

    $unique_link=$site_url. '/career_orientation?' .$unique_code; 

  }
  if($_GET['tid']=='AP') {

    $unique_link=$site_url. '/acquired_personality?' .$unique_code; 

  }
  if($_GET['tid']=='IP') {

    $unique_link=$site_url. '/inherent_personality?' .$unique_code; 

  }
  if($_GET['tid']=='IN') {

    $unique_link=$site_url. '/interpersonal_needs?' .$unique_code; 

  }
  if($_GET['tid']=='EGO') {

    $unique_link=$site_url. '/egogram?' .$unique_code; 

  }
  if($_GET['tid']=='LP') {

    $unique_link=$site_url. '/life_position?' .$unique_code; 

  }
  if($_GET['tid']=='INJ') {

    $unique_link=$site_url. '/injunction?' .$unique_code; 

  }
  if($_GET['tid']=='DR') {

    $unique_link=$site_url. '/drivers?' .$unique_code; 

  }
  if($_GET['tid']=='KLS') {

    $unique_link=$site_url. '/kolb_learninf_style?' .$unique_code; 

  }
  if($_GET['tid']=='HM') {

    $unique_link=$site_url. '/honey_mumford?' .$unique_code; 

  }
  if($_GET['tid']=='MII') {

    $unique_link=$site_url. '/multiple_intelligence?' .$unique_code; 

  }
  if($_GET['tid']=='VAK-ADULT') {

    $unique_link=$site_url. '/vak_adult?' .$unique_code; 

  }

if($_GET['tid']=='VAK') {

    $unique_link=$site_url. '/vak?' .$unique_code; 

  }
  

    $exist_sql="SELECT * FROM test_link WHERE test_code='".$_GET['tid']."' AND user_id='".$_GET['uid']."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $row=mysqli_num_rows($exist_query);
    
    if($row<=0) {

    	 $sql=mysqli_query($con,"INSERT INTO `test_link`(`user_id`, `test_code`, `test_link`, `invite_code`, `date`, `status`) VALUES('".$_GET['uid']."', '".$_GET['tid']."', '".$unique_link."', '".$unique_code."', '".date('Y-m-d')."', '1')");


    }



$sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='unique_link_generation' AND test_code='".$unique_link."' AND user_id='".$_SESSION['uid']."' ";
  $sms_exist_query=mysqli_query($con,$sms_exist_sql);
  $sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {

$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2' ";
$sms_settings_query=mysqli_query($con,$sms_settings_sql);
while($sms_settings_rs=mysqli_fetch_array($sms_settings_query)) { 
if($sms_settings_rs['link_gen']==1) { 
  $mobile_number=$sms_settings_rs['link_gen_no'];
  $sms_text="".ucfirst($_SESSION['flog_username'])." generated test link : ";
  $sms_text.=$unique_link;
  $message=urlencode($sms_text);
    send_sms($mobile_number,$message);

     $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', 'link_generation', '".$message."', '".$unique_link."', '".date('Y-m-d')."', '1')");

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

                              <p>Dear '.$_SESSION['flog_username'].',</p>
            
            <p>You can start your assessment by the following link:</p>
            <p><b>Link : </b> <a href='.$unique_link.'>'.$unique_link.'</a></p>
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



    header('Location:available_test.php');

    ?>