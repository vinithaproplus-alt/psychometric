<?php
include("includes/question_header.php");
session_start();


$actual_link = $_SERVER['REQUEST_URI'];
$request = explode('?', trim($actual_link,'/'));
$ucode=$request[1];

$total_question_sql = "SELECT id,question FROM interpersonal_needs_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

$check_code_sql="SELECT * FROM test_link WHERE test_code='IN' AND user_id='".$_SESSION['uid']."' AND invite_code='".$ucode."' ";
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


$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='IN' AND user_id='".$_SESSION['uid']."' ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);

if($check_test_row>$total_question_row) { ?>

    <div class="inner-block">
    <div class="blank">

        <div class="portlet-grid panel-success">
             <div class="panel-heading">
                  <h3 class="panel-title">Test Completed</h3>
              </div> 
              <div class="panel-body">
                 Test Already Completed.
              </div>
        </div>


    </div>
</div>

<?php } else {

if($check_test_row==0) { 
          $ins_question_sql = "SELECT id,question FROM interpersonal_needs_questions WHERE status='1' ";

    } else {
      $rqid=$check_test_row+1;
      $ins_question_sql = "SELECT id,question FROM interpersonal_needs_questions WHERE id='".$rqid."' AND status='1' ";
    }

    $ins_question_query = mysqli_query($con,$ins_question_sql);
    $ins_question_rs = mysqli_fetch_array($ins_question_query); 

     ?>

<div class="inner-block">
    <div class="blank">

       <!--<div class="timer-div">

        <div id="r"></div>

        </div>-->

        <img src="images/logo.png" class="logo-img">

        <div class="ajaxdiv"> 

        <h3 class="ins-title">Instructions for Interpersonal Relations Orientation-Behaviour.</h3>
        <div  class="note-txt">
        <p>For each statement below, decide which of the following answers best applies to you</p>

        <?php  if($ins_question_rs['id']>=1 && $ins_question_rs['id']<=16) { ?>
        <h5 class="note-msg">For statements 1 - 16:</h5>
        <p>1 = Usually; 2  = Often; 3 = Sometimes; 4 = Occasionally; 5 = Rarely; 6 = Never</p>
        <?php } ?>
        <?php if($ins_question_rs['id']>16 && $ins_question_rs['id']<=40) { ?>
        <h5 class="note-msg">For statements 17 - 40:</h5>
        <p>1 = Most people; 2 = Many people; 3 = Some people; 4 = A few people; 5 = One or two people; 6 = Nobody; </p>
        <?php } ?>
        <?php if($ins_question_rs['id']>40 && $ins_question_rs['id']<=54) { ?>
        <h5 class="note-msg">For statements 41 - 54:</h5>
        <p>1 = Usually; 2  = Often; 3 = Sometimes; 4 = Occasionally; 5 = Rarely; 6 = Never</p>
        <?php } ?>
     </div>


        <div class="question-panel">

          

            <?php
      
    if($check_test_row== $total_question_row) {

  $sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='test_complete' AND test_code='IN' AND user_id='".$_SESSION['uid']."' ";
  $sms_exist_query=mysqli_query($con,$sms_exist_sql);
  $sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {

$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2'  ";
$sms_settings_query=mysqli_query($con,$sms_settings_sql);
while($sms_settings_rs=mysqli_fetch_array($sms_settings_query)) { 
if($sms_settings_rs['test_complete']==1) { 
  $mobile_number=$sms_settings_rs['test_complete_no'];
  $sms_text="".ucfirst($_SESSION['flog_username'])." completed the test Interpersonal Needs : ";
  $sms_text.=$site_url. '/interpersonal_needs?' .$ucode;
  $message=$sms_text;
    send_sms($mobile_number,$message);

     $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', 'test_complete', '".$message."', 'IN', '".date('Y-m-d')."', '1')");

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
          $question_sql = "SELECT id,question FROM interpersonal_needs_questions WHERE status='1' ";

    } else {
      $rqid=$check_test_row+1;
      $question_sql = "SELECT id,question FROM interpersonal_needs_questions WHERE id='".$rqid."' AND status='1' ";
    }

    $question_query = mysqli_query($con,$question_sql);
    $question_rs = mysqli_fetch_array($question_query); 

    ?>

     <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title"> Statement <?php echo $question_rs['id']; ?> Of <?php echo $total_question_row; ?></h3>
              </div> 
              <div class="panel-body">


            <form method="post" name="interpersonal_needs_frm" id="interpersonal_needs_frm"> 

                  <table class="table table-hover border-top-none question-table" style="width: 50%;">
                    <tr><td><?php echo $question_rs['question']; ?> </td>
                    <td><input type="text" name="in_<?=$question_rs['id']?>" id="in_<?=$question_rs['id']?>" required onblur="return calculate_score('in_<?=$question_rs['id']?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="form-control">   </td></tr>
                  </table>
      
                        
        <div class="submit-btn-div">

<input type="hidden" class="btn" name="uniquecode" id="uniquecode" value="<?=$ucode?>">
<input type="button" class="btn btn-primary" name="interpersonal_needs_question" id="interpersonal_needs_question" value="Submit" onclick="validate_question('<?=$question_rs['id']?>')">
</div>


<div class="back-btn-div">
          <?php if($question_rs['id']!=1) { ?>
<input type="button" class="btn btn-warning" name="uniquecode" id="uniquecode" value="Back" onclick="back_question('<?=$question_rs['id']?>')">
<?php } ?>
</div>

</form>
</div>
</div>


<?php
    } // if close 
?>

</div>


               </div>
        </div>
    </div>
<?php } ?>

<?php
include("includes/question_footer.php");
?>


</div>

</div>
</div>


<style type="text/css">
  .question-panel {
    margin-top: 10px;
    margin-bottom: 120px;
}
</style>
<script type="text/javascript">

   function back_question(recordid) {
             
                 $.ajax({
            type: "POST",
            url: 'interpersonal_needs_ajax.php?type=back&record_id='+recordid,
            data: $('#interpersonal_needs_frm').serialize(),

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

     function validate_question(recordid) {

      if(document.getElementById('in_'+recordid).value=="") {
            alert("Please Enter a value.");
            return false;
        } else {
         if(document.getElementById('in_'+recordid).value>6 || document.getElementById('in_'+recordid).value==0) {
          alert("Please Enter a value 1 to 6.");
          document.getElementById('in_'+recordid).value="";
            return false;
         } else {

           $.ajax({
            type: "POST",
            url: 'interpersonal_needs_ajax.php?type=IN&record_id='+recordid,
            data: $('#interpersonal_needs_frm').serialize(),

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
        

    }
  

window.onload=function(){
  //$('#submit_question').click(function(){    
var start=Date.now(),r=document.getElementById('r');
(function f(){
 var diff=Date.now()-start,ns=(((3e5-diff)/3000)>>0),m=(ns/60)>>0,s=ns-m*60;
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
//});
}



function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : event.keyCode;
    if ((charCode < 48 || charCode > 57))
        return false;

    return true;
}

</script>

