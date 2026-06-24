<?php
include("includes/db.php");
session_start();

$sql="SELECT * FROM discountcode WHERE code ='".$_REQUEST['discount_code']."' and status=1 ";
$query=mysqli_query($con,$sql);
$rs=mysqli_fetch_array($query);
$row=mysqli_num_rows($query);
    
    if($row>0) {
    $final_amount=$_REQUEST['discount_amount']-$rs['discount'];
    $_SESSION['ftotal_price']=$final_amount;
    echo  $final_result=$rs['discount']. ',' .$final_amount;
    } else {
    echo "error"; 
   } 

?>