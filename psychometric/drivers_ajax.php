<?php
include("includes/db.php");
session_start();


if($_GET['type']=="DR") {

 $record_id=$_GET['record_id']; 

  if($_POST['dr_'.$record_id]!="") {

    $exist_sql="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='DR' AND qid='".$record_id."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $exist_rs=mysqli_fetch_array($exist_query);
    $row=mysqli_num_rows($exist_query);

 if($row==0) {
    $sql="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','DR','".$record_id."','".$_POST['dr_'.$record_id]."','0')"; 
    $query=mysqli_query($con,$sql);
} else {
  $update_sql=mysqli_query($con,"UPDATE test_score_pref SET score='".$_POST['dr_'.$record_id]."' WHERE id=".$exist_rs['id']);
}
}


 $record_id++;

$total_question_sql = "SELECT id,question FROM drivers_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='DR' AND user_id='".$_SESSION['uid']."' ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);


 if($check_test_row== $total_question_row) { 

  $sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='test_complete' AND test_code='DR' AND user_id='".$_SESSION['uid']."' ";
  $sms_exist_query=mysqli_query($con,$sms_exist_sql);
  $sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {

$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2' ";
$sms_settings_query=mysqli_query($con,$sms_settings_sql);
while($sms_settings_rs=mysqli_fetch_array($sms_settings_query)) { 
if($sms_settings_rs['test_complete']==1) { 
  $mobile_number=$sms_settings_rs['test_complete_no'];
  $sms_text="".ucfirst($_SESSION['flog_username'])." completed the test Drivers : ";
  $sms_text.=$site_url. '/drivers?' .$ucode;
  $message=$sms_text;
    send_sms($mobile_number,$message);

     $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', 'test_complete', '".$message."', 'DR', '".date('Y-m-d')."', '1')");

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
          $question_sql = "SELECT id,question FROM drivers_questions WHERE status='1' ";

    } else {
    $rqid=$check_test_row+1;
    $question_sql = "SELECT id,question FROM drivers_questions WHERE id='".$rqid."' AND status='1' ";
  }

    $question_query = mysqli_query($con,$question_sql);
    $question_rs = mysqli_fetch_array($question_query); ?>



    <h3 class="ins-title">Instructions for identify your drivers.</h3>
        <div  class="note-txt">
        <p>Indicate your answer only after reading the comments before scoring wherever mentioned</p>

        <?php  if($question_rs['id']>=1 && $question_rs['id']<=22) { ?>
        <h5 class="note-msg">From Questions 1-22  : </h5>
        <p>5 = Almost always  4 = Frequently  3 = Usually  2 = Occasionally  1 = Rarely</p>
      <?php } ?>

      <?php if($question_rs['id']>22 && $question_rs['id']<=26) { ?>
        <h5 class="note-msg">For statements 23 - 26:</h5>
        <p>5 = Never  4 = Rarely  3 = Sometimes  2 = Usually  1 = Almost always </p>
        <?php } ?>

        <?php if($question_rs['id']>26 && $question_rs['id']<=34) { ?>
        <h5 class="note-msg">For statements 27 - 34:</h5>
        <p>5 = On almost all occasions  4 = On most occasions  3 = On some occasions  2 = On few occasions  1 = Seldom</p>
        <?php } ?>

        <?php if($question_rs['id']==35 || $question_rs['id']==36 ) { ?>
          <h5 class="note-msg">For statements 35 - 36:</h5>
        <p>5 = To a great extent  4 = To a considerable extent  3 = To some extent 2 = To a fair extent  1 = To a very little extent</p>
        <?php } ?>

        <?php if($question_rs['id']==37) { ?>
          <h5 class="note-msg">For statements 37 :</h5>
        <p> 5 = Strongly dislike  4 = Dislike  3 = Neither like nor Dislike   2 = Like  1 = Strongly like</p>
        <?php } ?>

       <?php if($question_rs['id']==38) { ?>
        <h5 class="note-msg">For statements 38:</h5>
        <p>5 = Seldom  4 = On few occasions  3 = On some occasions  2 = On most occasions 1 = On almost all occasions</p>
        <?php } ?>

        <?php if($question_rs['id']==39) { ?>
          <h5 class="note-msg">For statements 39:</h5>
        <p>5 = Almost all the information  4 = Most of the information  3 = Sufficient Information 2 = Moderate information  
1 = Limited information</p>
      <?php } ?>

        <?php if($question_rs['id']==40) { ?>
          <h5 class="note-msg">For statements 40:</h5>
        <p>5 = Yes, strongly believe  4 = Yes, believe  3 = Neither believe nor disbelieve  2 = No, do not believe 1 = Strongly disbelieve</p>
        <?php } ?>
      </div>



      <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title"> Statement <?php echo $question_rs['id']; ?> Of  <?=$total_question_row?></h3>
              </div> 
              <div class="panel-body">


           <form method="post" name="drivers_question_frm" id="drivers_question_frm"> 

                  <table class="table table-hover border-top-none question-table" style="width: 50%;">
                    <tr><td><?php echo $question_rs['question']; ?> </td>
                    <td><input type="text" name="dr_<?=$question_rs['id']?>" id="dr_<?=$question_rs['id']?>" required onblur="return calculate_score('dr_<?=$question_rs['id']?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="form-control">   </td></tr>
                  </table>
      
                        
        <div class="submit-btn-div">

<input type="hidden" class="btn" name="uniquecode" id="uniquecode" value="<?=$ucode?>">
<input type="button" class="btn btn-primary" name="drivers_question" id="drivers_question" value="Submit" onclick="validate_question('<?=$question_rs['id']?>')">
</div>

<div class="back-btn-div">
          <?php if($question_rs['id']!=1) { ?>
<input type="button" class="btn  btn-warning" name="uniquecode" id="uniquecode" value="Back" onclick="back_question('<?=$question_rs['id']?>')">
<?php } ?>
</div>

</form>
</div>
</div>

<?php } } ?>

<?php 
if($_GET['type']=="back") { 

 $record_id=$_GET['record_id'];

 $record_id--;

 $total_question_sql = "SELECT id,question FROM drivers_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='DR' AND user_id='".$_SESSION['uid']."' ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);

$check_test_score_sql="SELECT * FROM test_score_pref WHERE test_id='DR' AND user_id='".$_SESSION['uid']."' AND qid='".$record_id."' ";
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

  if($check_test_row==0) { 
          $question_sql = "SELECT id,question FROM drivers_questions WHERE status='1' ";

    } else {
    $question_sql = "SELECT id,question FROM drivers_questions WHERE id='".$record_id."' AND status='1' ";
  }

    $question_query = mysqli_query($con,$question_sql);
    $question_rs = mysqli_fetch_array($question_query); ?>



    <h3 class="ins-title">Instructions for identify your drivers.</h3>
        <div  class="note-txt">
        <p>Indicate your answer only after reading the comments before scoring wherever mentioned</p>

        <?php  if($question_rs['id']>=1 && $question_rs['id']<=22) { ?>
        <h5 class="note-msg">From Questions 1-22  : </h5>
        <p>5 = Almost always  4 = Frequently  3 = Usually  2 = Occasionally  1 = Rarely</p>
      <?php } ?>

      <?php if($question_rs['id']>22 && $question_rs['id']<=26) { ?>
        <h5 class="note-msg">For statements 23 - 26:</h5>
        <p>5 = Never  4 = Rarely  3 = Sometimes  2 = Usually  1 = Almost always </p>
        <?php } ?>

        <?php if($question_rs['id']>26 && $question_rs['id']<=34) { ?>
        <h5 class="note-msg">For statements 27 - 34:</h5>
        <p>5 = On almost all occasions  4 = On most occasions  3 = On some occasions  2 = On few occasions  1 = Seldom</p>
        <?php } ?>

        <?php if($question_rs['id']==35 || $question_rs['id']==36 ) { ?>
          <h5 class="note-msg">For statements 35 - 36:</h5>
        <p>5 = To a great extent  4 = To a considerable extent  3 = To some extent 2 = To a fair extent  1 = To a very little extent</p>
        <?php } ?>

        <?php if($question_rs['id']==37) { ?>
          <h5 class="note-msg">For statements 37 :</h5>
        <p> 5 = Strongly dislike  4 = Dislike  3 = Neither like nor Dislike   2 = Like  1 = Strongly like</p>
        <?php } ?>

       <?php if($question_rs['id']==38) { ?>
        <h5 class="note-msg">For statements 38:</h5>
        <p>5 = Seldom  4 = On few occasions  3 = On some occasions  2 = On most occasions 1 = On almost all occasions</p>
        <?php } ?>

        <?php if($question_rs['id']==39) { ?>
          <h5 class="note-msg">For statements 39:</h5>
        <p>5 = Almost all the information  4 = Most of the information  3 = Sufficient Information 2 = Moderate information  
1 = Limited information</p>
      <?php } ?>

        <?php if($question_rs['id']==40) { ?>
          <h5 class="note-msg">For statements 40:</h5>
        <p>5 = Yes, strongly believe  4 = Yes, believe  3 = Neither believe nor disbelieve  2 = No, do not believe 1 = Strongly disbelieve</p>
        <?php } ?>
      </div>



      <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title"> Statement <?php echo $question_rs['id']; ?> Of  <?=$total_question_row?></h3>
              </div> 
              <div class="panel-body">


           <form method="post" name="drivers_question_frm" id="drivers_question_frm"> 

                  <table class="table table-hover border-top-none question-table" style="width: 50%;">
                    <tr><td><?php echo $question_rs['question']; ?> </td>
                    <td><input type="text" name="dr_<?=$question_rs['id']?>" id="dr_<?=$question_rs['id']?>" required onblur="return calculate_score('dr_<?=$question_rs['id']?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="form-control" value="<?=$check_test_score_rs['score']?>">   </td></tr>
                  </table>
      
                        
        <div class="submit-btn-div">

<input type="hidden" class="btn" name="uniquecode" id="uniquecode" value="<?=$ucode?>">
<input type="button" class="btn btn-primary" name="drivers_question" id="drivers_question" value="Submit" onclick="validate_question('<?=$question_rs['id']?>')">
</div>

<div class="back-btn-div">
          <?php if($question_rs['id']!=1) { ?>
<input type="button" class="btn  btn-warning" name="uniquecode" id="uniquecode" value="Back" onclick="back_question('<?=$question_rs['id']?>')">
<?php } ?>
</div>

</form>
</div>
</div>

<?php } } ?>

