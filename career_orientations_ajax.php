<?php
include("includes/db.php");
session_start();


if($_GET['type']=="co") {

  $record_id=$_GET['record_id']; 

  if($_POST['co1_'.$record_id]!="") {

    $exist_sql="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='CO' AND qid='".$record_id."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $exist_rs=mysqli_fetch_array($exist_query);
    $row=mysqli_num_rows($exist_query);

 if($row==0) {
    $sql="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','CO','".$record_id."','".$_POST['co1_'.$record_id]."','0')"; 
    $query=mysqli_query($con,$sql);
} else {
  $update_sql=mysqli_query($con,"UPDATE test_score_pref SET score='".$_POST['co1_'.$record_id]."' WHERE id=".$exist_rs['id']);
}
}

if($_POST['co2_'.$record_id]!="") {

  $o_record_id=$record_id+1;

    $exist_sql="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='CO' AND qid='".$o_record_id."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $exist_rs=mysqli_fetch_array($exist_query);
    $row=mysqli_num_rows($exist_query);

 if($row==0) {
    $sql="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','CO','".$o_record_id."','".$_POST['co2_'.$record_id]."','0')"; 
    $query=mysqli_query($con,$sql);
} else {
  $update_sql=mysqli_query($con,"UPDATE test_score_pref SET score='".$_POST['co2_'.$record_id]."' WHERE id=".$exist_rs['id']);
}
}



 $o_record_id++;

$total_question_sql = "SELECT id,question,st_id FROM orientation_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='CO' AND user_id='".$_SESSION['uid']."' ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);


 if($check_test_row== $total_question_row) {


 $sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='test_complete' AND test_code='CO' AND user_id='".$_SESSION['uid']."' ";
  $sms_exist_query=mysqli_query($con,$sms_exist_sql);
  $sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {

$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2' ";
$sms_settings_query=mysqli_query($con,$sms_settings_sql);
while($sms_settings_rs=mysqli_fetch_array($sms_settings_query)) { 
if($sms_settings_rs['test_complete']==1) { 
  $mobile_number=$sms_settings_rs['test_complete_no'];
  $sms_text="".ucfirst($_SESSION['flog_username'])." completed the test Carreer Orientation : ";
  $sms_text.=$site_url. '/career_orientation?' .$ucode;
  $message=$sms_text;
    send_sms($mobile_number,$message);

     $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', 'test_complete', '".$message."', 'CO', '".date('Y-m-d')."', '1')");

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
          $question_sql = "SELECT id,question,st_id FROM orientation_questions WHERE st_id IN(1,2) AND status='1'  LIMIT 0,2";

    } else {

      $o_record_id1=$record_id+1;

      $question_sql = "SELECT id,question,st_id FROM orientation_questions WHERE st_id IN(1,2)  AND status='1' LIMIT ".$o_record_id1.",2  ";
  }

    $question_query = mysqli_query($con,$question_sql);
    //$question_rs = mysqli_fetch_array($question_query); ?>

    <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title">Statement <?php if($check_test_row==0) { echo "1"; } else { echo ($check_test_row/2)+1; }  ?> of <?php echo $total_question_row/2; ?></h3>
              </div> 
              <div class="panel-body">


      <form method="post" name="career_orientation_frm" id="career_orientation_frm"> 
                    
      

                        <table class="table table-hover border-top-none question-table" style="width: 50%;">

                          <?php while($question_rs=mysqli_fetch_array($question_query)) { 

                            if($question_rs['st_id']=='1') { 

                    $idv=$question_rs['id']+1;
                     ?>
                <tr>
                    <td><?=$question_rs['question']?></td>
                    <td> 
                    <input type="text" name="co1_<?=$question_rs['id']?>" id="co1_<?=$question_rs['id']?>" required onblur="return calculate_score('co1_<?=$question_rs['id']?>','co2_<?=$question_rs['id']?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="form-control">              
                    </td>
                    </tr>
                       
                 <?php } ?>

                 <?php if($question_rs['st_id']=='2') {

                  $idv1=$question_rs['id']-1;
                ?>
                <tr>
                    <td><?=$question_rs['question']?></td>
                    <td>               
                        <input type="text" name="co2_<?=$idv1?>" id="co2_<?=$idv1?>" required onblur="return calculate_score('co2_<?=$idv1?>','co1_<?=$idv1?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="form-control">
                    </td>
                    </tr>


                       
<?php } ?>



<?php } 

if($check_test_row==0) { 
          $question_sql = "SELECT id,question,st_id FROM orientation_questions WHERE st_id IN(1,2) AND status='1' LIMIT 0,2 ";

    } else {

      $o_record_id1=$record_id+1;
      $question_sql = "SELECT id,question,st_id FROM orientation_questions WHERE st_id IN(1,2)  AND status='1' LIMIT ".$o_record_id1.",2  ";
    }

 $question_query = mysqli_query($con,$question_sql);
 $single_question_rs=mysqli_fetch_array($question_query);
 ?>
 
</table>

<div class="back-btn-div">
          <?php if($single_question_rs['id']!=1) { ?>
<input type="button" class="btn btn-warning" name="uniquecode" id="uniquecode" value="Back" onclick="back_question('<?=$check_test_row?>')">
<?php } ?>
</div>

  <div class="submit-btn-div">

<input type="hidden" class="btn" name="uniquecode" id="uniquecode" value="<?=$ucode?>">
<input type="button" class="btn btn-primary" name="drivers_question" id="drivers_question" value="Submit" onclick="submit_question('<?=$single_question_rs['id']?>')">
</div>

</div>

</form>
</div>
</div>

<?php } } ?>

<?php if($_GET['type']=="back") {

$record_id=$_GET['record_id'];

$total_question_sql = "SELECT id,question,st_id FROM orientation_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='CO' AND user_id='".$_SESSION['uid']."' ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);


 if($check_test_row== $total_question_row) {


 $sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='test_complete' AND test_code='CO' AND user_id='".$_SESSION['uid']."' ";
  $sms_exist_query=mysqli_query($con,$sms_exist_sql);
  $sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {

$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2' ";
$sms_settings_query=mysqli_query($con,$sms_settings_sql);
while($sms_settings_rs=mysqli_fetch_array($sms_settings_query)) { 
if($sms_settings_rs['test_complete']==1) { 
  $mobile_number=$sms_settings_rs['test_complete_no'];
  $sms_text="".ucfirst($_SESSION['flog_username'])." completed the test Carreer Orientation : ";
  $sms_text.=$site_url. '/career_orientation?' .$ucode;
  $message=$sms_text;
    send_sms($mobile_number,$message);

     $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', 'test_complete', '".$message."', 'CO', '".date('Y-m-d')."', '1')");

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
          $question_sql = "SELECT id,question,st_id FROM orientation_questions WHERE st_id IN(1,2) AND status='1'  LIMIT 0,2";

    } else {

      $o_record_id1=$record_id-2;

      $question_sql = "SELECT id,question,st_id FROM orientation_questions WHERE st_id IN(1,2)  AND status='1' LIMIT ".$o_record_id1.",2  ";
  }

    $question_query = mysqli_query($con,$question_sql);
    //$question_rs = mysqli_fetch_array($question_query); 

$check_test_score_sql="SELECT * FROM test_score_pref WHERE test_id='CO' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id-1)."' ";
$check_test_score_query=mysqli_query($con,$check_test_score_sql);
$check_test_score_rs=mysqli_fetch_array($check_test_score_query);


$check_test_score_sql1="SELECT * FROM test_score_pref WHERE test_id='CO' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id)."' ";
$check_test_score_query1=mysqli_query($con,$check_test_score_sql1);
$check_test_score_rs1=mysqli_fetch_array($check_test_score_query1); 

    ?>


    <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title">Statement <?php if($check_test_row==0) { echo "1"; } else { echo ($record_id/2); }  ?> of <?php echo $total_question_row/2; ?></h3>
              </div> 
              <div class="panel-body">


      <form method="post" name="career_orientation_frm" id="career_orientation_frm"> 
                    
      

                        <table class="table table-hover border-top-none question-table" style="width: 50%;">

                          <?php while($question_rs=mysqli_fetch_array($question_query)) { 

                            if($question_rs['st_id']=='1') { 

                    $idv=$question_rs['id']+1;
                     ?>
                <tr>
                    <td><?=$question_rs['question']?></td>
                    <td> 
                    <input type="text" name="co1_<?=$question_rs['id']?>" id="co1_<?=$question_rs['id']?>" required onblur="return calculate_score('co1_<?=$question_rs['id']?>','co2_<?=$question_rs['id']?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="form-control" value="<?=$check_test_score_rs['score']?>">              
                    </td>
                    </tr>
                       
                 <?php } ?>

                 <?php if($question_rs['st_id']=='2') {

                  $idv1=$question_rs['id']-1;
                ?>
                <tr>
                    <td><?=$question_rs['question']?></td>
                    <td>               
                        <input type="text" name="co2_<?=$idv1?>" id="co2_<?=$idv1?>" required onblur="return calculate_score('co2_<?=$idv1?>','co1_<?=$idv1?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="form-control" value="<?=$check_test_score_rs1['score']?>">
                    </td>
                    </tr>


                       
<?php } ?>



<?php } 

if($check_test_row==0) { 
          $question_sql = "SELECT id,question,st_id FROM orientation_questions WHERE st_id IN(1,2) AND status='1' LIMIT 0,2 ";

    } else {

      $o_record_id1=$record_id-2;
      $question_sql = "SELECT id,question,st_id FROM orientation_questions WHERE st_id IN(1,2)  AND status='1' LIMIT ".$o_record_id1.",2  ";
    }

 $question_query = mysqli_query($con,$question_sql);
 $single_question_rs=mysqli_fetch_array($question_query);
 ?>

</table>


<div class="back-btn-div">
          <?php if($single_question_rs['id']!=1) { ?>
<input type="button" class="btn btn-warning" name="uniquecode" id="uniquecode" value="Back" onclick="back_question('<?=$o_record_id1?>')">
<?php } ?>
</div>

  <div class="submit-btn-div">

<input type="hidden" class="btn" name="uniquecode" id="uniquecode" value="<?=$ucode?>">
<input type="button" class="btn btn-primary" name="drivers_question" id="drivers_question" value="Submit" onclick="submit_question('<?=$single_question_rs['id']?>')">
</div>

</div>

</form>
</div>
</div>

  <?php } } ?>

