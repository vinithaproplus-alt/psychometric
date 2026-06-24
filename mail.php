<?php
include("includes/db.php");
session_start();

	$email=implode(',',$_POST['email']);
	$link=$_POST['link'];
	$msg="<p>Dear user,<p><p>You can start your assessment by the following link.<p>";
    $msg.="<p>".$link."</p>"; 

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers
$headers .= 'From: <admin@onlineosychometrics.com>' . "\r\n";
//$headers .= 'Cc: myboss@example.com' . "\r\n";

echo $email; 
@mail($email,"Test Links",$msg,$headers);

?>