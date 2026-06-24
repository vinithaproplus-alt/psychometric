<?php
include("includes/dashboard_header.php");
session_start();

//$getUrl = 'https://api.infobip.com/sms/1/logs?limit=20';

// URL for sending request
$postUrl = "http://sms.propluslogics.com/app/smsapi/index.php";

$Message = urlencode('test msg');
$MobileNumber='9626720201';
            $ch = curl_init();
            curl_setopt($ch,CURLOPT_URL, $postUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS,"key=45BF65932BCB9A&campaign=1&routeid=20&type=text&contacts=".$MobileNumber."&senderid=TAILOR&msg=".$Message);
            $response = json_decode(curl_exec($ch),true);



			curl_close($ch);

/*$postUrl = "http://sms.propluslogics.com/app/smsapi/index.php";
$api_key="45B6538F23EC7E";
$campaign=1;
$routeId="20";
$type="text";
$senderId="CHALOM";
$sms_url="http://sms.propluslogics.com/app/smsapi/index.php";
$message = urlencode('test msg');
$mobile_number='9626720201';



            $ch = curl_init();
            curl_setopt($ch,CURLOPT_URL, $postUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS,"key=".$api_key."&campaign=".$campaign."&routeid=".$routeId."&type=".$type."&contacts=".$mobile_number."&senderid=".$senderId."&msg=".$message);
            $response = json_decode(curl_exec($ch),true);



      curl_close($ch);*/

?>



<div class="inner-block">
    <div class="blank">
    	<h3>Payment Cancelled</h3>
    	<div class="blankpage-main">

<p><?=$cms_rs['payment_cancel'];?></p>
      
        

                  </div>
    	</div>
    </div>



<?php
include("includes/dashboard_footer.php");
?>
