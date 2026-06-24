<?php
include("includes/dashboard_header.php");
error_reporting(0);
?>


<!--inner block start here-->


<div class="inner-block">


   <?php if($_GET['msg']=="sent") { ?>
<h3 class="success-msg">Link send to your mail successfully.</h3>

<?php } ?>  


<h3>Available Test</h3>
<!--mainpage chit-chating-->
<?php
$curl = curl_init();
 curl_setopt_array($curl, array(
 CURLOPT_URL => "http://api.onlinepsychometrictest.com/test_list",
 CURLOPT_RETURNTRANSFER => true,
 CURLOPT_ENCODING => "",
 CURLOPT_MAXREDIRS => 10,
 CURLOPT_TIMEOUT => 30,
 CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
 CURLOPT_CUSTOMREQUEST => "POST",
 CURLOPT_POSTFIELDS =>
"secretCode=107b4d42ab435980e40d22bdd1e175a1",
 CURLOPT_HTTPHEADER => array(
 "cache-control: no-cache",
 "content-type: application/x-www-form-urlencoded",
 "postman-token: 6685a8ee-c678-4609-c478-4ed40d25d996"
 ),
));
$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

$data = json_decode($response,true);
       
?>



        <div class="chit-chat-layer1">

  <div class="col-md-12 chit-chat-layer1-left">


               <div class="work-progres">


                            
                            <div class="table-responsive">


                              <form action="bulk_payment" method="post" name="bulk_payment_frm" id="bulk_payment_frm">
                                
                                <table class="table table-hover">
                                  <thead>
                                    <tr>
                                      <th>#</th>
                                     <!-- <th>#</th>-->
                                      <th>Test Name</th>
                                      <th>Test Code</th>                                                                                                          
                                      <th>Report ID</th>
                                      <th>Price(INR)</th>
                                      <th>Action</th>

                                      
                                  </tr>
                              </thead>
                              <tbody>
                                  
   <?php
        $cou=1;
        for($i=0;$i<count($data['message']);$i++){

   $exist_order_sql="SELECT * FROM order_details WHERE user_id='".$_SESSION['uid']."' AND test_code='".$data['message'][$i]['test_code']."' AND status='paid' ";
    $exist_order_query=mysqli_query($con,$exist_order_sql);
    $exist_order_row=mysqli_num_rows($exist_order_query);
    $exist_order_rs=mysqli_fetch_array($exist_order_query);


         ?> 
        
                                <tr>
                                  <td>

                                    <?php if($exist_order_row<=0) { ?>
                                      

                                      <input type="checkbox" name="total_test[]" id="total_test" value="<?=$data['message'][$i]['test_code']?>">
                                    
                                    <?php } ?>
                                  </td>
                                    <!--<td><?php echo $cou; ?></td>-->
                                  <td><?php echo $data['message'][$i]['test_name']; ?></td>
                                  <td><?php echo $data['message'][$i]['test_code']; ?></td>                                 
                                                            
                                  <td>
                                      
                                      <?php for($j=0;$j<count($data['message'][$i]['reports']);$j++){ ?>
                                      <span class="badge badge-info">
                <?php echo $data['message'][$i]['reports'][$j]['id']; ?></span>
                
               <?php $cou++; } ?>
                                      
                            </td>
                            <td>

                              <?php 
    $price_sql="SELECT * FROM test_list WHERE test_code='".$data['message'][$i]['test_code']."' AND status='1' ";
    $price_query=mysqli_query($con,$price_sql);
    $price_rs=mysqli_fetch_array($price_query);

                              ?>

                              <?php echo $price_rs['price']; ?>
                            </td>
                            <td>

                              <?php 
    
    if($exist_order_row>0) {


    if($exist_order_rs['link']=="") {  ?>

      <!--<form action="" method="post" name="generate_frm" id="generate_frm">
        <input type="hidden" name="testcode" id="testcode" value="<?=$data['message'][$i]['test_code']?>">
        <input type="hidden" name="usercode" id="usercode" value="<?=$_SESSION['login']?>">
         </form> -->      
           <input class="btn btn-info" onclick="window.location='user_link?testcode=<?=$data['message'][$i]['test_code']?>'" type="button" name="generate_linksubmit" value="Generate Link" />

   
   <?php } else { ?>



    <script type="text/javascript">

$(window).on('load', function() {
         
    $("#linksubmit<?=$cou?>").click(function(){
         $('#myModal<?=$cou?>').modal('show');
    });

    });

</script>

  

    <div class="modal fade" id="myModal<?=$cou?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                 <h4 class="modal-title" id="myModalLabel">Copy Link</h4>

            </div>
            <div class="modal-body" id="modal-body">
              <a href="<?=$exist_order_rs['link'];?>" target="_blank"><?=$exist_order_rs['link'];?></a>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                
            </div>
        </div>
    </div>
</div>

    <input class="btn btn-warning" type="button" name="linksubmit<?=$cou?>" id="linksubmit<?=$cou?>" value="Show Link" />

   <?php }

    $exist_link_api_sql="SELECT * FROM test_link WHERE user_id='".$_SESSION['uid']."' AND test_code='".$exist_order_rs['test_code']."' AND status='1' ";
    $exist_link_api_query=mysqli_query($con,$exist_link_api_sql);
    $exist_link_api_row=mysqli_num_rows($exist_link_api_query);
    $exist_link_rs_api=mysqli_fetch_array($exist_link_api_query);


   if($exist_link_rs_api['test_code']!="CP1" || $exist_link_rs_api['test_code']!="CD" || $exist_link_rs_api['test_code']!="CO" || $exist_link_rs_api['test_code']!="AP" || $exist_link_rs_api['test_code']!="IP" || $exist_link_rs_api['test_code']!="IN" || $exist_link_rs_api['test_code']!="EGO" || $exist_link_rs_api['test_code']!="LP" || $exist_link_rs_api['test_code']!="INJ" || $exist_link_rs_api['test_code']!="DR" || $exist_link_rs_api['test_code']!="KLS" || $exist_link_rs_api['test_code']!="HM" || $exist_link_rs_api['test_code']!="MII" || $exist_link_rs_api['test_code']!="VAK-ADULT" || $exist_link_rs_api['test_code']!="VAK") { 

   $curl = curl_init();
curl_setopt_array($curl, array(
 CURLOPT_URL => "http://api.onlinepsychometrictest.com/test_status",
 CURLOPT_RETURNTRANSFER => true,
 CURLOPT_ENCODING => "",
 CURLOPT_MAXREDIRS => 10,
 CURLOPT_TIMEOUT => 30,
 CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
 CURLOPT_CUSTOMREQUEST => "POST",
 CURLOPT_POSTFIELDS =>
"secretCode=107b4d42ab435980e40d22bdd1e175a1&inviteCode=".$exist_link_rs_api['invite_code']."",
 CURLOPT_HTTPHEADER => array(
 "cache-control: no-cache",
 "content-type: application/x-www-form-urlencoded",
 "postman-token: 6685a8ee-c678-4609-c478-4ed40d25d996"
 ),
));
$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

$api_data_res = json_decode($response,true);


//print_r($api_data_res);


if($api_data_res['response']=="TEST_COMPLETED") {

if($exist_link_rs_api['test_status']==1) {  ?>

  <input class="btn btn-success report-download" onclick="window.location='insert?testcode=<?=$data['message'][$i]['test_code'];?>&invitecode=<?=$exist_link_rs_api['invite_code'];?>&type=download_report&user_id=<?=$_SESSION[uid];?>&user_name=<?=$_SESSION[login];?>&rid=<?=$data['message'][$i]['reports'][0]['id']?>'" type="button" name="test_completed_api" value="Report" />
<?php } else { ?>

  <input class="btn btn-info" type="button" name="test_completed" value="Waiting For Report" />

<?php } ?>

<?php  } else { $api_data_res['response']; }


 }



} else { 

if($price_rs['price']!=0) {  ?>

          <input class="btn btn-primary" onclick="window.location='bulk_payment?total_test=<?=$data['message'][$i]['test_code']?>'" type="button" name="pay_frm_btn" value="Buy Now" />
          
  <?php  }  if($exist_order_row>0) { if($exist_order_rs['link']=="") {   ?>

          <input class="btn btn-info" onclick="window.location='user_link?testcode=<?=$data['message'][$i]['test_code']?>'" type="button" name="generate_linksubmit" value="Generate Link" />

          <?php }  } } ?>


                            </td>
                              </tr>
                          
                              
                              <?php } ?>
                              
                          

                              <?php

   



    $test_sql="SELECT * FROM test_list WHERE status='1' LIMIT 0,15 ";
    $test_query=mysqli_query($con,$test_sql);

    while($test_rs=mysqli_fetch_array($test_query)) { 

      if($test_rs['test_name']!="") { 

    $exist_order_sql1="SELECT * FROM order_details WHERE user_id='".$_SESSION['uid']."' AND test_code='".$test_rs['test_code']."' AND status='paid' ";
    $exist_order_query1=mysqli_query($con,$exist_order_sql1);
    $exist_order_row1=mysqli_num_rows($exist_order_query1);
    $exist_order_rs1=mysqli_fetch_array($exist_order_query1); ?>
      <tr>
        <td>
          <?php if($exist_order_row1<=0) { ?>
                                      

                 <input type="checkbox" name="total_test1[]" id="total_test1" value="<?=$test_rs['test_code']?>">
                                    
              <?php } ?>


        </td>

        <td><?=$test_rs['test_name']?></td>
        <td><?=$test_rs['test_code']?></td>
        <td><span class="badge badge-info"><?=$test_rs['id']?></span></td>
        <td><?=$test_rs['price']?></td>
        <td>
          <?php
 $check_test_sql="SELECT * FROM test_score_pref WHERE test_id='".$test_rs['test_code']."' AND user_id='".$_SESSION['uid']."'  ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query); 
$check_test_rs=mysqli_fetch_array($check_test_query); 

if($test_rs['test_code']=="CP1") {

$total_question_sql = "SELECT id,question FROM pref_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

}
 if($test_rs['test_code']=="CD") {
$total_question_sql = "SELECT id,question FROM carrer_drivers_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query); 
} 
if($test_rs['test_code']=="CO") { 
  $total_question_sql = "SELECT id,question FROM orientation_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query); 
} 
if($test_rs['test_code']=="AP") { 
$total_question_sql = "SELECT id,question FROM acquired_personality WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query); 
} 
if($test_rs['test_code']=="IP") { 
  $total_question_sql = "SELECT id,question FROM inherent_personality_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query); 
} 
if($test_rs['test_code']=="IN") { 
$total_question_sql = "SELECT id,question FROM interpersonal_needs_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query); 
}
if($test_rs['test_code']=="EGO") { 
$total_question_sql = "SELECT id,question FROM egogram_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($test_rs['test_code']=="LP") { 
$total_question_sql = "SELECT id,question FROM life_position_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($test_rs['test_code']=="INJ") { 
$total_question_sql = "SELECT id,question FROM injunctions_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($test_rs['test_code']=="DR") { 
$total_question_sql = "SELECT id,question FROM drivers_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($test_rs['test_code']=="KLS") { 
$total_question_sql = "SELECT id,question FROM kolb_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($test_rs['test_code']=="HM") { 
$total_question_sql = "SELECT id,question FROM honey_mumford_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($test_rs['test_code']=="MII") { 
$total_question_sql = "SELECT id,question FROM multiple_intelligence_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($test_rs['test_code']=="VAK-ADULT") { 
$total_question_sql = "SELECT id,question FROM vak_adult_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($test_rs['test_code']=="VAK") { 
$total_question_sql = "SELECT id,question FROM vak_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}

    $exist_link_sql="SELECT * FROM test_link WHERE user_id='".$_SESSION['uid']."' AND test_code='".$test_rs['test_code']."' AND status='1' ";
    $exist_link_query=mysqli_query($con,$exist_link_sql);
    $exist_link_row=mysqli_num_rows($exist_link_query);
    $exist_link_rs=mysqli_fetch_array($exist_link_query);

    if($exist_order_row1>0 || $exist_link_row>0) {



    if($exist_link_rs['test_link']=="") {  ?>

        <input class="btn btn-info" onclick="window.location='unique_test_link?uid=<?=$_SESSION['uid']?>&tid=<?=$test_rs['test_code']?>'" type="button" name="generate_linksubmit1" value="Generate Link" />

   
   <?php } else { ?>


          <input class="btn btn-warning" type="button" name="show_unique_link_submit_<?=$test_rs['id']?>" id="show_unique_link_submit_<?=$test_rs['id']?>" value="Show Link" />

            <script type="text/javascript">
         
    $("#show_unique_link_submit_<?=$test_rs['id']?>").click(function(){
         $('#myModal_<?=$test_rs['id']?>').modal('show');
    });

</script>

  

    <div class="modal fade" id="myModal_<?=$test_rs['id']?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                 <h4 class="modal-title" id="myModalLabel">Copy Link</h4>

            </div>
            <div class="modal-body" id="modal-body">
              <a href="<?=$exist_link_rs['test_link'];?>" target="_blank"><?=$exist_link_rs['test_link'];?></a>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                
            </div>
        </div>
    </div>
</div>

        <?php } 
        

        if($exist_link_rs['test_code']=="CP1" || $exist_link_rs['test_code']=="CD" || $exist_link_rs['test_code']=="CO" || $exist_link_rs['test_code']=="AP" || $exist_link_rs['test_code']=="IP" || $exist_link_rs['test_code']=="IN" || $exist_link_rs['test_code']=="EGO" || $exist_link_rs['test_code']=="LP" || $exist_link_rs['test_code']=="INJ" || $exist_link_rs['test_code']=="DR" || $exist_link_rs['test_code']=="KLS" || $exist_link_rs['test_code']=="HM" || $exist_link_rs['test_code']=="MII" || $exist_link_rs['test_code']=="VAK-ADULT" || $exist_link_rs['test_code']=="VAK") {        

        if(($check_test_row==$total_question_row)) { 

          if($check_test_rs['status']==1) { 

          if($exist_link_rs['test_code']=="CP1") { ?>
  <input class="btn btn-purple" onclick="window.location='career_preference_report'" type="button" name="test_completed" value="Report" />
<?php } if($exist_link_rs['test_code']=="CD") { ?>
  <input class="btn btn-purple" onclick="window.location='career_drivers_report'" type="button" name="test_completed" value="Report" />
  <?php } if($exist_link_rs['test_code']=="CO") { ?>
  <input class="btn btn-purple" onclick="window.location='career_orientation_report'" type="button" name="test_completed" value="Report" />
  <?php } if($exist_link_rs['test_code']=="AP") { ?>
  <input class="btn btn-purple" onclick="window.location='acquired_personality_report'" type="button" name="test_completed" value="Report" />
  <?php } if($exist_link_rs['test_code']=="IP") { ?>
  <input class="btn btn-purple" onclick="window.location='inherent_personality_report'" type="button" name="test_completed" value="Report" />
  <?php } if($exist_link_rs['test_code']=="IN") { ?>
  <input class="btn btn-purple" onclick="window.location='interpersonal_needs_report'" type="button" name="test_completed" value="Report" />
  <?php } if($exist_link_rs['test_code']=="EGO") { ?>
  <input class="btn btn-purple" onclick="window.location='egogram_report'" type="button" name="test_completed" value="Report" />
<?php } if($exist_link_rs['test_code']=="LP") { ?>
  <input class="btn btn-purple" onclick="window.location='life_position_report'" type="button" name="test_completed" value="Report" />
<?php } if($exist_link_rs['test_code']=="INJ") { ?>
  <input class="btn btn-purple" onclick="window.location='injunction_report'" type="button" name="test_completed" value="Report" />
<?php } if($exist_link_rs['test_code']=="DR") { ?>
  <input class="btn btn-purple" onclick="window.location='drivers_report'" type="button" name="test_completed" value="Report" />
 <?php } if($exist_link_rs['test_code']=="KLS") { ?>
   <input class="btn btn-purple" onclick="window.location='kolb_learninf_style_report'" type="button" name="test_completed" value="Report" />
 <?php } if($exist_link_rs['test_code']=="HM") { ?>
  <input class="btn btn-purple" onclick="window.location='honey_mumford_report'" type="button" name="test_completed" value="Report" />
 <?php } if($exist_link_rs['test_code']=="MII") { ?>
 <input class="btn btn-purple" onclick="window.location='multiple_intelligence_report'" type="button" name="test_completed" value="Report" />
 <?php } ?>
 <?php if($exist_link_rs['test_code']=="VAK-ADULT") { ?>
 <input class="btn btn-purple" onclick="window.location='vak_adult_report'" type="button" name="test_completed" value="Report" /> 
<?php } if($exist_link_rs['test_code']=="VAK") { ?>
  <input class="btn btn-purple" onclick="window.location='vak_report'" type="button" name="test_completed" value="Report" /> 
<?php }
} else { 

  if($exist_link_rs['test_code']=="CP1") { ?>
  <input class="btn btn-info"  type="button" name="test_completed" value="Waiting For Report" />
<?php } if($exist_link_rs['test_code']=="CD") { ?>
  <input class="btn btn-info" type="button" name="test_completed" value="Waiting For Report" />
  <?php } if($exist_link_rs['test_code']=="CO") { ?>
  <input class="btn btn-info" type="button" name="test_completed" value="Waiting For Report" />
  <?php } if($exist_link_rs['test_code']=="AP") { ?>
  <input class="btn btn-info"  type="button" name="test_completed" value="Waiting For Report" />
  <?php } if($exist_link_rs['test_code']=="IP") { ?>
  <input class="btn btn-info"  type="button" name="test_completed" value="Waiting For Report" />
  <?php } if($exist_link_rs['test_code']=="IN") { ?>
  <input class="btn btn-info" type="button" name="test_completed" value="Waiting For Report" />
  <?php } if($exist_link_rs['test_code']=="EGO") { ?>
  <input class="btn btn-info" type="button" name="test_completed" value="Waiting For Report" />
  <?php }  if($exist_link_rs['test_code']=="LP") {  ?>
  <input class="btn btn-info" type="button" name="test_completed" value="Waiting For Report" />
  <?php } if($exist_link_rs['test_code']=="INJ") {  ?>
  <input class="btn btn-info" type="button" name="test_completed" value="Waiting For Report" />
  <?php } if($exist_link_rs['test_code']=="DR") {  ?>
  <input class="btn btn-info" type="button" name="test_completed" value="Waiting For Report" />
 <?php  } if($exist_link_rs['test_code']=="KLS") {  ?>
  <input class="btn btn-info" type="button" name="test_completed" value="Waiting For Report" />
 <?php  } if($exist_link_rs['test_code']=="HM") {  ?>
  <input class="btn btn-info" type="button" name="test_completed" value="Waiting For Report" />
 <?php  } if($exist_link_rs['test_code']=="MII") {  ?>
  <input class="btn btn-info" type="button" name="test_completed" value="Waiting For Report" />
 <?php  } if($exist_link_rs['test_code']=="VAK-ADULT") {  ?>
  <input class="btn btn-info" type="button" name="test_completed" value="Waiting For Report" />
 <?php  } if($exist_link_rs['test_code']=="VAK") {  ?>
  <input class="btn btn-info" type="button" name="test_completed" value="Waiting For Report" />
 <?php  } 

 } } else { ?> <input class="btn btn-danger" type="button" name="test_completed" value="Not Completed" />
<?php }
} ?>

        </td>
      </tr>

    <?php }  else {  ?>

<input class="btn btn-primary" onclick="window.location='bulk_payment?total_test1=<?=$test_rs['test_code']?>'" type="button" name="pay_frm_btn" value="Buy Now" />
          
    <?php  } ?>


    <?php } } ?>





                              </thead>
                          </table>



              <input class="btn btn-primary" type="submit" name="bulk_pay_frm_btn" value="Buy Now" />


              </form>






          
          
                          


                  </div>
             </div>
      </div>
      
     <div class="clearfix"> </div>


</div>




</div>
<!--inner block end here-->


<?php
include("includes/dashboard_footer.php");
?>



