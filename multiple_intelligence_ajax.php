<?php
include("includes/db.php");
session_start();


if($_GET['type']=="mii") {

  $record_id=$_GET['record_id']; 


  if($_POST['mii1_'.$record_id]=="on") { 
    $mii1=1;
  } else { $mii1=0; }
   if($_POST['mii2_'.$record_id]=="on") {  
    $mii2=1;
  } else { $mii2=0; }

 if($_POST['mii3_'.$record_id]=="on") { 
    $mii3=1;
  } else { $mii3=0; }

  if($_POST['mii4_'.$record_id]=="on") {  
    $mii4=1;
  } else { $mii4=0; }

if($_POST['mii5_'.$record_id]=="on") { 
    $mii5=1;
  } else { $mii5=0; }

if($_POST['mii6_'.$record_id]=="on") { 
    $mii6=1;
  } else { $mii6=0; }

 if($_POST['mii7_'.$record_id]=="on") { 
    $mii7=1;
  } else { $mii7=0; }

  if($_POST['mii8_'.$record_id]=="on") { 
    $mii8=1;
  } else { $mii8=0; }

  if($_POST['mii9_'.$record_id]=="on") { 
    $mii9=1;
  } else { $mii9=0; }

  if($_POST['mii10_'.$record_id]=="on") { 
    $mii10=1;
  } else { $mii10=0; }


//echo $mii1;echo $mii2;echo $mii3;echo $mii4;echo $mii5;echo $mii6;echo $mii7;echo $mii8;echo $mii9;echo $mii10; exit;
   $exist_sql1="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='MII' AND qid='".$record_id."' ";
    $exist_query1=mysqli_query($con,$exist_sql1);
    $exist_rs1=mysqli_fetch_array($exist_query1);
    $row1=mysqli_num_rows($exist_query1);

 if($row1==0) {
    $sql1="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','MII','".$record_id."','".$mii1."','0')"; 
    $query1=mysqli_query($con,$sql1);
} else {

  $update_sql1=mysqli_query($con,"UPDATE test_score_pref SET score='".$mii1."' WHERE id=".$exist_rs1['id']);
}


   $exist_sql2="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='MII' AND qid='".($record_id+1)."' ";
    $exist_query2=mysqli_query($con,$exist_sql2);
    $exist_rs2=mysqli_fetch_array($exist_query2);
    $row2=mysqli_num_rows($exist_query2);


 if($row2==0) {
    $sql2="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','MII','".($record_id+1)."','".$mii2."','0')"; 
    $query2=mysqli_query($con,$sql2);
} else {
  $update_sql2=mysqli_query($con,"UPDATE test_score_pref SET score='".$mii2."' WHERE id=".$exist_rs2['id']);
}

   $exist_sql3="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='MII' AND qid='".($record_id+2)."' ";
    $exist_query3=mysqli_query($con,$exist_sql3);
    $exist_rs3=mysqli_fetch_array($exist_query3);
    $row3=mysqli_num_rows($exist_query3);

 if($row3==0) {
    $sql3="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','MII','".($record_id+2)."','".$mii3."','0')"; 
    $query3=mysqli_query($con,$sql3);
} else {
  $update_sql3=mysqli_query($con,"UPDATE test_score_pref SET score='".$mii3."' WHERE id=".$exist_rs3['id']);
}
  
   $exist_sql4="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='MII' AND qid='".($record_id+3)."' ";
    $exist_query4=mysqli_query($con,$exist_sql4);
    $exist_rs4=mysqli_fetch_array($exist_query4);
    $row4=mysqli_num_rows($exist_query4);

 if($row4==0) {
    $sql4="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','MII','".($record_id+3)."','".$mii4."','0')"; 
    $query4=mysqli_query($con,$sql4);
} else {
  $update_sql4=mysqli_query($con,"UPDATE test_score_pref SET score='".$mii4."' WHERE id=".$exist_rs4['id']);
}

   $exist_sql5="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='MII' AND qid='".($record_id+4)."' ";
    $exist_query5=mysqli_query($con,$exist_sql5);
    $exist_rs5=mysqli_fetch_array($exist_query5);
    $row5=mysqli_num_rows($exist_query5);

 if($row5==0) {
    $sql5="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','MII','".($record_id+4)."','".$mii5."','0')"; 
    $query5=mysqli_query($con,$sql5);
} else {
  $update_sql5=mysqli_query($con,"UPDATE test_score_pref SET score='".$mii5."' WHERE id=".$exist_rs5['id']);
}

   $exist_sql6="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='MII' AND qid='".($record_id+5)."' ";
    $exist_query6=mysqli_query($con,$exist_sql6);
    $exist_rs6=mysqli_fetch_array($exist_query6);
    $row6=mysqli_num_rows($exist_query6);

 if($row6==0) {
    $sql6="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','MII','".($record_id+5)."','".$mii6."','0')"; 
    $query6=mysqli_query($con,$sql6);
} else {
  $update_sql6=mysqli_query($con,"UPDATE test_score_pref SET score='".$mii6."' WHERE id=".$exist_rs6['id']);
}

   $exist_sql7="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='MII' AND qid='".($record_id+6)."' ";
    $exist_query7=mysqli_query($con,$exist_sql7);
    $exist_rs7=mysqli_fetch_array($exist_query7);
    $row7=mysqli_num_rows($exist_query7);

 if($row7==0) {
    $sql7="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','MII','".($record_id+6)."','".$mii7."','0')"; 
    $query7=mysqli_query($con,$sql7);
} else {
  $update_sql7=mysqli_query($con,"UPDATE test_score_pref SET score='".$mii7."' WHERE id=".$exist_rs7['id']);
}

   $exist_sql8="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='MII' AND qid='".($record_id+7)."' ";
    $exist_query8=mysqli_query($con,$exist_sql8);
    $exist_rs8=mysqli_fetch_array($exist_query8);
    $row8=mysqli_num_rows($exist_query8);

 if($row8==0) {
    $sql8="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','MII','".($record_id+7)."','".$mii8."','0')"; 
    $query8=mysqli_query($con,$sql8);
} else {
  $update_sql8=mysqli_query($con,"UPDATE test_score_pref SET score='".$mii8."' WHERE id=".$exist_rs8['id']);
}


   $exist_sql9="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='MII' AND qid='".($record_id+8)."' ";
    $exist_query9=mysqli_query($con,$exist_sql9);
    $exist_rs9=mysqli_fetch_array($exist_query9);
    $row9=mysqli_num_rows($exist_query9);

 if($row9==0) {
    $sql9="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','MII','".($record_id+8)."','".$mii9."','0')"; 
    $query9=mysqli_query($con,$sql9);
} else {
  $update_sql9=mysqli_query($con,"UPDATE test_score_pref SET score='".$mii9."' WHERE id=".$exist_rs9['id']);
}


   $exist_sql10="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='MII' AND qid='".($record_id+9)."' ";
    $exist_query10=mysqli_query($con,$exist_sql10);
    $exist_rs10=mysqli_fetch_array($exist_query10);
    $row10=mysqli_num_rows($exist_query10);

 if($row10==0) {
    $sql10="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','MII','".($record_id+9)."','".$mii10."','0')"; 
    $query10=mysqli_query($con,$sql10);
} else {
  $update_sql10=mysqli_query($con,"UPDATE test_score_pref SET score='".$mii10."' WHERE id=".$exist_rs10['id']);
}

 //$o_record_id++;

$total_question_sql = "SELECT id,question,st_id FROM multiple_intelligence_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='MII' AND user_id='".$_SESSION['uid']."'  ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);


 if($check_test_row== $total_question_row) {

 $sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='test_complete' AND test_code='MII' AND user_id='".$_SESSION['uid']."' ";
  $sms_exist_query=mysqli_query($con,$sms_exist_sql);
  $sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {

$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2' ";
$sms_settings_query=mysqli_query($con,$sms_settings_sql);
while($sms_settings_rs=mysqli_fetch_array($sms_settings_query)) { 
if($sms_settings_rs['test_complete']==1) { 
  $mobile_number=$sms_settings_rs['test_complete_no'];
  $sms_text="".ucfirst($_SESSION['flog_username'])." completed the test Multiple Intelligences Inventory  : ";
  $sms_text.=$site_url. '/multiple_intelligence?' .$ucode;
  $message=$sms_text;
    send_sms($mobile_number,$message);

     $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', 'test_complete', '".$message."', 'MII', '".date('Y-m-d')."', '1')");

  }
}
} 

 ?>

        <div class="portlet-grid panel-success">
             <div class="panel-heading">
                  <h3 class="panel-title">Test Completed</h3>
              </div> 
              <div class="panel-body">
                 You have answered all the questions of this test. Thank you for your time. If you have any questions / feedback regarding this test, please contact us.
              </div>
        </div>

   <?php } else {

  if($check_test_row==0) { 
          $question_sql = "SELECT id,question,st_id FROM multiple_intelligence_questions WHERE st_id IN(1,2,3,4,5,6,7,8,9,10) AND status='1'  LIMIT 0,10";

    } else {

      $o_record_id_add=$record_id+9;

      $question_sql = "SELECT id,question,st_id FROM multiple_intelligence_questions WHERE st_id IN(1,2,3,4,5,6,7,8,9,10)  AND status='1' LIMIT ".$o_record_id_add.",10  ";
  }

    $question_query = mysqli_query($con,$question_sql);
    //$question_rs = mysqli_fetch_array($question_query); ?>

    <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title">Statement <?php if($check_test_row==0) { echo "1"; } else { echo ($check_test_row/10)+1; }  ?> of <?php echo $total_question_row/10; ?></h3>
              </div> 
              <div class="panel-body">


     <form method="post" name="multiple_intelligence_frm" id="multiple_intelligence_frm">
               <ul class = "list-group">

                   

            <?php
            
            while($question_rs=mysqli_fetch_array($question_query)) {


                if($question_rs['st_id']=='1') {

                    $idv=$question_rs['id']+1; ?>
                    
                 <li class = "list-group-item">
         
                   <input type="checkbox" name="mii1_<?=$question_rs['id']?>" id="mii1_<?=$question_rs['id']?>" /> <?=$question_rs['question']?>
                  
                    </li>

                                      
<?php } ?>




<?php if($question_rs['st_id']=='2') {

$idv1=$question_rs['id']-1;
 ?>
               <li class = "list-group-item">
         
                   <input type="checkbox" name="mii2_<?=$idv1?>" id="mii2_<?=$idv1?>" /> <?=$question_rs['question']?>
                  
                    </li>


                       
<?php } ?>



<?php if($question_rs['st_id']=='3') {

$idv2=$question_rs['id']-2;
 ?>
                <li class = "list-group-item">
         
                   <input type="checkbox" name="mii3_<?=$idv2?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>

              
<?php } ?>


<?php if($question_rs['st_id']=='4') {

$idv3=$question_rs['id']-3;
 ?>
                <li class = "list-group-item">
         
                   <input type="checkbox" name="mii4_<?=$idv3?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>
                       
<?php } ?>


<?php if($question_rs['st_id']=='5') {

$idv4=$question_rs['id']-4;
 ?>
               <li class = "list-group-item">
         
                   <input type="checkbox" name="mii5_<?=$idv4?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>

                       
<?php } ?>


<?php if($question_rs['st_id']=='6') {

$idv5=$question_rs['id']-5;
 ?>
                <li class = "list-group-item">
         
                   <input type="checkbox" name="mii6_<?=$idv5?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>

                       
<?php } ?>



<?php if($question_rs['st_id']=='7') {

$idv6=$question_rs['id']-6;
 ?>
                <li class = "list-group-item">
         
                   <input type="checkbox" name="mii7_<?=$idv6?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>
                       
<?php } ?>


<?php if($question_rs['st_id']=='8') {

$idv7=$question_rs['id']-7;
 ?>
               <li class = "list-group-item">
         
                   <input type="checkbox" name="mii8_<?=$idv7?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>

                       
<?php } ?>


<?php if($question_rs['st_id']=='9') {

$idv8=$question_rs['id']-8;
 ?>
                <li class = "list-group-item">
         
                   <input type="checkbox" name="mii9_<?=$idv8?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>

                       
<?php } ?>


<?php if($question_rs['st_id']=='10') {

$idv9=$question_rs['id']-9;
 ?>
               <li class = "list-group-item">
         
                   <input type="checkbox" name="mii10_<?=$idv9?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>
                      
<?php } ?>

<?php $sno++; } 

if($check_test_row==0) { 
          $question_sql = "SELECT id,question,st_id FROM multiple_intelligence_questions WHERE st_id IN(1,2,3,4,5,6,7,8,9,10) AND status='1' LIMIT 0,10";

    } else {
      $rqid=$check_test_row+1;
      $rqid1=$check_test_row-1;
      $question_sql = "SELECT id,question,st_id FROM multiple_intelligence_questions WHERE st_id IN(1,2,3,4,5,6,7,8,9,10) AND status='1' LIMIT ".$check_test_row.",10 ";
    }

 $question_query = mysqli_query($con,$question_sql);
 $single_question_rs=mysqli_fetch_array($question_query);


 ?>

</ul>

 <div class="submit-btn-div">

<input type="hidden" class="btn" name="uniquecode" id="uniquecode" value="<?=$ucode?>">
<input type="button" class="btn btn-primary" name="multiple_intelligence_question" id="multiple_intelligence_question" value="Submit" onclick="submit_question('<?=$idv1?>')">
</div>


<div class="back-btn-div">
          <?php if($single_question_rs['id']!=1) { ?>
<input type="button" class="btn btn-warning" name="back_btn" id="back_btn" value="Back" onclick="back_question('<?=$check_test_row?>')">
<?php } ?>
</div>

  


</form>

</div>
</div>

<?php } } ?>


