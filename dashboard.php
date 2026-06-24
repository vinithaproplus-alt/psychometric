<?php
include("includes/dashboard_header.php");
error_reporting(0);
?>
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

 for($i=0;$i<count($data['message']);$i++){

    $total_test_list_sql="SELECT * FROM test_list WHERE test_code='".$data['message'][$i]['test_code']."' AND status='1' ";
    $total_test_list_query=mysqli_query($con,$total_test_list_sql);
    $total_test_list_rows[]=mysqli_num_rows($total_test_list_query);
    
 }
  
 $total_test_list_sql1="SELECT * FROM test_list WHERE (test_code='AP' or test_code='IP' or test_code='KLS' or test_code='HM' or test_code='MII' or test_code='VAK-ADULT' or test_code='VAK' or test_code='CD' or test_code='CO' or test_code='IN' or test_code='EGO' or test_code='LP' or test_code='INJ' or test_code='DR') AND status='1' ";
$total_test_list_query1=mysqli_query($con,$total_test_list_sql1);
$total_test_list_rows1=mysqli_num_rows($total_test_list_query1);
         
?>
	
	  <!---main section start--->
	  
	  <div class="content main_dash">

		
		<!---job categories--->
		
        <div class="row cat_list">
          <div class="col-lg-7 col-sm-6">
            <div class="card">
              <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img class="d-block w-100" src="images/banne_r.png" alt="First slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="images/banne_r.png" alt="Second slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="images/banne_r.png" alt="Third slide">
    </div>
  </div>
  <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>

            </div>
          </div>
		  
		  
          <div class="col-lg-5 col-sm-6 in_box">
            <div class="card">
              <div class="row">
                <div class="col-lg-12">
                  <a href="available_test">
                      
                      <div class="avilable_test">
                      
                    <div class="image">
                      <img src="images/notepad.png">
                    </div>
                    <div class="heading">
                      <span><?php echo array_sum($total_test_list_rows)+$total_test_list_rows1; 
            //echo $total_user_rows; ?></span>
                      <h3>Available Test</h3>
                      
                    </div>
                    
                    
                  </div></a>
                </div>
                
              </div>

            </div>
            
             <?php
    $total_test_user_ordered_sql="SELECT * FROM order_details WHERE user_id='".$_SESSION['uid']."' ";
    $total_test_user_ordered_query=mysqli_query($con,$total_test_user_ordered_sql);
    $total_test_user_ordered_rows=mysqli_num_rows($total_test_user_ordered_query);
?>

                          <div class="scard">
              <div class="row">
                <div class="col-lg-6">
                  <div class="card">
                     <div class="avilable_test">
                    <div class="image">
                      <img src="images/eye.png">
                    </div>
                    <div class="heading">
                      <span><?=$total_test_user_ordered_rows;?></span>
                      <h3>Ordered tests</h3>
                      
                    </div>
                    
                  </div>
                    
                  </div>
                  
                </div>
                
                <?php
    $total_link_user_generated_sql="SELECT * FROM test_link WHERE user_id='".$_SESSION['uid']."' ";
    $total_link_user_generated_query=mysqli_query($con,$total_link_user_generated_sql);
    $total_link_user_generated_rows=mysqli_num_rows($total_link_user_generated_query);
