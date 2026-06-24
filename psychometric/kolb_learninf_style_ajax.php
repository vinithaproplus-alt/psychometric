<?php
include("includes/db.php");
session_start();


if($_GET['type']=="kls") {

  $record_id=$_GET['record_id']; 


  if($_POST['apex1_'.$record_id]!="") {

   $exist_sql="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='KLS' AND qid='".$record_id."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $exist_rs=mysqli_fetch_array($exist_query);
    $row=mysqli_num_rows($exist_query);

 if($row==0) {
    $sql="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','KLS','".$record_id."','".$_POST['apex1_'.$record_id]."','0')"; 
    $query=mysqli_query($con,$sql);
} else {
  $update_sql=mysqli_query($con,"UPDATE test_score_pref SET score='".$_POST['apex1_'.$record_id]."' WHERE id=".$exist_rs['id']);
}
}



if($_POST['apex2_'.$record_id]!="") {

  $o_record_id=$record_id+1;

    $exist_sql="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='KLS' AND qid='".$o_record_id."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $exist_rs=mysqli_fetch_array($exist_query);
    $row=mysqli_num_rows($exist_query);

 if($row==0) {
    $sql="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','KLS','".$o_record_id."','".$_POST['apex2_'.$record_id]."','0')"; 
    $query=mysqli_query($con,$sql);
} else {
  $update_sql=mysqli_query($con,"UPDATE test_score_pref SET score='".$_POST['apex2_'.$record_id]."' WHERE id=".$exist_rs['id']);
}
}


if($_POST['apex3_'.$record_id]!="") {

  $o_record_id1=$record_id+2;

    $exist_sql="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='KLS' AND qid='".$o_record_id1."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $exist_rs=mysqli_fetch_array($exist_query);
    $row=mysqli_num_rows($exist_query);

 if($row==0) {
    $sql="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','KLS','".$o_record_id1."','".$_POST['apex3_'.$record_id]."','0')"; 
    $query=mysqli_query($con,$sql);
} else {
  $update_sql=mysqli_query($con,"UPDATE test_score_pref SET score='".$_POST['apex3_'.$record_id]."' WHERE id=".$exist_rs['id']);
}
}



if($_POST['apex4_'.$record_id]!="") {

  $o_record_id2=$record_id+3;

    $exist_sql="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='KLS' AND qid='".$o_record_id2."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $exist_rs=mysqli_fetch_array($exist_query);
    $row=mysqli_num_rows($exist_query);

 if($row==0) {
     $sql="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','KLS','".$o_record_id2."','".$_POST['apex4_'.$record_id]."','0')"; 
    $query=mysqli_query($con,$sql);
} else {
  $update_sql=mysqli_query($con,"UPDATE test_score_pref SET score='".$_POST['apex4_'.$record_id]."' WHERE id=".$exist_rs['id']);
}
}

 //$o_record_id++;

$total_question_sql = "SELECT id,question,st_id FROM kolb_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='KLS' AND user_id='".$_SESSION['uid']."'  ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);


 if($check_test_row== $total_question_row) {

 $sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='test_complete' AND test_code='KLS' AND user_id='".$_SESSION['uid']."' ";
  $sms_exist_query=mysqli_query($con,$sms_exist_sql);
  $sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {

$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2' ";
$sms_settings_query=mysqli_query($con,$sms_settings_sql);
while($sms_settings_rs=mysqli_fetch_array($sms_settings_query)) { 
if($sms_settings_rs['test_complete']==1) { 
  $mobile_number=$sms_settings_rs['test_complete_no'];
  $sms_text="".ucfirst($_SESSION['flog_username'])." completed the test Kolb Learning Style : ";
  $sms_text.=$site_url. '/kolb_learninf_style?' .$ucode;
  $message=$sms_text;
    send_sms($mobile_number,$message);

     $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', 'test_complete', '".$message."', 'KLS', '".date('Y-m-d')."', '1')");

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
          $question_sql = "SELECT id,question,st_id FROM kolb_questions WHERE st_id IN(1,2,3,4) AND status='1'  LIMIT 0,4";

    } else {

      $o_record_id_add=$record_id+3;

      $question_sql = "SELECT id,question,st_id FROM kolb_questions WHERE st_id IN(1,2,3,4)  AND status='1' LIMIT ".$o_record_id_add.",4  ";
  }

    $question_query = mysqli_query($con,$question_sql);
    //$question_rs = mysqli_fetch_array($question_query); ?>

    <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title">Statement <?php if($check_test_row==0) { echo "1"; } else { echo ($check_test_row/4)+1; }  ?> of <?php echo $total_question_row/4; ?></h3>
              </div> 
              <div class="panel-body">


     <form method="post" name="kolb_learninf_style_frm" id="kolb_learninf_style_frm">
      <div class="table-responsive">
                 <table class="table table-hover border-top-none">

    

            <?php
            
            while($question_rs=mysqli_fetch_array($question_query)) {

            //echo $sno;
               

                if($question_rs['st_id']=='1') {

                    $idv=$question_rs['id']+1; ?>
                <tr>

                    <td><?=$question_rs['question']?></td>
                    <td> 
                    <input type="text" name="apex1_<?=$question_rs['id']?>" id="apex1_<?=$question_rs['id']?>" required onblur="return calculate_score_ext('apex1_<?=$question_rs['id']?>','apex2_<?=$question_rs['id']?>','apex3_<?=$question_rs['id']?>','apex4_<?=$question_rs['id']?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                                 
                    </td>
                    
                       
<?php } ?>




<?php if($question_rs['st_id']=='2') {

$idv1=$question_rs['id']-1;
 ?>
               
                    <td><?=$question_rs['question']?></td>
                    <td> 

                    <input type="text" name="apex2_<?=$idv1?>" id="apex2_<?=$idv1?>" required onblur="return calculate_score_ext('apex2_<?=$idv1?>','apex1_<?=$idv1?>','apex3_<?=$idv1?>','apex4_<?=$idv1?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                    
                    
                    </td>
                    


                       
<?php } ?>



<?php if($question_rs['st_id']=='3') {

$idv2=$question_rs['id']-2;
 ?>
                
                    <td><?=$question_rs['question']?></td>
                    <td>               
                        <input type="text" name="apex3_<?=$idv1?>" id="apex3_<?=$idv1?>" required onblur="return calculate_score_ext('apex3_<?=$idv2?>','apex1_<?=$idv2?>','apex2_<?=$idv2?>','apex4_<?=$idv2?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                    
                    </td>
                    

              
<?php } ?>


<?php if($question_rs['st_id']=='4') {

$idv3=$question_rs['id']-3;
 ?>
               
                    <td><?=$question_rs['question']?></td>
                    <td> 

                    <input type="text" name="apex4_<?=$idv1?>" id="apex4_<?=$idv1?>" required onblur="return calculate_score_ext('apex4_<?=$idv3?>','apex1_<?=$idv3?>','apex2_<?=$idv3?>','apex3_<?=$idv3?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                    

                    </td>
                    </tr>



                       
<?php } ?>





<?php $sno++; } 

if($check_test_row==0) { 
          $question_sql = "SELECT id,question,st_id FROM kolb_questions WHERE st_id IN(1,2,3,4) AND status='1' LIMIT 0,4";

    } else {
      $rqid=$check_test_row+1;
      $rqid1=$check_test_row-1;
      $question_sql = "SELECT id,question,st_id FROM kolb_questions WHERE st_id IN(1,2,3,4) AND status='1' LIMIT ".$check_test_row.",4 ";
    }

 $question_query = mysqli_query($con,$question_sql);
 $single_question_rs=mysqli_fetch_array($question_query);


 ?>

 </table>
</div>

 <div class="submit-btn-div">

<input type="hidden" class="btn" name="uniquecode" id="uniquecode" value="<?=$ucode?>">
<input type="button" class="btn btn-primary" name="kolb_question" id="kolb_question" value="Submit" onclick="submit_question('<?=$idv1?>')">
</div>


<div class="back-btn-div">
          <?php if($single_question_rs['id']!=1) { ?>
<input type="button" class="btn btn-warning" name="uniquecode" id="uniquecode" value="Back" onclick="back_question('<?=$check_test_row?>')">
<?php } ?>
</div>

  


</form>

</div>
</div>

<?php } } ?>


<?php if($_GET['type']=="back") {

$record_id=$_GET['record_id']; 

$total_question_sql = "SELECT id,question,st_id FROM kolb_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='KLS' AND user_id='".$_SESSION['uid']."'  ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);


 if($check_test_row== $total_question_row) {

 $sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='test_complete' AND test_code='KLS' AND user_id='".$_SESSION['uid']."' ";
  $sms_exist_query=mysqli_query($con,$sms_exist_sql);
  $sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {

$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2' ";
$sms_settings_query=mysqli_query($con,$sms_settings_sql);
while($sms_settings_rs=mysqli_fetch_array($sms_settings_query)) { 
if($sms_settings_rs['test_complete']==1) { 
  $mobile_number=$sms_settings_rs['test_complete_no'];
  $sms_text="".ucfirst($_SESSION['flog_username'])." completed the test Acquired Personality : ";
  $sms_text.=$site_url. '/kolb_learninf_style?' .$ucode;
  $message=$sms_text;
    send_sms($mobile_number,$message);

     $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', 'test_complete', '".$message."', 'KLS', '".date('Y-m-d')."', '1')");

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
          $question_sql = "SELECT id,question,st_id FROM kolb_questions WHERE st_id IN(1,2,3,4) AND status='1'  LIMIT 0,4";

    } else {

      $o_record_id_add=$record_id-4;

      $question_sql = "SELECT id,question,st_id FROM kolb_questions WHERE st_id IN(1,2,3,4)  AND status='1' LIMIT ".$o_record_id_add.",4  ";
  }

$question_query = mysqli_query($con,$question_sql);
    //$question_rs = mysqli_fetch_array($question_query);

$check_test_score_sql="SELECT * FROM test_score_pref WHERE test_id='KLS' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id-3)."' ";
$check_test_score_query=mysqli_query($con,$check_test_score_sql);
$check_test_score_rs=mysqli_fetch_array($check_test_score_query);


$check_test_score_sql1="SELECT * FROM test_score_pref WHERE test_id='KLS' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id-2)."' ";
$check_test_score_query1=mysqli_query($con,$check_test_score_sql1);
$check_test_score_rs1=mysqli_fetch_array($check_test_score_query1);

$check_test_score_sql2="SELECT * FROM test_score_pref WHERE test_id='KLS' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id-1)."' ";
$check_test_score_query2=mysqli_query($con,$check_test_score_sql2);
$check_test_score_rs2=mysqli_fetch_array($check_test_score_query2);

$check_test_score_sql3="SELECT * FROM test_score_pref WHERE test_id='KLS' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id)."' ";
$check_test_score_query3=mysqli_query($con,$check_test_score_sql3);
$check_test_score_rs3=mysqli_fetch_array($check_test_score_query3);
 ?>

    <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title">Statement <?php if($check_test_row==0) { echo "1"; } else { echo ($record_id/4); }  ?> of <?php echo $total_question_row/4; ?></h3>
              </div> 
              <div class="panel-body">


     <form method="post" name="kolb_learninf_style_frm" id="kolb_learninf_style_frm">
      <div class="table-responsive">
                <table class="table table-hover border-top-none">

                   
            <?php
            
            while($question_rs=mysqli_fetch_array($question_query)) {

            //echo $sno;
               

                if($question_rs['st_id']=='1') {

                    $idv=$question_rs['id']+1; ?>
                <tr>
                    <td><?=$question_rs['question']?></td>
                    <td> 
                    <input type="text" name="apex1_<?=$question_rs['id']?>" id="apex1_<?=$question_rs['id']?>" required onblur="return calculate_score_ext('apex1_<?=$question_rs['id']?>','apex2_<?=$question_rs['id']?>','apex3_<?=$question_rs['id']?>','apex4_<?=$question_rs['id']?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"  value="<?=$check_test_score_rs['score']?>" > 

                               
                    </td>
                    
                       
<?php } ?>




<?php if($question_rs['st_id']=='2') {

$idv1=$question_rs['id']-1;
 ?>
               
                    <td><?=$question_rs['question']?></td>
                    <td> 

                    <input type="text" name="apex2_<?=$idv1?>" id="apex2_<?=$idv1?>" required onblur="return calculate_score_ext('apex2_<?=$idv1?>','apex1_<?=$idv1?>','apex3_<?=$idv1?>','apex4_<?=$idv1?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"  value="<?=$check_test_score_rs1['score']?>" > 

                   
                    
                    </td>
                    


                       
<?php } ?>



<?php if($question_rs['st_id']=='3') {

$idv2=$question_rs['id']-2;
 ?>
               
                    <td><?=$question_rs['question']?></td>
                    <td>               
                        <input type="text" name="apex3_<?=$idv1?>" id="apex3_<?=$idv1?>" required onblur="return calculate_score_ext('apex3_<?=$idv2?>','apex1_<?=$idv2?>','apex2_<?=$idv2?>','apex4_<?=$idv2?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box" value="<?=$check_test_score_rs2['score']?>"> 

                   
                    </td>
                   

              
<?php } ?>


<?php if($question_rs['st_id']=='4') {

$idv3=$question_rs['id']-3;
 ?>
               
                    <td><?=$question_rs['question']?></td>
                    <td> 

                    <input type="text" name="apex4_<?=$idv1?>" id="apex4_<?=$idv1?>" required onblur="return calculate_score_ext('apex4_<?=$idv3?>','apex1_<?=$idv3?>','apex2_<?=$idv3?>','apex3_<?=$idv3?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box" value="<?=$check_test_score_rs3['score']?>" > 

                   

                    </td>
                    </tr>



                       
<?php } ?>





<?php $sno++; } 

if($check_test_row==0) { 
          $question_sql = "SELECT id,question,st_id FROM kolb_questions WHERE st_id IN(1,2,3,4) AND status='1' LIMIT 0,4";

    } else {
      $fo_record_id1=$record_id-4;

      $question_sql = "SELECT id,question,st_id FROM kolb_questions WHERE st_id IN(1,2,3,4) AND status='1' LIMIT ".$fo_record_id1.",4 ";
    }

 $question_query = mysqli_query($con,$question_sql);
 $single_question_rs=mysqli_fetch_array($question_query);


 ?>

 </table>
</div>

   <div class="submit-btn-div">

<input type="hidden" class="btn" name="uniquecode" id="uniquecode" value="<?=$ucode?>">
<input type="button" class="btn btn-primary" name="kolb_question" id="kolb_question" value="Submit" onclick="submit_question('<?=$single_question_rs['id']?>')">
</div>

<div class="back-btn-div">
          <?php if($single_question_rs['id']!=1) { ?>
<input type="button" class="btn btn-warning" name="uniquecode" id="uniquecode" value="Back" onclick="back_question('<?=($fo_record_id1)?>')">
<?php } ?>
</div>




</form>

</div>
</div>

<?php } } ?>
