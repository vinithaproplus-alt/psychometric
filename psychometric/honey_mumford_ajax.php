<?php
include("includes/db.php");
session_start();


if($_GET['type']=="hm") {

 $record_id=$_GET['record_id']; 

  if($_POST['q1_'.$record_id]!="") {

    $exist_sql="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='HM' AND qid='".$record_id."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $exist_rs=mysqli_fetch_array($exist_query);
    $row=mysqli_num_rows($exist_query);

 if($row==0) {
   $sql="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','HM','".$record_id."','".$_POST['q1_'.$record_id]."','0')"; 
    $query=mysqli_query($con,$sql);
} else {
  $update_sql=mysqli_query($con,"UPDATE test_score_pref SET score='".$_POST['q1_'.$record_id]."' WHERE id=".$exist_rs['id']);
}
}

$delete_exist_sql="DELETE FROM `skip_question` WHERE user_id='".$_SESSION['uid']."' AND test_id='HM' AND qid='".$record_id."' ";
$delete_exist_query=mysqli_query($con,$delete_exist_sql);

 $record_id++;

$total_question_sql = "SELECT id,question FROM honey_mumford_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='HM' AND user_id='".$_SESSION['uid']."' ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);

$check_test_score_sql="SELECT * FROM test_score_pref WHERE test_id='HM' AND user_id='".$_SESSION['uid']."' AND qid='".$record_id."' ";
$check_test_score_query=mysqli_query($con,$check_test_score_sql);
$check_test_score_rs=mysqli_fetch_array($check_test_score_query);
$check_test_score_row=mysqli_num_rows($check_test_score_query);


 if($check_test_row== $total_question_row) { 

  $sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='test_complete' AND test_code='HM' AND user_id='".$_SESSION['uid']."' ";
  $sms_exist_query=mysqli_query($con,$sms_exist_sql);
  $sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {

$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2' ";
$sms_settings_query=mysqli_query($con,$sms_settings_sql);
while($sms_settings_rs=mysqli_fetch_array($sms_settings_query)) { 
if($sms_settings_rs['test_complete']==1) { 
  $mobile_number=$sms_settings_rs['test_complete_no'];
  $sms_text="".ucfirst($_SESSION['flog_username'])." completed the test Honey Mumford  : ";
  $sms_text.=$site_url. '/career_preference?' .$ucode;
  $message=$sms_text;
    send_sms($mobile_number,$message);

     $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', 'test_complete', '".$message."', 'HM', '".date('Y-m-d')."', '1')");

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
          $question_sql = "SELECT id,question FROM honey_mumford_questions WHERE status='1' ";

    } else {
 $rqid=$check_test_row+1;
 $question_sql = "SELECT id,question FROM honey_mumford_questions WHERE id='".$rqid."' AND status='1' ";

}

    $question_query = mysqli_query($con,$question_sql);
    $question_rs = mysqli_fetch_array($question_query); ?>

     <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                 <h3 class="panel-title"> Statement <?php if($check_test_row==0) { echo "1"; } else { echo ($check_test_row)+1; } ?> of <?php echo $total_question_row; ?></h3>
              </div> 
              <div class="panel-body">


     <form method="post" name="honey_mumford_frm" id="honey_mumford_frm"> 

     <p class="panel-title"> <?php echo $question_rs['id']; ?> . <?php echo $question_rs['question']; ?></p>      
    
      
                        <div class="funkyradio"> 


            <div class="funkyradio-success">
            <input type="radio" name="q1_<?=$question_rs['id']?>" id="q1_<?=$question_rs['id']?>" required value="1" />
            <label for="q1_<?=$question_rs['id']?>">True</label>
        </div>

          <div class="funkyradio-danger">
            <input type="radio" name="q1_<?=$question_rs['id']?>" id="q2_<?=$question_rs['id']?>" value="0" />
            <label for="q2_<?=$question_rs['id']?>">False</label>
        </div>

        </div>

         

        <div class="submit-btn-div">

<input type="hidden" class="btn" name="uniquecode" id="uniquecode" value="<?=$ucode?>">
<input type="button" class="btn btn-primary" name="honey_mumford_question" id="honey_mumford_question" value="Submit" onclick="validate_question('q1_<?=$question_rs['id']?>','<?=$question_rs['id']?>')">
</div>

<div class="back-btn-div">
          <?php if($question_rs['id']!=1) { ?>
<input type="button" class="btn  btn-warning" name="uniquecode" id="uniquecode" value="Back" onclick="back_question('q1_<?=$question_rs['id']?>','<?=$question_rs['id']?>')">
<?php } ?>
<!--<input type="button" class="btn skip-btn" name="question" id="submit_question" value="Skip" onclick="skip_question('q1_<?=$question_rs['id']?>','<?=$question_rs['id']?>')">-->
</div>

</form>
</div>
</div>

<?php } 

      } 

if($_GET['type']=="skip") { 

 $record_id=$_GET['record_id']; 


    $exist_sql="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='HM' AND qid='".$record_id."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $exist_rs=mysqli_fetch_array($exist_query);
    $row=mysqli_num_rows($exist_query);

 

$skip_exist_sql="SELECT * FROM  skip_question WHERE user_id='".$_SESSION['uid']."' AND test_id='HM' AND qid='".$record_id."' ";
$skip_exist_query=mysqli_query($con,$skip_exist_sql);
$skip_exist_rs=mysqli_fetch_array($skip_exist_query);
$skip_row=mysqli_num_rows($skip_exist_query);

 if($row==0 && $skip_row==0) {
   $sql="INSERT INTO `skip_question`(`user_id`, `qid`, `test_id`) VALUES ('".$_SESSION['uid']."','".$record_id."','HM')"; 
    $query=mysqli_query($con,$sql);
} 
 
 $record_id++;

$total_question_sql = "SELECT id,question FROM pref_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='HM' AND user_id='".$_SESSION['uid']."' ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);

$check_test_score_sql="SELECT * FROM test_score_pref WHERE test_id='HM' AND user_id='".$_SESSION['uid']."' AND qid='".$record_id."' ";
$check_test_score_query=mysqli_query($con,$check_test_score_sql);
$check_test_score_rs=mysqli_fetch_array($check_test_score_query);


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

    $question_sql = "SELECT id,question FROM pref_questions WHERE id='".$record_id."' AND status='1' ";

    $question_query = mysqli_query($con,$question_sql);
    $question_rs = mysqli_fetch_array($question_query); ?>

     <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title"> <?php echo $question_rs['id']; ?> . <?php echo $question_rs['question']; ?></h3>
              </div> 
              <div class="panel-body">


     <form method="post" name="honey_mumford_frm" id="honey_mumford_frm">       
    
      
                        <div class="funkyradio"> 


            <div class="funkyradio-success">
            <input type="radio" name="q1_<?=$question_rs['id']?>" id="q1_<?=$question_rs['id']?>" required value="1" <?php if($check_test_score_rs['score']==1) { ?> checked <?php } ?> />
            <label for="q1_<?=$question_rs['id']?>">True</label>
        </div>

          <div class="funkyradio-danger">
            <input type="radio" name="q1_<?=$question_rs['id']?>" id="q2_<?=$question_rs['id']?>" value="0" <?php if($check_test_score_rs['score']==0 && $check_test_score_rs['score']!="") { ?> checked <?php } ?> />
            <label for="q2_<?=$question_rs['id']?>">False</label>
        </div>

        </div>

        <div class="back-btn-div">
          <?php if($question_rs['id']!=1) { ?>
<input type="button" class="btn  btn-warning" name="uniquecode" id="uniquecode" value="Back" onclick="back_question('q1_<?=$question_rs['id']?>','<?=$question_rs['id']?>')">
<?php } ?>
<!--<input type="button" class="btn skip-btn" name="question" id="submit_question" value="Skip" onclick="skip_question('q1_<?=$question_rs['id']?>','<?=$question_rs['id']?>')">-->
</div>

        <div class="submit-btn-div">

<input type="hidden" class="btn" name="uniquecode" id="uniquecode" value="<?=$ucode?>">
<input type="button" class="btn btn-primary" name="honey_mumford_question" id="honey_mumford_question" value="Submit" onclick="validate_question('q1_<?=$question_rs['id']?>','<?=$question_rs['id']?>')">
</div>

</form>
</div>
</div>


<?php } } ?>

<?php 
if($_GET['type']=="back") { 

 $record_id=$_GET['record_id']; 
  
 $record_id--;

$total_question_sql = "SELECT id,question FROM honey_mumford_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='HM' AND user_id='".$_SESSION['uid']."' ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);


$check_test_score_sql="SELECT * FROM test_score_pref WHERE test_id='HM' AND user_id='".$_SESSION['uid']."' AND qid='".$record_id."' ";
$check_test_score_query=mysqli_query($con,$check_test_score_sql);
$check_test_score_rs=mysqli_fetch_array($check_test_score_query);


 if($check_test_row== $total_question_row) { ?>

        <div class="portlet-grid panel-success">
             <div class="panel-heading">
                  <h3 class="panel-title">No More Questions</h3>
              </div> 
              <div class="panel-body">
                 No Questions.
              </div>
        </div>

   <?php } else {

    $question_sql = "SELECT id,question FROM honey_mumford_questions WHERE id='".$record_id."' AND status='1' ";

    $question_query = mysqli_query($con,$question_sql);
    $question_rs = mysqli_fetch_array($question_query); ?>

     <div class="portlet-grid panel-primary">
             <div class="panel-heading">
              <h3 class="panel-title"> Statement <?php if($check_test_row==0) { echo "1"; } else { echo ($question_rs['id']); } ?> of <?php echo $total_question_row; ?></h3>

              </div> 
              <div class="panel-body">


     <form method="post" name="honey_mumford_frm" id="honey_mumford_frm"> 

      <p class="panel-title"> <?php echo $question_rs['id']; ?> . <?php echo $question_rs['question']; ?></p>        
    
      
                        <div class="funkyradio"> 


            <div class="funkyradio-success">
            <input type="radio" name="q1_<?=$question_rs['id']?>" id="q1_<?=$question_rs['id']?>" required value="1" <?php if($check_test_score_rs['score']==1) { ?> checked <?php } ?> />
            <label for="q1_<?=$question_rs['id']?>">True</label>
        </div>

          <div class="funkyradio-danger">
            <input type="radio" name="q1_<?=$question_rs['id']?>" id="q2_<?=$question_rs['id']?>" value="0" <?php if($check_test_score_rs['score']==0 && $check_test_score_rs['score']!="") { ?> checked <?php } ?> />
            <label for="q2_<?=$question_rs['id']?>">False</label>
        </div>

        </div>


        <div class="submit-btn-div">

<input type="hidden" class="btn" name="uniquecode" id="uniquecode" value="<?=$ucode?>">
<input type="button" class="btn btn-primary" name="honey_mumford_question" id="honey_mumford_question" value="Submit" onclick="validate_question('q1_<?=$question_rs['id']?>','<?=$question_rs['id']?>')">
</div>

        <div class="back-btn-div">
          <?php if($question_rs['id']!=1) { ?>
<input type="button" class="btn  btn-warning" name="uniquecode" id="uniquecode" value="Back" onclick="back_question('q1_<?=$question_rs['id']?>','<?=$question_rs['id']?>')">
<?php } ?>
<!--<input type="button" class="btn skip-btn" name="question" id="submit_question" value="Skip" onclick="skip_question('q1_<?=$question_rs['id']?>','<?=$question_rs['id']?>')">-->
</div>

        

</form>
</div>
</div>


<?php } } ?>


