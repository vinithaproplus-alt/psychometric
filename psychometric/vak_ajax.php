<?php
include("includes/db.php");
session_start();


if($_GET['type']=="vak") {

  $record_id=$_GET['record_id']; 

  if($_POST['vak_'.$record_id]=="A") { 
    $vak1=1;
  } else { $vak1=0; }
   if($_POST['vak_'.$record_id]=="B") {  
    $vak2=1;
  } else { $vak2=0; }

 if($_POST['vak_'.$record_id]=="C") { 
    $vak3=1;
  } else { $vak3=0; }



   $exist_sql1="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='VAK' AND qid='".$record_id."' ";
    $exist_query1=mysqli_query($con,$exist_sql1);
    $exist_rs1=mysqli_fetch_array($exist_query1);
    $row1=mysqli_num_rows($exist_query1);

 if($row1==0) {
    $sql1="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','VAK','".$record_id."','".$vak1."','0')"; 
    $query1=mysqli_query($con,$sql1);
} else {

  $update_sql1=mysqli_query($con,"UPDATE test_score_pref SET score='".$vak1."' WHERE id=".$exist_rs1['id']);
}


   $exist_sql2="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='VAK' AND qid='".($record_id+1)."' ";
    $exist_query2=mysqli_query($con,$exist_sql2);
    $exist_rs2=mysqli_fetch_array($exist_query2);
    $row2=mysqli_num_rows($exist_query2);


 if($row2==0) {
    $sql2="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','VAK','".($record_id+1)."','".$vak2."','0')"; 
    $query2=mysqli_query($con,$sql2);
} else {
  $update_sql2=mysqli_query($con,"UPDATE test_score_pref SET score='".$vak2."' WHERE id=".$exist_rs2['id']);
}

   $exist_sql3="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='VAK' AND qid='".($record_id+2)."' ";
    $exist_query3=mysqli_query($con,$exist_sql3);
    $exist_rs3=mysqli_fetch_array($exist_query3);
    $row3=mysqli_num_rows($exist_query3);

 if($row3==0) {
    $sql3="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','VAK','".($record_id+2)."','".$vak3."','0')"; 
    $query3=mysqli_query($con,$sql3);
} else {
  $update_sql3=mysqli_query($con,"UPDATE test_score_pref SET score='".$vak3."' WHERE id=".$exist_rs3['id']);
}


 //$o_record_id++;

$total_question_sql = "SELECT id,question,st_id FROM vak_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='VAK' AND user_id='".$_SESSION['uid']."'  ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);


 if($check_test_row== $total_question_row) {

 $sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='test_complete' AND test_code='VAK' AND user_id='".$_SESSION['uid']."' ";
  $sms_exist_query=mysqli_query($con,$sms_exist_sql);
  $sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {

$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2' ";
$sms_settings_query=mysqli_query($con,$sms_settings_sql);
while($sms_settings_rs=mysqli_fetch_array($sms_settings_query)) { 
if($sms_settings_rs['test_complete']==1) { 
  $mobile_number=$sms_settings_rs['test_complete_no'];
  $sms_text="".ucfirst($_SESSION['flog_username'])." completed the test VAK Learning Style  : ";
  $sms_text.=$site_url. '/vak?' .$ucode;
  $message=$sms_text;
    send_sms($mobile_number,$message);

     $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', 'test_complete', '".$message."', 'VAK', '".date('Y-m-d')."', '1')");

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
          $question_sql = "SELECT id,question,st_id FROM vak_questions WHERE st_id IN(1,2,3) AND status='1'  LIMIT 0,3";

    } else {

      $o_record_id_add=$record_id+2;

      $question_sql = "SELECT id,question,st_id FROM vak_questions WHERE st_id IN(1,2,3)  AND status='1' LIMIT ".$o_record_id_add.",3  ";
  }

    $question_query = mysqli_query($con,$question_sql);
    //$question_rs = mysqli_fetch_array($question_query);


    $question_main_sql = "SELECT id,question FROM vak_main_questions WHERE id='".(($check_test_row/3)+1)."' AND status='1' ";
    $question_main_query = mysqli_query($con,$question_main_sql);
    $question_main_rs=mysqli_fetch_array($question_main_query);

     ?>

    <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title">Statement <?php if($check_test_row==0) { echo "1"; } else { echo ($check_test_row/3)+1; }  ?> of <?php echo $total_question_row/3; ?></h3>
              </div> 
              <div class="panel-body">


     <form method="post" name="vak_frm" id="vak_frm">

      <strong><?php echo $question_main_rs['question']?></strong>
              
               <ul class = "list-group">                  

            <?php
            
            while($question_rs=mysqli_fetch_array($question_query)) {


                if($question_rs['st_id']=='1') {

                    $idv=$question_rs['id']+1; ?>
                    
                 <li class = "list-group-item">
         
                   <input type="radio" value="A"  name="vak_<?=$question_rs['id']?>" id="vak1_<?=$question_rs['id']?>" /> <?=$question_rs['question']?>
                  
                    </li>

                                      
<?php } ?>




<?php if($question_rs['st_id']=='2') {

$idv1=$question_rs['id']-1;
 ?>
               <li class = "list-group-item">
         
                   <input type="radio" value="B" name="vak_<?=$idv1?>" id="vak2_<?=$idv1?>" /> <?=$question_rs['question']?>
                  
                    </li>


                       
<?php } ?>



<?php if($question_rs['st_id']=='3') {

$idv2=$question_rs['id']-2;
 ?>
                <li class = "list-group-item">
         
                   <input type="radio" value="C" name="vak_<?=$idv2?>" id="vak3_<?=$idv2?>" /> <?=$question_rs['question']?>
                  
                    </li>

              
<?php } ?>



<?php $sno++; } 

if($check_test_row==0) { 
          $question_sql = "SELECT id,question,st_id FROM vak_questions WHERE st_id IN(1,2,3) AND status='1' LIMIT 0,3";

    } else {
      $rqid=$check_test_row+1;
      $rqid1=$check_test_row-1;
      $question_sql = "SELECT id,question,st_id FROM vak_questions WHERE st_id IN(1,2,3) AND status='1' LIMIT ".$check_test_row.",3 ";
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

$total_question_sql = "SELECT id,question,st_id FROM vak_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='VAK' AND user_id='".$_SESSION['uid']."'  ";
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
          $question_sql = "SELECT id,question,st_id FROM vak_questions WHERE st_id IN(1,2,3) AND status='1'  LIMIT 0,3";

    } else {

      $o_record_id_add=$record_id-3;

      $question_sql = "SELECT id,question,st_id FROM vak_questions WHERE st_id IN(1,2,3)  AND status='1' LIMIT ".$o_record_id_add.",3  ";
  }

$question_query = mysqli_query($con,$question_sql);
    //$question_rs = mysqli_fetch_array($question_query);


$question_main_sql = "SELECT id,question FROM vak_main_questions WHERE id='".($record_id/3)."' AND status='1' ";
$question_main_query = mysqli_query($con,$question_main_sql);
$question_main_rs=mysqli_fetch_array($question_main_query);


$check_test_score_sql="SELECT * FROM test_score_pref WHERE test_id='VAK' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id-2)."' ";
$check_test_score_query=mysqli_query($con,$check_test_score_sql);
$check_test_score_rs=mysqli_fetch_array($check_test_score_query);


$check_test_score_sql1="SELECT * FROM test_score_pref WHERE test_id='VAK' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id-1)."' ";
$check_test_score_query1=mysqli_query($con,$check_test_score_sql1);
$check_test_score_rs1=mysqli_fetch_array($check_test_score_query1);

$check_test_score_sql2="SELECT * FROM test_score_pref WHERE test_id='VAK' AND user_id='".$_SESSION['uid']."' AND qid='".($record_id)."' ";
$check_test_score_query2=mysqli_query($con,$check_test_score_sql2);
$check_test_score_rs2=mysqli_fetch_array($check_test_score_query2);

 ?>

    <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title">Statement <?php if($check_test_row==0) { echo "1"; } else { echo ($record_id/3); }  ?> of <?php echo $total_question_row/3; ?></h3>
              </div> 
              <div class="panel-body">


     <form method="post" name="vak_frm" id="vak_frm">

      <strong><?php echo $question_main_rs['question']?></strong>

      <ul class = "list-group">

                   

            <?php
            
            while($question_rs=mysqli_fetch_array($question_query)) {


                if($question_rs['st_id']=='1') {

                    $idv=$question_rs['id']+1; ?>
                    
                 <li class = "list-group-item">
         
                   <input type="radio" value="A" <?php if($check_test_score_rs['score']==1) { ?> checked value="on" <?php } ?> name="vak_<?=$question_rs['id']?>" id="vak1_<?=$question_rs['id']?>" /> <?=$question_rs['question']?>
                  
                    </li>

                                      
<?php } ?>




<?php if($question_rs['st_id']=='2') {

$idv1=$question_rs['id']-1;
 ?>
               <li class = "list-group-item">
         
                   <input type="radio" value="B" <?php if($check_test_score_rs1['score']==1) { echo "checked"; } ?> name="vak_<?=$idv1?>" id="vak2_<?=$idv1?>" /> <?=$question_rs['question']?>
                  
                    </li>


                       
<?php } ?>



<?php if($question_rs['st_id']=='3') {

$idv2=$question_rs['id']-2;
 ?>
                <li class = "list-group-item">
         
                   <input type="radio" value="C" <?php if($check_test_score_rs2['score']==1) { echo "checked"; } ?> name="vak_<?=$idv1?>" id="checkbox" /> <?=$question_rs['question']?>
                  
                    </li>

              
<?php } ?>


<?php $sno++; } 

if($check_test_row==0) { 
          $question_sql = "SELECT id,question,st_id FROM vak_questions WHERE st_id IN(1,2,3) AND status='1' LIMIT 0,3";

    } else {
       $fo_record_id1=$record_id-3;

      $question_sql = "SELECT id,question,st_id FROM vak_questions WHERE st_id IN(1,2,3) AND status='1' LIMIT ".$fo_record_id1.",3 ";
    }

 $question_query = mysqli_query($con,$question_sql);
 $single_question_rs=mysqli_fetch_array($question_query);


 ?>

</ul>
               

 

   <div class="submit-btn-div">

<input type="hidden" class="btn" name="uniquecode" id="uniquecode" value="<?=$ucode?>">
<input type="button" class="btn btn-primary" name="vak_question" id="vak_question" value="Submit" onclick="submit_question('<?=$single_question_rs['id']?>')">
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
