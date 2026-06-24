<?php
include("includes/dashboard_header.php");
error_reporting(0);
					
	$serverName = $_SERVER['SERVER_NAME'];
	$serverPort = $_SERVER['SERVER_PORT'];
	$url = dirname('https://' . $serverName . ':' . $serverPort . $_SERVER['REQUEST_URI']);
	 $returnUrl = $url . "/success.php?type=success&order_id=$oid";
	  $cancelUrl =  $url . "/cancel.php?type=cancel";
	
?>						
			<form action="payment.php" method="post">
				<table class="params" id="receiverTable">
					
					<tr id="receiverTable_0">
						
						<td>
							<input type="hidden" name="receiverEmail[]" id="receiveremail_0" value="platfo_1255612361_per@gmail.com">
						</td>
						<td>
							<input type="hidden"  name="receiverAmount[]" id="amount_0" value="<?=$_POST[grand_total];?>" class="smallfield">
							<input type="hidden" name="actionType" id="actionType" value="PAY" readonly="readonly"/>
							<input type="hidden" name="returnUrl" id="returnUrl" value="<?php echo $returnUrl;?>" />
							<input type="hidden" name="cancelUrl" id="cancelUrl" value="<?php echo $cancelUrl;?>" />
							<input type="hidden" name="currencyCode" value="USD" />
						</td>
					
					</tr>
				</table>

	
				<div class="submit">
				
				 <?php 
                     if($_SESSION[uid]!=""){ ?>
							
					<input class="confirm-btn order_btn" type="submit" name="submitBtn" value="Continue" />
					
					<?php 
                             } else { ?>
                                <p><img alt="" border="0" src="https://www.paypal.com/en_AU/i/btn/btn_buynow_LG.gif" onClick="login()"></p>
                             <?php 
                             } ?>
							 
				</div>
			</form>