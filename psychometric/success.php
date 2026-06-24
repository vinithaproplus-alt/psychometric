<?php
error_reporting(0);
session_start();
date_default_timezone_set('Africa/Lagos');
ini_set('magic_quotes_runtime', 0);


include("includes/db.php");

require('razorpay/config.php');
require('razorpay/razorpay-php/Razorpay.php');
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;



$success = true;

$error = "Payment Failed";

if (empty($_POST['razorpay_payment_id']) === false)
{
    $api = new Api($keyId, $keySecret);

    try
    {
        // Please note that the razorpay order ID must
        // come from a trusted source (session here, but
        // could be database or something else)
        $attributes = array(
            'razorpay_order_id' => $_POST['razorpay_order_id'],
            'razorpay_payment_id' => $_POST['razorpay_payment_id'],
            'razorpay_signature' => $_POST['razorpay_signature']
        );

        $api->utility->verifyPaymentSignature($attributes);
    }
    catch(SignatureVerificationError $e)
    {
        $success = false;
        $error = 'Razorpay Error : ' . $e->getMessage();
    }
}

if ($success === true)
{
$settings_sql="SELECT * FROM  general_settings WHERE id='1' ";
$settings_query=mysqli_query($con,$settings_sql);
$settings_rs=mysqli_fetch_array($settings_query);


 $testcode=explode(',', $_GET['testcode']);

 for($i=0;$i<count($testcode);$i++) { 

  if($testcode[$i]!="") { 
   
 $sql="INSERT INTO `order_details`(`order_id`, `user_id`, `test_code`, `price`, `status`, `date`) VALUES('".$_GET['order_id']."','".$_GET['uid']."','".$testcode[$i]."','".$_GET['price']."','paid','".date('Y-m-d')."')";
 $query=mysqli_query($con,$sql); 
}
  }


  $sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='payment' AND test_code='".$_GET['testcode']."' AND user_id='".$_SESSION['uid']."' ";
  $sms_exist_query=mysqli_query($con,$sms_exist_sql);
  $sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {


$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2' ";
$sms_settings_query=mysqli_query($con,$sms_settings_sql);
while($sms_settings_rs=mysqli_fetch_array($sms_settings_query)) { 
if($sms_settings_rs['payment']==1) { 
  $mobile_number=$sms_settings_rs['payment_no'];
  $sms_text="".ucfirst($_SESSION['flog_username'])." paid successfully for the following test code: ";
  $sms_text.=$_GET['testcode'];
  $message=urlencode($sms_text);
    send_sms($mobile_number,$message);

    $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', 'payment', '".$message."', '".$_GET['testcode']."', '".date('Y-m-d')."', '1')");
  }
}

    }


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
            
            <p>Your payment is successfull. Now you can generate your test link.</p>
            <p>Your payment details are as follows:</p>
            <p><b>Test Code : </b> '.$_GET['testcode'].'</p>
            <p><b>Price  :</b> INR '.$_GET['price'].'</p>
            <p><b>Date : </b> '.date('Y-m-d').'</p>
            <br><br><p style="font-family:Verdana; font-size:10.5;">Regards by</p>
            <p style="font-family:Verdana; font-size:10.5;">Proper Theories</p><br><br>
            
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
                              <p>&copy; '.date('Y').' Proper Theories.Designed by <a href="https://www.propluslogics.com/" target="_blank">Web Design Company</a></p>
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


echo "<script>alert('Paid Successfully');</script>";

header('Location:available_test');exit;

}
else
{ 
  include("includes/dashboard_header.php");
  ?>

  <div class="inner-block">
    <div class="blank">
      <h3>Your payment failed</h3>
      <div class="blankpage-main">
             <p><?=$error?></p>
           </div>
         </div>
       </div>

<?php
$serverName1 = $_SERVER['SERVER_NAME'];
$serverPort1 = $_SERVER['SERVER_PORT'];
$url1 = dirname('http://' . $serverName1 . '' . $_SERVER['REQUEST_URI']);
$cancelUrl1 =  $url1 . "/cancel.php?type=cancel";
header('Location:'.$cancelUrl1);
include("includes/dashboard_footer.php");
 }

?>

