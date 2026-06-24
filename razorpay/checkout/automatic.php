<!--  The entire list of Checkout fields is available at
 https://docs.razorpay.com/docs/checkout-form#checkout-fields -->
<?php
  $serverName1 = $_SERVER['SERVER_NAME'];
  $serverPort1 = $_SERVER['SERVER_PORT'];
  $url1 = dirname('http://' . $serverName1 . '' . $_SERVER['REQUEST_URI']);
  $returnUrl1 = $url1 . "/success.php?type=success&order_id=".$_SESSION['razorpay_order_id']."&testcode=".$_POST['test_code']."&price=".$_POST['amount']."&uid=".$_SESSION['uid']."";
  $cancelUrl1 =  $url1 . "/cancel.php?type=cancel";

  ?>

<form action="<?=$returnUrl1?>" method="POST">
  <script
    src="https://checkout.razorpay.com/v1/checkout.js"
    data-key="<?php echo $data['key']?>"
    data-amount="<?php echo $data['amount']?>"
    data-currency="INR"
    data-name="<?php echo $data['name']?>"
    data-image="<?php echo $data['image']?>"
    data-description="<?php echo $data['description']?>"
    data-prefill.name="<?php echo $data['prefill']['name']?>"
    data-prefill.email="<?php echo $data['prefill']['email']?>"
    data-prefill.contact="<?php echo $data['prefill']['contact']?>"
    data-notes.shopping_order_id="3456"
    data-order_id="<?php echo $data['order_id']?>"
    <?php if ($displayCurrency !== 'INR') { ?> data-display_amount="<?php echo $data['display_amount']?>" <?php } ?>
    <?php if ($displayCurrency !== 'INR') { ?> data-display_currency="<?php echo $data['display_currency']?>" <?php } ?>
  >
  </script>
  <!-- Any extra fields to be submitted with the form but not sent to Razorpay -->
  <input type="hidden" name="shopping_order_id" value="3456">
</form>
