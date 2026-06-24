<?php
include("includes/question_header.php");
session_start();


$actual_link = $_SERVER['REQUEST_URI'];
$request = explode('?', trim($actual_link,'/'));
$ucode=$request[1];

$total_question_sql = "SELECT id,question FROM orientation_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
//$total_question_row=$total_question_rows/2;

$check_code_sql="SELECT * FROM test_link WHERE test_code='CO' AND user_id='".$_SESSION['uid']."' AND invite_code='".$ucode."' ";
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


$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='CO' AND user_id='".$_SESSION['uid']."' ";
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


        <h3 class="ins-title">Instructions for Career Orientation Assessment.</h3>
        <div  class="note-txt">             

        <p>1. The following assessment is designed to help you understand your career orientation. There are no right or wrong answers.</p>
        <p>2. Each item contains two statements. Choose the one you feel most accurately describes you or is more true of you.</p>
       <p> 3. You must choose only one of the statements, even though you may not like either or you may like both of them. </p>
       <p>4. Do not spend a lot of time weighing your answers.</p>

       <h5 class="note-msg">Remember: There are no right or wrong answers!</h5>


     </div>
        <div class="question-panel">

            <div class="ajaxdiv"> 

                <?php


            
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
          $question_sql = "SELECT id,question,st_id FROM orientation_questions WHERE st_id IN(1,2) AND status='1' LIMIT 0,2 ";

    } else {
      $rqid=$check_test_row+1;
      $rqid1=$check_test_row-1;
       $question_sql = "SELECT id,question,st_id FROM orientation_questions WHERE st_id IN(1,2)  AND status='1' LIMIT ".$check_test_row.",2  ";
    }

    $question_query = mysqli_query($con,$question_sql);

    ?>


                 <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title">Statement <?php if($check_test_row==0) { echo "1"; } else { echo ($check_test_row/2)+1; }  ?> of <?php echo $total_question_row/2; ?></h3>
              </div> 
              <div class="panel-body">


            <form method="post" name="career_orientation_frm" id="career_orientation_frm">
                <table class="table table-hover border-top-none question-table" style="width: 50%;">


            <?php
            
           while($question_rs=mysqli_fetch_array($question_query)) {

                if($question_rs['st_id']=='1') { 

                    $idv=$question_rs['id']+1; ?>
                <tr>
                    <td> <?=$question_rs['question']?></td>
                    <td> 
                    <input type="text" name="co1_<?=$question_rs['id']?>" id="co1_<?=$question_rs['id']?>" required onblur="return calculate_score('co1_<?=$question_rs['id']?>','co2_<?=$question_rs['id']?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="form-control">              
                    </td>
                    </tr>
                       
<?php } ?>




<?php if($question_rs['st_id']=='2') {

$idv1=$question_rs['id']-1;
 ?>
                <tr>
                    <td><?=$question_rs['question']?> <?=$question_rs['question']?></td>
                    <td>               
                        <input type="text" name="co2_<?=$idv1?>" id="co2_<?=$idv1?>" required onblur="return calculate_score('co2_<?=$idv1?>','co1_<?=$idv1?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="form-control">
                    </td>
                    </tr>



                       
<?php } ?>

<?php } ?>

<?php 

if($check_test_row==0) { 
          $question_sql = "SELECT id,question,st_id FROM orientation_questions WHERE st_id IN(1,2) AND status='1' LIMIT 0,2 ";

    } else {
      $rqid=$check_test_row+1;
      $rqid1=$check_test_row-1;
      $question_sql = "SELECT id,question,st_id FROM orientation_questions WHERE st_id IN(1,2) AND status='1' LIMIT ".$check_test_row.",2 ";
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
<input type="button" class="btn btn-primary" name="orientation_question" id="orientation_question" value="Submit" onclick="submit_question('<?=$single_question_rs['id']?>')">
</div>



</form>

</div>
</div>

<?php
    } // if close ?>


</div>



                  </div>
        </div>
    </div>
<?php } ?>

<script type="text/javascript">

    function back_question(recordid) {
             
            $.ajax({
            type: "POST",
            url: 'career_orientations_ajax.php?type=back&record_id='+recordid,
            data: $('#career_orientation_frm').serialize(),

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


  if((document.getElementById('co1_'+recordid+'').value=="") && (document.getElementById('co2_'+recordid+'').value=="")) {

     alert("Please enter any one value.");
     return false;
  } else { 

     $.ajax({
            type: "POST",
            url: 'career_orientations_ajax.php?type=co&record_id='+recordid,
            data: $('#career_orientation_frm').serialize(),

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

    }

    function calculate_score(id,id1){

    var next_ques;
    var num = document.getElementById(id).value;


        if (num > 1){
          alert('Choose number 0 or 1'); 
          document.getElementById(id).value="";   
        return false;
    }else{

        if(num=="0") {
        next_ques=1;
        document.getElementById(id).value=0;
        document.getElementById(id1).value=1;

        } else {

        next_ques=0;
        document.getElementById(id1).value=0;
        document.getElementById(id).value=1;

        }

        
    }

}  


function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : event.keyCode;
    if ((charCode < 48 || charCode > 57))
        return false;

    return true;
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


</script>
<?php
include("includes/question_footer.php");
?>
