<?php
include("includes/question_header.php");
session_start();


$actual_link = $_SERVER['REQUEST_URI'];
$request = explode('?', trim($actual_link,'/'));
$ucode=$request[1];

$total_question_sql = "SELECT id,question FROM kolb_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
//$total_question_row=$total_question_rows/2;

$check_code_sql="SELECT * FROM test_link WHERE test_code='KLS' AND user_id='".$_SESSION['uid']."' AND invite_code='".$ucode."' ";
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


$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='KLS' AND user_id='".$_SESSION['uid']."' ";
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


        <h3>Instructions for Learning Style Inventor.</h3>
        <div  class="note-txt">             

        <p>1. It will take 30-45 minutes to complete the Learning Style Inventory and develop your
Learning Style Profiles. As you complete the Learning Style Inventory remember that there are no right
or wrong answers. The Inventory gives you an idea of how you learn; it does not evaluate your learning
ability.</p>
        <p>2. Assign a 4 to the word which best characterizes your learning style, a 3 to the next best, a 2 to the next, and a 1 to the least characteristic word. Assign a different number to each of the four words</p>
      
       <h5 class="note-msg">Remember: Do not repeat any scores. The total score of A+B+C+D must be equal to 10.</h5>


     </div>
        <div class="question-panel">

            <div class="ajaxdiv"> 

                 <?php


            
       if($check_test_row== $total_question_row) {

  $sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='test_complete' AND test_code='KLS' AND user_id='".$_SESSION['uid']."' ";
  $sms_exist_query=mysqli_query($con,$sms_exist_sql);
  $sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {

$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2'  ";
$sms_settings_query=mysqli_query($con,$sms_settings_sql);
while($sms_settings_rs=mysqli_fetch_array($sms_settings_query)) { 
if($sms_settings_rs['test_complete']==1) { 
  $mobile_number=$sms_settings_rs['test_complete_no'];
  $sms_text="".ucfirst($_SESSION['flog_username'])." completed the test Kolb Learning Style : ";
  $sms_text.=$site_url. '/kolb_learninf_style?' .$ucode;
  $message=$sms_text;
    send_sms($mobile_number,$message);

     $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', 'test_complete', '".$message."', 'AP', '".date('Y-m-d')."', '1')");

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
          $question_sql = "SELECT id,question,st_id FROM kolb_questions WHERE st_id IN(1,2,3,4) AND status='1' LIMIT 0,4 ";

    } else {
      $rqid=$check_test_row+1;
      $rqid1=$check_test_row-1;
       $question_sql = "SELECT id,question,st_id FROM kolb_questions WHERE st_id IN(1,2,3,4)  AND status='1' LIMIT ".$check_test_row.",4  ";
    }

    $question_query = mysqli_query($con,$question_sql);

    ?>

    <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title">Statement <?php if($check_test_row==0) { echo "1"; } else { echo ($check_test_row/4)+1; } ?> of <?php echo $total_question_row/4; ?></h3>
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
<input type="button" class="btn btn-primary" name="kolb_question" id="kolb_question" value="Submit" onclick="submit_question('<?=$single_question_rs['id']?>')">
</div>


 <div class="back-btn-div">
          <?php if($single_question_rs['id']!=1) { ?>
<input type="button" class="btn btn-warning" name="uniquecode" id="uniquecode" value="Back" onclick="back_question('<?=$check_test_row?>')">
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
    margin-bottom: 120px;
}
@media (min-width: 1025px) and (max-width: 1280px) {
.score-box { width: 90%; }
}
@media (min-width: 320px) and (max-width: 480px) {
  .score-box { width: auto;    margin-bottom: 7px; }
  }
</style>

<script type="text/javascript">

  function back_question(recordid) {
             
            $.ajax({
            type: "POST",
            url: 'kolb_learninf_style_ajax.php?type=back&record_id='+recordid,
            data: $('#kolb_learninf_style_frm').serialize(),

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

      //alert(recordid);

  if((document.getElementById('apex1_'+recordid+'').value=="")  || (document.getElementById('apex2_'+recordid+'').value=="")  || (document.getElementById('apex3_'+recordid+'').value=="") || (document.getElementById('apex4_'+recordid+'').value=="") ) {

     alert("Please enter a value.");
     return false;
  } else { 

     $.ajax({
            type: "POST",
            url: 'kolb_learninf_style_ajax.php?type=kls&record_id='+recordid,
            data: $('#kolb_learninf_style_frm').serialize(),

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


    function calculate_score_ext(id1,id2,id3,id4){

    var num1 = document.getElementById(id1).value;
    var num2 = document.getElementById(id2).value;
    var num3 = document.getElementById(id3).value;
    var num4 = document.getElementById(id4).value;


       if(num1!="") {

        
        if ((num1 > 4 || num1 == 0)){
          alert('Choose number from 1 to 4'); 
         document.getElementById(id1).value="";
          document.getElementById(id2).value="";  
          document.getElementById(id3).value="";  
          document.getElementById(id4).value="";    
        return false;
    } else{
 
  
        if(document.getElementById(id1).value==4) {
          //alert(id1);alert(id2);alert(id3);alert(id4);
        if(document.getElementById(id2).value==4 || document.getElementById(id3).value==4 || document.getElementById(id4).value==4) { 
        document.getElementById(id2).value="";           
        document.getElementById(id3).value=""; 
        document.getElementById(id4).value=""; 
      }
        } 
        if(document.getElementById(id1).value==3) {
        if(document.getElementById(id2).value==3 || document.getElementById(id3).value==3 || document.getElementById(id4).value==3) { 
        document.getElementById(id2).value="";           
        document.getElementById(id3).value=""; 
        document.getElementById(id4).value=""; 
      }
        } 
        if(document.getElementById(id1).value==2) {
        if(document.getElementById(id2).value==2 || document.getElementById(id3).value==2 || document.getElementById(id4).value==2) { 
        document.getElementById(id2).value="";           
        document.getElementById(id3).value=""; 
        document.getElementById(id4).value=""; 
      }
        } 
        if(document.getElementById(id1).value==1) {
        if(document.getElementById(id2).value==1 || document.getElementById(id3).value==1 || document.getElementById(id4).value==1) { 
        document.getElementById(id2).value="";           
        document.getElementById(id3).value=""; 
        document.getElementById(id4).value=""; 
      }
        } 
        return true;
    }

    
    }
}


function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : event.keyCode;
    if ((charCode < 48 || charCode > 57))
        return false;

    return true;
}


</script>

