<?php
include("includes/dashboard_header.php");
error_reporting(0);
session_start();
?>

<!--inner block start here-->
 <!---main section start--->
    
    <div class="content main_dash">



    <div class="container">
        


         <?php 



       

     if($_POST['total_test']!="" && $_POST['total_test1']=="") {

         

      for($i=0;$i<count($_POST['total_test']);$i++) {



    $price_sql="SELECT * FROM test_list WHERE test_code='".$_POST['total_test'][$i]."' AND status='1' ";

    $price_query=mysqli_query($con,$price_sql);

    $price_rs=mysqli_fetch_array($price_query);

    $total_price[]=$price_rs['price'];





                                 }

                 

                 $ftotal_price=array_sum($total_price);

                 $ftest_code=implode(',', $_POST['total_test']);

                 

                 

     } else if($_POST['total_test1']!="" && $_POST['total_test']=="") {

         

      for($i=0;$i<count($_POST['total_test1']);$i++) {



                                   $price_sql="SELECT * FROM test_list WHERE test_code='".$_POST['total_test1'][$i]."' AND status='1' ";

    $price_query=mysqli_query($con,$price_sql);

    $price_rs=mysqli_fetch_array($price_query);

    $total_price[]=$price_rs['price'];





                                 }

                 

                 $ftotal_price=array_sum($total_price);

                 $ftest_code=implode(',', $_POST['total_test1']);

                 

                 

     } else if($_GET['total_test']!="") {

     

    $total_test=$_GET['total_test'];

    $price_sql="SELECT * FROM test_list WHERE test_code='".$_GET['total_test']."' AND status='1' ";

    $price_query=mysqli_query($con,$price_sql);

    $price_rs=mysqli_fetch_array($price_query);

    $total_price[]=$price_rs['price'];

    $ftotal_price=array_sum($total_price);

    $ftest_code=$_GET['total_test'];



     } else if($_GET['total_test1']!="") {

     

     $total_test=$_GET['total_test1'];

     $price_sql="SELECT * FROM test_list WHERE test_code='".$_GET['total_test1']."' AND status='1' ";

    $price_query=mysqli_query($con,$price_sql);

    $price_rs=mysqli_fetch_array($price_query);

    $total_price[]=$price_rs['price'];

    $ftotal_price=array_sum($total_price);

    $ftest_code=$_GET['total_test1'];

     

     } else {

        



         for($i=0;$i<count($_POST['total_test']);$i++) {



    $price_sql="SELECT * FROM test_list WHERE test_code='".$_POST['total_test'][$i]."' AND status='1' ";

    $price_query=mysqli_query($con,$price_sql);

    $price_rs=mysqli_fetch_array($price_query);

    $total_price_api[]=$price_rs['price'];





                                 }





      for($i=0;$i<count($_POST['total_test1']);$i++) {



     $price_sql="SELECT * FROM test_list WHERE test_code='".$_POST['total_test1'][$i]."' AND status='1' ";

    $price_query=mysqli_query($con,$price_sql);

    $price_rs=mysqli_fetch_array($price_query);

    $total_price_db[]=$price_rs['price'];



                                 }



                                

                                $ftotal_price=array_sum($total_price_api)+array_sum($total_price_db);

                 

                                 $ftest_code1=implode(',', $_POST['total_test']);

                                 $ftest_code2=implode(',', $_POST['total_test1']);

                                 $ftest_code=$ftest_code1. ',' .$ftest_code2;





     }                              

   ?>


  <form action="payment.php" method="post" name="pay_frm" id="pay_frm">

                                

                                <table class="table" style="width: 60%;" >



                                  

                              <tr style="border:none;">

                                    <td class="text-left" style="border:none;">

                                 <h4 style="margin-bottom: 0;margin-top: 0px;"><strong>Test Code : </strong> </h4></td>
                                 <td class="text-left" style="border:none;"><h4 style="margin-bottom: 0;margin-top: 0px;"><?=$ftest_code?></h4></td>

                               </td>

                             </tr>
                             
                             <tr style="border:none;">

                                    <td class="text-left" style="border:none;">

                                 <h4 style="margin-bottom: 0;margin-top: 0px;"><strong>Total Amount : </strong></h4></td>
                                 
                                 <td class="text-left" style="border:none;">

                                 <h4 style="margin-bottom: 0;margin-top: 0px;"> ₹ <?=$ftotal_price?></h4>

                               </td>

                             </tr>
                             
                              <tr style="border:none;">

                                    <td class="text-left" style="border:none;">

                                 <h4 style="margin-bottom: 0;margin-top: 0px;"><strong>Discount Code  :</strong></h4> </td>
                                 <td class="text-left">
                                     <input style="height: 43px;font-size: 16px;" type="text" class="form-control" name="discount_code" id="discount_code"></td>
                                 
                                 <td class="text-left">
                                     <input type="button" id="apply_discount_code_btn" value="Apply" class="btn btn-success" onclick="apply_discount_code()">

                               </td>

                             </tr>

                         </table>


                              <div id="result">


                      </div>





                            <table class="table" style="width: 60%;" >

                             <tr id="receiverTable_0">

            


            <td style="border:none;">

              <input type="hidden"  name="original_amount" id="original_amount" value="<?=$ftotal_price;?>" class="smallfield">

              <input type="hidden"  name="amount" id="amount" value="<?=$ftotal_price;?>" class="smallfield">

              <input type="hidden"  name="test_code" id="test_code" value="<?=$ftest_code?>" class="smallfield">

              <input type="hidden"  name="discount" id="discount" value="0" class="smallfield">

            </td>

          

          </tr>

<!--            <tr><td></td><td class="text-left">
            <?php //require("razorpay/checkout/{$checkout}.php"); ?>
              
            </td></tr>
 -->
                                    

            

                                <tr><td><input type="submit" class="btn btn-primary" name="send_link" id="send_link" value="Continue"></td></tr>

                              

                      </table>
                  </form>


                     






                  </div>

      </div>

    </div>







<?php

include("includes/dashboard_footer.php");

?>

<script type="text/javascript">

function apply_discount_code() {

  var discount_code=document.getElementById('discount_code').value;
  var discount_amount=document.getElementById('amount').value;

 if(discount_code=="") {
  alert('Enter discount code.');
 } else {
  $.ajax({
            type: "POST",
            url: 'check_discount_code.php',
            data: 'discount_code='+discount_code+'&discount_amount='+discount_amount,

            beforeSend: function(){
    // Show image container
     $('#result').html('<img src="images/loading.gif" width="50">');
   },
           
            success: function(response)
            {
              if(response=="error") {
                alert('Invalid discount code.');
                $("#result").html(''); 
              } else {
              var res=response.split(",");
              var discount="";
              discount="<table class='table' style='width: 35%;'><tr><td class='text-left' style='border:none;'><h4 'style='margin-bottom: 0;margin-top: 0px;'><strong>Discount : </strong></h4></td> <td class='text-left' style='border:none;'><h4 style='margin-bottom: 0;margin-top: 0px;'> ₹ "+res[0]+"</h4></td></tr> <td class='text-left' style='border:none;'><h4 style='margin-bottom: 0;margin-top: 0px;'><strong> Grand Total : </strong></h4></td> <td class='text-left' style='border:none;'><h4 style='margin-bottom: 0;margin-top: 0px;'> ₹ "+res[1]+" </h4> </td></tr></table>";

               document.getElementById('discount').value=res[0];
               document.getElementById('amount').value=res[1];
               $("#apply_discount_code_btn").attr("disabled",true);
               $("#result").html(discount);            
            
           }
       }
       }); 
       } 
}
   



</script>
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
                   