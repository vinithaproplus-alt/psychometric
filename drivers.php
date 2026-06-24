<?php
include("includes/question_header.php");
session_start();


$actual_link = $_SERVER['REQUEST_URI'];
$request = explode('?', trim($actual_link,'/'));
$ucode=$request[1];

$total_question_sql = "SELECT id,question FROM drivers_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);

$check_code_sql="SELECT * FROM test_link WHERE test_code='DR' AND user_id='".$_SESSION['uid']."' AND invite_code='".$ucode."' ";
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


$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='DR' AND user_id='".$_SESSION['uid']."' ";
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
          $ins_question_sql = "SELECT id,question FROM drivers_questions WHERE status='1' ";

    } else {
      $rqid=$check_test_row+1;
      $ins_question_sql = "SELECT id,question FROM drivers_questions WHERE id='".$rqid."' AND status='1' ";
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


        <h3 class="ins-title">Instructions for identify your drivers.</h3>
        <div  class="note-txt">
        <p>Indicate your answer only after reading the comments before scoring wherever mentioned</p>

        <?php  if($ins_question_rs['id']>=1 && $ins_question_rs['id']<=22) { ?>
        <h5 class="note-msg">From Questions 1-22  : </h5>
        <p>5 = Almost always  4 = Frequently  3 = Usually  2 = Occasionally  1 = Rarely</p>
      <?php } ?>

      <?php if($ins_question_rs['id']>22 && $ins_question_rs['id']<=26) { ?>
        <h5 class="note-msg">For statements 23 - 26:</h5>
        <p>5 = Never  4 = Rarely  3 = Sometimes  2 = Usually  1 = Almost always </p>
        <?php } ?>

        <?php if($ins_question_rs['id']>26 && $ins_question_rs['id']<=34) { ?>
        <h5 class="note-msg">For statements 27 - 34:</h5>
        <p>5 = On almost all occasions  4 = On most occasions  3 = On some occasions  2 = On few occasions  1 = Seldom</p>
        <?php } ?>

        <?php if($ins_question_rs['id']==35 || $ins_question_rs['id']==36 ) { ?>
          <h5 class="note-msg">For statements 35 - 36:</h5>
        <p>5 = To a great extent  4 = To a considerable extent  3 = To some extent 2 = To a fair extent  1 = To a very little extent</p>
        <?php } ?>

        <?php if($ins_question_rs['id']==37) { ?>
          <h5 class="note-msg">For statements 37 :</h5>
        <p> 5 = Strongly dislike  4 = Dislike  3 = Neither like nor Dislike   2 = Like  1 = Strongly like</p>
        <?php } ?>

       <?php if($ins_question_rs['id']==38) { ?>
        <h5 class="note-msg">For statements 38:</h5>
        <p>5 = Seldom  4 = On few occasions  3 = On some occasions  2 = On most occasions 1 = On almost all occasions</p>
        <?php } ?>

        <?php if($ins_question_rs['id']==39) { ?>
          <h5 class="note-msg">For statements 39:</h5>
        <p>5 = Almost all the information  4 = Most of the information  3 = Sufficient Information 2 = Moderate information  
1 = Limited information</p>
      <?php } ?>

        <?php if($ins_question_rs['id']==40) { ?>
          <h5 class="note-msg">For statements 40:</h5>
        <p>5 = Yes, strongly believe  4 = Yes, believe  3 = Neither believe nor disbelieve  2 = No, do not believe 1 = Strongly disbelieve</p>
        <?php } ?>

          


     </div>
        <div class="question-panel">


            <?php
      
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
    $question_rs = mysqli_fetch_array($question_query); 

    ?>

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





<script type="text/javascript">

    function back_question(recordid) {
             
                 $.ajax({
            type: "POST",
            url: 'drivers_ajax.php?type=back&record_id='+recordid,
            data: $('#drivers_question_frm').serialize(),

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

      if(document.getElementById('dr_'+recordid).value=="") {
            alert("Please Enter a value.");
            return false;
        } else {
         if(document.getElementById('dr_'+recordid).value>5 || document.getElementById('dr_'+recordid).value==0) {
          alert("Please Enter a value 1 to 5.");
          document.getElementById('dr_'+recordid).value="";
            return false;
         } else {

           $.ajax({
            type: "POST",
            url: 'drivers_ajax.php?type=DR&record_id='+recordid,
            data: $('#drivers_question_frm').serialize(),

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

