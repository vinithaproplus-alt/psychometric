<?php
$con=mysqli_connect("localhost","root","","prospertheories_testprodb");
// Check connection
if (mysqli_connect_errno())
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  }
error_reporting(0);

include("classes/phpmailer.class.php");


function send_sms($mobile_number,$message) {

$postUrl = "http://sms.propluslogics.com/app/smsapi/index.php";
$api_key="45B6538F23EC7E";
$campaign=1;
$routeId="20";
$type="text";
$senderId="CHALOM";
$sms_url="http://sms.propluslogics.com/app/smsapi/index.php";



            $ch = curl_init();
            curl_setopt($ch,CURLOPT_URL, $postUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS,"key=".$api_key."&campaign=".$campaign."&routeid=".$routeId."&type=".$type."&contacts=".$mobile_number."&senderid=".$senderId."&msg=".$message);
            $response = json_decode(curl_exec($ch),true);



      curl_close($ch);

}

?>