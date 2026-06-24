<?php
include("includes/question_header.php");
session_start();


$actual_link = $_SERVER['REQUEST_URI'];
$request = explode('?', trim($actual_link,'/'));
$ucode=$request[1];

$total_question_sql = "SELECT id,question FROM vak_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
//$total_question_row=$total_question_rows/2;


$check_code_sql="SELECT * FROM test_link WHERE test_code='VAK' AND user_id='".$_SESSION['uid']."' AND invite_code='".$ucode."' ";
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

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='VAK' AND user_id='".$_SESSION['uid']."' ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);


if($check_test_row>$total_question_row) { ?>

    <div class="portlet-grid panel-success">
             <div class="panel-heading">
                  <h3 class="panel-title">Test Completed</h3>
              </div> 
              <div class="panel-body">
                 Test Already Completed.
              </div>
        </div>

<?php } else { ?>

<div class="inner-block">
    <div class="blank">

        <!--<div class="timer-div">

        <div id="r"></div>

         </div>-->

         <img src="images/logo.png" class="logo-img">


        <h3 class="ins-title">Instructions for VAK Learning Style Assessment.</h3>
        <div  class="note-txt">
        <p>1.  As you work through the test, choose either A, B, or C for each question. Choose quickly
– go with your first impression.  </p>
        <p> 2. Choose the one you like, the one that catchesyour attention, the one that appeals to you - the one you feel a comfort or familiarity with. </p>


     </div>
        <div class="question-panel">

           <div class="ajaxdiv"> 

            <?php


            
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
  $sms_text="".ucfirst($_SESSION['flog_username'])." completed the test VAK Learning Style : ";
  $sms_text.=$site_url. '/val?' .$ucode;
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
          $question_sql = "SELECT id,question,st_id FROM vak_questions WHERE st_id IN(1,2,3) AND status='1' LIMIT 0,3 ";

    } else {
      $rqid=$check_test_row+1;
      $rqid1=$check_test_row-1;
       $question_sql = "SELECT id,question,st_id FROM vak_questions WHERE st_id IN(1,2,3)  AND status='1' LIMIT ".$check_test_row.",3  ";
    }

    $question_query = mysqli_query($con,$question_sql);

    $question_main_sql = "SELECT id,question FROM vak_main_questions WHERE id='".(($check_test_row/3)+1)."' AND status='1' ";
    $question_main_query = mysqli_query($con,$question_main_sql);
    $question_main_rs=mysqli_fetch_array($question_main_query)

    ?>

    <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title">Statement <?php if($check_test_row==0) { echo "1"; } else { echo ($check_test_row/3)+1; } ?> of <?php echo $total_question_row/3; ?></h3>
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
<input type="button" class="btn btn-primary" name="vak_question" id="vak_question" value="Submit" onclick="submit_question('<?=$single_question_rs['id']?>')">
</div>


 <div class="back-btn-div">
          <?php if($single_question_rs['id']!=1) { ?>
<input type="button" class="btn btn-warning" name="back_btn" id="back_btn" value="Back" onclick="back_question('<?=$check_test_row?>')">
<?php } ?>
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
            url: 'vak_ajax.php?type=back&record_id='+recordid,
            data: $('#vak_frm').serialize(),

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

  if (document.getElementById("vak1_"+recordid+"").checked==false && document.getElementById("vak2_"+recordid+"").checked==false && document.getElementById("vak3_"+recordid+"").checked==false) {

     alert("Please choose any one option.");
     return false;
  } else { 

     $.ajax({
            type: "POST",
            url: 'vak_ajax.php?type=vak&record_id='+recordid,
            data: $('#vak_frm').serialize(),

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

    function calculate_score(id,id1){
    var next_ques;
    var num = document.getElementById(id).value;

    //alert(num);

        if (num > 3){
          alert('Choose number 0 to 3'); 
          document.getElementById(id).value=""; 
          document.getElementById(id1).value="";   
        return false;
    }else{

        if(num=="") {
        next_ques=3;
        document.getElementById(id).value=0;
        document.getElementById(id1).value=3;

        } else {
         // alert(id1);

        next_ques=3-document.getElementById(id).value;
        document.getElementById(id1).value=next_ques;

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
<style type="text/css">
  .list-group-item { line-height: 35px; }
</style>

<?php
include("includes/question_footer.php");
?>