?>

                <div class="col-lg-6">
                  <div class="card">
                     <div class="avilable_test">
                    <div class="image">
                      <img src="images/generate.png">
                    </div>
                    <div class="heading">
                      <span><?=$total_link_user_generated_rows?></span>
                      <h3>Links generated</h3>
                      
                    </div>
                    
                  </div>
                  </div>
                  
                </div>
                
              </div>
              </div>

          </div>
         
        </div>
		
		<!---job categories end--->


    <div class="container">

      <div class="Availab_le">
        <h3>Generated Links</h3>
      </div>
   <?php 

  if($total_link_user_generated_rows>0) { ?>  
  <table class="table table-striped">
    <thead>
      <tr>
       <th>S.no</th>
       <th>Test Code</th>
       <th>Test Link</th>                                   
       <th>Date</th>                                 
      <th>Status</th> 
      </tr>
    </thead>
    <tbody>
      
   <?php
                                  $sno=1; 
                                
                                while($total_link_user_generated_rs=mysqli_fetch_array($total_link_user_generated_query)) { ?>
                                <tr>
                                  <td class="text-center"><?=$sno;?></td>
                                  <td class="text-center"><?=$total_link_user_generated_rs['test_code'];?></td>
                                  <td class="text-left"><a href="<?=$total_link_user_generated_rs['test_link']?>" target="_blank"><?=substr($total_link_user_generated_rs['test_link'],0,100);?></a></td>                               
                                  <td class="text-center"><?=$total_link_user_generated_rs['date'];?></td>                         
                                  <td class="text-center">

                                    <?php 
                                    if($total_link_user_generated_rs['test_code']=="CP1") {

$total_question_sql = "SELECT id,question FROM pref_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

}
 if($total_link_user_generated_rs['test_code']=="CD") {
$total_question_sql = "SELECT id,question FROM carrer_drivers_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query); 
} 
if($total_link_user_generated_rs['test_code']=="CO") { 
$total_question_sql = "SELECT id,question FROM orientation_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query); 
} 
if($total_link_user_generated_rs['test_code']=="AP") { 
$total_question_sql = "SELECT id,question FROM acquired_personality WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query); 
} 
if($total_link_user_generated_rs['test_code']=="IP") { 
$total_question_sql = "SELECT id,question FROM inherent_personality_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query); 
} 
if($total_link_user_generated_rs['test_code']=="IN") { 
$total_question_sql = "SELECT id,question FROM interpersonal_needs_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query); 
}
if($total_link_user_generated_rs['test_code']=="EGO") { 
$total_question_sql = "SELECT id,question FROM egogram_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($total_link_user_generated_rs['test_code']=="LP") { 
$total_question_sql = "SELECT id,question FROM life_position_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($total_link_user_generated_rs['test_code']=="INJ") { 
$total_question_sql = "SELECT id,question FROM injunctions_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($total_link_user_generated_rs['test_code']=="DR") { 
$total_question_sql = "SELECT id,question FROM drivers_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($total_link_user_generated_rs['test_code']=="KLS") { 
$total_question_sql = "SELECT id,question FROM kolb_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($total_link_user_generated_rs['test_code']=="HM") { 
$total_question_sql = "SELECT id,question FROM honey_mumford_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($total_link_user_generated_rs['test_code']=="MII") { 
$total_question_sql = "SELECT id,question FROM multiple_intelligence_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($total_link_user_generated_rs['test_code']=="VAK-ADULT") { 
$total_question_sql = "SELECT id,question FROM vak_adult_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}
if($total_link_user_generated_rs['test_code']=="VAK") { 
$total_question_sql = "SELECT id,question FROM vak_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
}

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='".$total_link_user_generated_rs['test_code']."' AND user_id='".$_SESSION['uid']."'  ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query); 
$check_test_rs=mysqli_fetch_array($check_test_query); 

if($total_link_user_generated_rs['test_code']=="CP1" || $total_link_user_generated_rs['test_code']=="CD" || $total_link_user_generated_rs['test_code']=="CO" || $total_link_user_generated_rs['test_code']=="AP" || $total_link_user_generated_rs['test_code']=="IP" || $total_link_user_generated_rs['test_code']=="IN" || $total_link_user_generated_rs['test_code']=="EGO" || $total_link_user_generated_rs['test_code']=="LP" || $total_link_user_generated_rs['test_code']=="INJ" || $total_link_user_generated_rs['test_code']=="DR" || $total_link_user_generated_rs['test_code']=="KLS" || $total_link_user_generated_rs['test_code']=="HM" || $total_link_user_generated_rs['test_code']=="MII" || $total_link_user_generated_rs['test_code']=="VAK-ADULT" || $total_link_user_generated_rs['test_code']=="VAK") { 


 if($check_test_row==$total_question_row && $check_test_row>0) { echo "<span class='label label-success'>Completed</span>"; 
                                }  else { echo "<span class='label label-danger'>Not Completed</span>"; }
                                } else { 

                                 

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
"secretCode=F3M4ZN8MUQGJ0LNUS2YG&inviteCode=".$total_link_user_generated_rs['invite_code']."",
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


if($api_data_res['response']=="TEST_COMPLETED") { echo "<span class='label label-success'>Completed</span>";  } else { echo "<span class='label label-danger'>".$api_data_res['response']."</span>";  }

 }

 



                                    ?>
                                      
                                   </td>
                                  
                              </tr>
                              <?php $sno++; } ?>

                              </tbody>
                      </table>
                      <?php } else { ?>

                         <table class="table table-striped">                         
                                <tr><td style="text-align: center;"><br><strong>No links generated</strong></td>
                                </tr>
                              </table>

                              <?php } ?>
</div>
		

	 
  </div>


  

 <?php
include("includes/dashboard_footer.php");
?>