<?php if($_GET['type']=="back") {

$record_id=$_GET['record_id']; 

$total_question_sql = "SELECT id,question,st_id FROM multiple_intelligence_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='MII' AND user_id='".$_SESSION['uid']."'  ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);


 if($check_test_row== $total_question_row) { ?>

        <div class="portlet-grid panel-success">
             <div class="panel-heading">
                  <h3 class="panel-title">Test Completed</h3>
              </div> 
              <div class="panel-body">
                 You have answered all the questions of this test. Thank you for your time. If you have any questions / feedback regarding this test, please contact us.
              </div>
        </div>

   <?php } else {

  if($check_test_row==0) { 
          $question_sql = "SELECT id,question,st_id FROM multiple_intelligence_questions WHERE st_id IN(1,2,3,4,5,6,7,8,9,10) AND status='1'  LIMIT 0,10";

    } else {

      $o_record_id_add=$record_id-10;

      $question_sql = "SELECT id,question,st_id FROM multiple_intelligence_questions WHERE st_id IN(1,2,3,4,5,6,7,8,9,10)  AND status='1' LIMIT ".$o_record_id_add.",10  ";
  }

$question_query = mysqli_query($con,$question_sql);
    //$question_rs = mysqli_fetch_array($question_query);

$check_test_score_sql="SELECT * FROM test_score_pref WHERE test_id='MII' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id-9)."' ";
$check_test_score_query=mysqli_query($con,$check_test_score_sql);
$check_test_score_rs=mysqli_fetch_array($check_test_score_query);


$check_test_score_sql1="SELECT * FROM test_score_pref WHERE test_id='MII' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id-8)."' ";
$check_test_score_query1=mysqli_query($con,$check_test_score_sql1);
$check_test_score_rs1=mysqli_fetch_array($check_test_score_query1);

$check_test_score_sql2="SELECT * FROM test_score_pref WHERE test_id='MII' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id-7)."' ";
$check_test_score_query2=mysqli_query($con,$check_test_score_sql2);
$check_test_score_rs2=mysqli_fetch_array($check_test_score_query2);

$check_test_score_sql3="SELECT * FROM test_score_pref WHERE test_id='MII' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id-6)."' ";
$check_test_score_query3=mysqli_query($con,$check_test_score_sql3);
$check_test_score_rs3=mysqli_fetch_array($check_test_score_query3);

$check_test_score_sql4="SELECT * FROM test_score_pref WHERE test_id='MII' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id-5)."' ";
$check_test_score_query4=mysqli_query($con,$check_test_score_sql4);
$check_test_score_rs4=mysqli_fetch_array($check_test_score_query4);

$check_test_score_sql5="SELECT * FROM test_score_pref WHERE test_id='MII' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id-4)."' ";
$check_test_score_query5=mysqli_query($con,$check_test_score_sql5);
$check_test_score_rs5=mysqli_fetch_array($check_test_score_query5);

$check_test_score_sql6="SELECT * FROM test_score_pref WHERE test_id='MII' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id-3)."' ";
$check_test_score_query6=mysqli_query($con,$check_test_score_sql6);
$check_test_score_rs6=mysqli_fetch_array($check_test_score_query6);

$check_test_score_sql7="SELECT * FROM test_score_pref WHERE test_id='MII' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id-2)."' ";
$check_test_score_query7=mysqli_query($con,$check_test_score_sql7);
$check_test_score_rs7=mysqli_fetch_array($check_test_score_query7);

$check_test_score_sql8="SELECT * FROM test_score_pref WHERE test_id='MII' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id-1)."' ";
$check_test_score_query8=mysqli_query($con,$check_test_score_sql8);
$check_test_score_rs8=mysqli_fetch_array($check_test_score_query8);

$check_test_score_sql9="SELECT * FROM test_score_pref WHERE test_id='MII' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id)."' ";
$check_test_score_query9=mysqli_query($con,$check_test_score_sql9);
$check_test_score_rs9=mysqli_fetch_array($check_test_score_query9);


 ?>

    <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title">Statement <?php if($check_test_row==0) { echo "1"; } else { echo ($record_id/10); }  ?> of <?php echo $total_question_row/10; ?></h3>
              </div> 
              <div class="panel-body">


     <form method="post" name="multiple_intelligence_frm" id="multiple_intelligence_frm">

      <ul class = "list-group">

                   

            <?php
            
            while($question_rs=mysqli_fetch_array($question_query)) {


                if($question_rs['st_id']=='1') {

                    $idv=$question_rs['id']+1; ?>
                    
                 <li class = "list-group-item">
         
                   <input type="checkbox" <?php if($check_test_score_rs['score']==1) { ?> checked value="on" <?php } ?> name="mii1_<?=$question_rs['id']?>" id="mii1_<?=$question_rs['id']?>" /> <?=$question_rs['question']?>
                  
                    </li>

                                      
<?php } ?>




<?php if($question_rs['st_id']=='2') {

$idv1=$question_rs['id']-1;
 ?>
               <li class = "list-group-item">
         
                   <input type="checkbox" <?php if($check_test_score_rs1['score']==1) { echo "checked"; } ?> name="mii2_<?=$idv1?>" id="mii2_<?=$idv1?>" /> <?=$question_rs['question']?>
                  
                    </li>


                       
<?php } ?>



<?php if($question_rs['st_id']=='3') {

$idv2=$question_rs['id']-2;
 ?>
                <li class = "list-group-item">
         
                   <input type="checkbox" <?php if($check_test_score_rs2['score']==1) { echo "checked"; } ?> name="mii3_<?=$idv2?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>

              
<?php } ?>


<?php if($question_rs['st_id']=='4') {

$idv3=$question_rs['id']-3;
 ?>
                <li class = "list-group-item">
         
                   <input type="checkbox" <?php if($check_test_score_rs3['score']==1) { echo "checked"; } ?> name="mii4_<?=$idv3?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>
                       
<?php } ?>


<?php if($question_rs['st_id']=='5') {

$idv4=$question_rs['id']-4;
 ?>
               <li class = "list-group-item">
         
                   <input type="checkbox" <?php if($check_test_score_rs4['score']==1) { echo "checked"; } ?> name="mii5_<?=$idv4?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>

                       
<?php } ?>


<?php if($question_rs['st_id']=='6') {

$idv5=$question_rs['id']-5;
 ?>
                <li class = "list-group-item">
         
                   <input type="checkbox" <?php if($check_test_score_rs5['score']==1) { echo "checked"; } ?> name="mii6_<?=$idv5?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>

                       
<?php } ?>



<?php if($question_rs['st_id']=='7') {

$idv6=$question_rs['id']-6;
 ?>
                <li class = "list-group-item">
         
                   <input type="checkbox" <?php if($check_test_score_rs6['score']==1) { echo "checked"; } ?> name="mii7_<?=$idv6?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>
                       
<?php } ?>


<?php if($question_rs['st_id']=='8') {

$idv7=$question_rs['id']-7;
 ?>
               <li class = "list-group-item">
         
                   <input type="checkbox" <?php if($check_test_score_rs7['score']==1) { echo "checked"; } ?> name="mii8_<?=$idv7?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>

                       
<?php } ?>


<?php if($question_rs['st_id']=='9') {

$idv8=$question_rs['id']-8;
 ?>
                <li class = "list-group-item">
         
                   <input type="checkbox" <?php if($check_test_score_rs8['score']==1) { echo "checked"; } ?> name="mii9_<?=$idv8?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>

                       
<?php } ?>


<?php if($question_rs['st_id']=='10') {

$idv9=$question_rs['id']-9;
 ?>
               <li class = "list-group-item">
         
                   <input type="checkbox" <?php if($check_test_score_rs9['score']==1) { echo "checked"; } ?> name="mii10_<?=$idv9?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>
                      
<?php } ?>

<?php $sno++; } 

if($check_test_row==0) { 
          $question_sql = "SELECT id,question,st_id FROM multiple_intelligence_questions WHERE st_id IN(1,2,3,4,5,6,7,8,9,10) AND status='1' LIMIT 0,10";

    } else {
       $fo_record_id1=$record_id-10;

      $question_sql = "SELECT id,question,st_id FROM multiple_intelligence_questions WHERE st_id IN(1,2,3,4,5,6,7,8,9,10) AND status='1' LIMIT ".$fo_record_id1.",10 ";
    }

 $question_query = mysqli_query($con,$question_sql);
 $single_question_rs=mysqli_fetch_array($question_query);


 ?>

</ul>
               

 

   <div class="submit-btn-div">

<input type="hidden" class="btn" name="uniquecode" id="uniquecode" value="<?=$ucode?>">
<input type="button" class="btn btn-primary" name="multiple_intelligence_question" id="multiple_intelligence_question" value="Submit" onclick="submit_question('<?=$single_question_rs['id']?>')">
</div>

<div class="back-btn-div">
          <?php if($single_question_rs['id']!=1) { ?>
<input type="button" class="btn btn-warning" name="back_btn" id="back_btn" value="Back" onclick="back_question('<?=($fo_record_id1)?>')">
<?php } ?>
</div>




</form>

</div>
</div>

<?php } } ?>
