<?php
include("includes/question_header.php");
session_start();


$actual_link = $_SERVER['REQUEST_URI'];
$request = explode('?', trim($actual_link,'/'));
$ucode=$request[1];

$total_question_sql = "SELECT id,question FROM multiple_intelligence_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
//$total_question_row=$total_question_rows/2;

$check_code_sql="SELECT * FROM test_link WHERE test_code='MII' AND user_id='".$_SESSION['uid']."' AND invite_code='".$ucode."' ";
$check_code_query=mysqli_query($con,$check_code_sql);
$check_code_row=mysqli_num_rows($check_code_query);

if($check_code_row==0) { ?>

    <div class="inner-block">
    <div class="blank">


             <div class="portlet-grid panel-danger">
             <div class="panel-heading">
                  <h3 class="panel-title">Wrong Code</h3>
              </div> 
              <div class="panel-body">
                 The code provided is wrong. Please check the code or contact your test administrator. 
              </div>
        </div>



    </div>
</div>

<?php } 


$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='MII' AND user_id='".$_SESSION['uid']."' ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);

if($check_test_row>$total_question_row) { ?>

    <div class="inner-block">
    <div class="blank">
        <h3>Test Already Completed.</h3>
    </div>
</div>

<?php } else {  ?>

<div class="inner-block">
    <div class="blank">

        <!--<div class="timer-div">

        <div id="r"></div>

         </div>-->

         <img src="images/logo.png" class="logo-img">


        <h3>Instructions for Multiple Personality Assessment.</h3>
        <div  class="note-txt">             

        <p>1. Complete each section by selecting next to each statement you feel accurately describes you. If you do not
identify with a statement, leave the space provided blank. Then total the column in each section.</p>
       
     </div>
        <div class="question-panel">

            <div class="ajaxdiv"> 

                 <?php


            
       if($check_test_row== $total_question_row) {

  $sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='test_complete' AND test_code='MII' AND user_id='".$_SESSION['uid']."' ";
  $sms_exist_query=mysqli_query($con,$sms_exist_sql);
  $sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {

$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2'  ";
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
}      ?>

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
          $question_sql = "SELECT id,question,st_id FROM multiple_intelligence_questions WHERE st_id IN(1,2,3,4,5,6,7,8,9,10) AND status='1' LIMIT 0,10 ";

    } else {
      $rqid=$check_test_row+1;
      $rqid1=$check_test_row-1;
       $question_sql = "SELECT id,question,st_id FROM multiple_intelligence_questions WHERE st_id IN(1,2,3,4,5,6,7,8,9,10)  AND status='1' LIMIT ".$check_test_row.",10  ";
    }

    $question_query = mysqli_query($con,$question_sql);

    ?>

    <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title">Statement <?php if($check_test_row==0) { echo "1"; } else { echo ($check_test_row/10)+1; } ?> of <?php echo $total_question_row/10; ?></h3>
              </div> 
              <div class="panel-body">

            <form method="post" name="multiple_intelligence_frm" id="multiple_intelligence_frm">

              
              
                <ul class = "list-group">

                   

            <?php
            
            while($question_rs=mysqli_fetch_array($question_query)) {


                if($question_rs['st_id']=='1') {

                    $idv=$question_rs['id']+1; ?>
                    
                 <li class = "list-group-item">
         
                   <input type="checkbox" value="1"  name="mii1_<?=$question_rs['id']?>" id="mii1_<?=$question_rs['id']?>" /> <?=$question_rs['question']?>
                  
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
         
                   <input type="checkbox" name="mii3_<?=$idv2?>" id="mii3_<?=$idv2?>" /> <?=$question_rs['question']?>
                  
                    </li>

              
<?php } ?>


<?php if($question_rs['st_id']=='4') {

$idv3=$question_rs['id']-3;
 ?>
                <li class = "list-group-item">
         
                   <input type="checkbox" name="mii4_<?=$idv3?>" id="mii4_<?=$idv3?>" /> <?=$question_rs['question']?>
                  
                    </li>
                       
<?php } ?>


<?php if($question_rs['st_id']=='5') {

$idv4=$question_rs['id']-4;
 ?>
               <li class = "list-group-item">
         
                   <input type="checkbox" name="mii5_<?=$idv4?>" id="mii5_<?=$idv4?>" /> <?=$question_rs['question']?>
                  
                    </li>

                       
<?php } ?>


<?php if($question_rs['st_id']=='6') {

$idv5=$question_rs['id']-5;
 ?>
                <li class = "list-group-item">
         
                   <input type="checkbox" name="mii6_<?=$idv5?>" id="mii6_<?=$idv5?>" /> <?=$question_rs['question']?>
                  
                    </li>

                       
<?php } ?>



<?php if($question_rs['st_id']=='7') {

$idv6=$question_rs['id']-6;
 ?>
                <li class = "list-group-item">
         
                   <input type="checkbox" name="mii7_<?=$idv6?>" id="mii7_<?=$idv6?>" /> <?=$question_rs['question']?>
                  
                    </li>
                       
<?php } ?>


<?php if($question_rs['st_id']=='8') {

$idv7=$question_rs['id']-7;
 ?>
               <li class = "list-group-item">
         
                   <input type="checkbox" name="mii8_<?=$idv7?>" id="mii8_<?=$idv7?>" /> <?=$question_rs['question']?>
                  
                    </li>

                       
<?php } ?>


<?php if($question_rs['st_id']=='9') {

$idv8=$question_rs['id']-8;
 ?>
                <li class = "list-group-item">
         
                   <input type="checkbox" name="mii9_<?=$idv8?>" id="mii9_<?=$idv8?>" /> <?=$question_rs['question']?>
                  
                    </li>

                       
<?php } ?>


<?php if($question_rs['st_id']=='10') {

$idv9=$question_rs['id']-9;
 ?>
               <li class = "list-group-item">
         
                   <input type="checkbox" name="mii10_<?=$idv9?>" id="mii10_<?=$idv9?>" /> <?=$question_rs['question']?>
                  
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
<input type="button" class="btn btn-primary" name="multiple_intelligence_question" id="multiple_intelligence_question" value="Submit" onclick="submit_question('<?=$single_question_rs['id']?>')">
</div>


 <div class="back-btn-div">
          <?php if($single_question_rs['id']!=1) { ?>
<input type="button" class="btn btn-warning" name="back_btn" id="back_btn" value="Back" onclick="back_question('<?=$check_test_row?>')">
<?php } ?>
</div>


</form>
</div>
</div>

<?php } ?>

</div>



                  </div>
        </div>
    </div>

<?php } ?>



<?php
include("includes/question_footer.php");
?>
<style type="text/css">
  .question-panel {
    margin-top: 10px;
    margin-bottom: 650px;
}
.list-group-item {
padding: 0px 15px;
}
</style>

<script type="text/javascript">

  function back_question(recordid) {
             
            $.ajax({
            type: "POST",
            url: 'multiple_intelligence_ajax.php?type=back&record_id='+recordid,
            data: $('#multiple_intelligence_frm').serialize(),

            beforeSend: function(){
    // Show image container
     $('#result').html('<img src="images/loading.gif" width="50">');
   },
           
            success: function(response)
            {
              //alert(response);             
              $(".ajaxdiv").html(response);
            
           }
       });

    }

    function submit_question(recordid) {

     $.ajax({
            type: "POST",
            url: 'multiple_intelligence_ajax.php?type=mii&record_id='+recordid,
            data: $('#multiple_intelligence_frm').serialize(),

            beforeSend: function(){
    // Show image container
     $('#result').html('<img src="images/loading.gif" width="50">');
   },
           
            success: function(response)
            {
              
              //alert(response);
              $(".ajaxdiv").html(response);
            
           }
       });
   }

    window.onload=function(){
var start=Date.now(),r=document.getElementById('r');
(function f(){
 var diff=Date.now()-start,ns=(((3e5-diff)/1000)>>0),m=(ns/60)>>0,s=ns-m*60;
 r.textContent="You have :  "+m+' mins : '+((''+s).length>1?'':'0')+s+' secs left';
 if(diff>(3e5)){start=Date.now()}

 var myTimeout = setTimeout(f,1000);

if((m==00)&&(s==00)) {
  clearTimeout(myTimeout);
  window.alert("Time is up. Press OK to continue."); 
  window.location = "<?=$_SERVER['REQUEST_URI']?>";
   // Add your redirect url
  //document.getElementById('career_preference_frm1').submit();
}

})();

}



function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : event.keyCode;
    if ((charCode < 48 || charCode > 57))
        return false;

    return true;
}


</script>

