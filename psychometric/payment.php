<?php
include("includes/dashboard_header.php");
error_reporting(0);
session_start();
?>

<!--inner block start here-->
 <!---main section start--->
	<?php 



  $order_id1=rand(11111,99999);

  $serverName1 = $_SERVER['SERVER_NAME'];

  $serverPort1 = $_SERVER['SERVER_PORT'];

  $url1 = dirname('https://' . $serverName1 . '' . $_SERVER['REQUEST_URI']);

  $returnUrl1 = $url1 . "/success?type=success&order_id=$order_id1&testcode=".$_POST['test_code']."&price=".$_POST['amount']."&uid=".$_SESSION['uid']."";

  $cancelUrl1 =  $url1 . "/cancel?type=cancel";


require('razorpay/config.php');
require('razorpay/razorpay-php/Razorpay.php');


// Create the Razorpay Order

use Razorpay\Api\Api;

$api = new Api($keyId, $keySecret);

//
// We create an razorpay order using orders api
// Docs: https://docs.razorpay.com/docs/orders
//
$orderData = [
    'receipt'         => $order_id1,
    'amount'          => $_POST['amount'] * 100, // 2000 rupees in paise
    'currency'        => 'INR',
    'payment_capture' => 1 // auto capture
];

$razorpayOrder = $api->order->create($orderData);

$razorpayOrderId = $razorpayOrder['id'];

$_SESSION['razorpay_order_id'] = $razorpayOrderId;

$displayAmount = $amount = $orderData['amount'];

if ($displayCurrency !== 'INR')
{
    $url = "https://api.fixer.io/latest?symbols=$displayCurrency&base=INR";
    $exchange = json_decode(file_get_contents($url), true);

    $displayAmount = $exchange['rates'][$displayCurrency] * $amount / 100;
}

$checkout = 'automatic';

if (isset($_GET['checkout']) and in_array($_GET['checkout'], ['automatic', 'manual'], true))
{
    $checkout = $_GET['checkout'];
}

$data = [
    "key"               => $keyId,
    "amount"            => $amount,
    "name"              => $_SESSION['flog_username'],
    "description"       => "Test Code". ' : ' .$_POST['test_code'],
    "image"             => "",
    "prefill"           => [
    "name"              => $_SESSION['flog_username'],
    "email"             => $_SESSION['login'],
    "contact"           => "",
    ],
    "notes"             => [
    "address"           => "",
    "merchant_order_id" => "12312321",
    ],
    "theme"             => [
    "color"             => "#F37254"
    ],
    "order_id"          => $razorpayOrderId,
];

if ($displayCurrency !== 'INR')
{
    $data['display_currency']  = $displayCurrency;
    $data['display_amount']    = $displayAmount;
}

$json = json_encode($data);


  ?>  
	  <div class="content main_dash">



    <div class="container">
        


  <!-- <form action="payment.php?total_test=<?=$ftest_code?>" method="post" name="pay_frm" id="pay_frm"> -->

                                

                                <table class="table" style="width: 60%;" >



                                  

                              <tr style="border:none;">

                                    <td class="text-left" style="border:none;">

                                 <h4 style="margin-bottom: 0;margin-top: 0px;"><strong>Test Code : </strong> </h4></td>
                                 <td class="text-left" style="border:none;"><h4 style="margin-bottom: 0;margin-top: 0px;"><?=$_POST['test_code']?></h4></td>

                               </td>

                             </tr>
                             
                             <tr style="border:none;">

                                    <td class="text-left" style="border:none;">

                                 <h4 style="margin-bottom: 0;margin-top: 0px;"><strong>Total : </strong></h4></td>
                                 
                                 <td class="text-left" style="border:none;">

                                 <h4 style="margin-bottom: 0;margin-top: 0px;"> ₹ <?=$_POST['original_amount']?></h4>

                               </td>

                             </tr>

                              <tr style="border:none;">

                                    <td class="text-left" style="border:none;">

                                 <h4 style="margin-bottom: 0;margin-top: 0px;"><strong>Discount Amount : </strong></h4></td>
                                 
                                 <td class="text-left" style="border:none;">

                                 <h4 style="margin-bottom: 0;margin-top: 0px;"> ₹ <?=$_POST['discount']?></h4>

                               </td>

                             </tr>

                             <tr style="border:none;">

                                    <td class="text-left" style="border:none;">

                                 <h4 style="margin-bottom: 0;margin-top: 0px;"><strong>Grant Total : </strong></h4></td>
                                 
                                 <td class="text-left" style="border:none;">

                                 <h4 style="margin-bottom: 0;margin-top: 0px;"> ₹ <?=$_POST['amount']?></h4>

                               </td>

                             </tr>

                              <tr><td></td><td class="text-left" style="border:none;"><?php require("razorpay/checkout/{$checkout}.php"); ?></td></tr>
                             
                              
                         </table>

                           
                  <!-- </fotm> -->


                     






                  </div>

    	</div>

    </div>







<?php

include("includes/dashboard_footer.php");

?>


<style>
    .btn-primary, .razorpay-payment-button{
    background-color: #51cbce!important;
    color: #fff!important;
    border-width: 2px;
    font-weight: 600;
    font-size: .8571em;
    line-height: 1.35em;
    text-transform: uppercase;
    border: none;
    margin: 10px 1px;
    border-radius: 3px;
    padding: 11px 22px;
    cursor: pointer;
    color: #fff;
    transition: all .15s linear;
    }
    .btn-warning {
    background-color: #fbc658!important;
    color: #fff!important;
}
.btn-danger {
    background-color: #ef8157!important;
    color: #fff!important;
}
.btn-success {
    background-color: #6bd098!important;
    color: #fff!important;
}
</style>
                   