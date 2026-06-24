<!--<div id="google_translate_element"></div>

<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
}
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>-->
<?php
include("includes/question_header.php");
session_start();


$actual_link = $_SERVER['REQUEST_URI'];
$request = explode('?', trim($actual_link,'/'));
$ucode=$request[1];

$total_question_sql = "SELECT id,question FROM inherent_personality_questions WHERE status='1' ";
$total_question_query=mysqli_query($con,$total_question_sql);
$total_question_row=mysqli_num_rows($total_question_query);
//$total_question_row=$total_question_rows/2;

$check_code_sql="SELECT * FROM test_link WHERE test_code='IP' AND user_id='".$_SESSION['uid']."' AND invite_code='".$ucode."' ";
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


$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='IP' AND user_id='".$_SESSION['uid']."' ";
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

        <h3>Natural Personality Assessment.</h3>
        <div  class="note-txt">             

        <p>1. This assessment presents you with a number of self-descriptive statements, each of which is followed by four different endings. Indicate the order in which each ending is characteristic of yourself. In the spaces beside each ending fill in the numbers as follows: Ext (Exactly = 4), Mst (Mostly = 3), Myb (May be = 2), Lst (Least = 1). </p>
        <p>2. For Ex: If Statement 1.A has been given a score of 4 then none of the remaining statements must be given a score of 4 again.</p>
      
       <h5 class="note-msg">Remember: Do not repeat any scores. The total score of A+B+C+D must be equal to 10.</h5>


     </div>
        <div class="question-panel">

            <div class="ajaxdiv"> 

                 <?php


            
       if($check_test_row==$total_question_row) { 

  $sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='test_complete' AND test_code='IP' AND user_id='".$_SESSION['uid']."' ";
  $sms_exist_query=mysqli_query($con,$sms_exist_sql);
  $sms_row=mysqli_num_rows($sms_exist_query);
    
    if($sms_row==0) {

$sms_settings_sql="SELECT * FROM  sms_option WHERE id='1' or id='2' ";
$sms_settings_query=mysqli_query($con,$sms_settings_sql);
while($sms_settings_rs=mysqli_fetch_array($sms_settings_query)) { 
if($sms_settings_rs['test_complete']==1) { 
  $mobile_number=$sms_settings_rs['test_complete_no'];
  $sms_text="".ucfirst($_SESSION['flog_username'])." completed the test Inherent Personality : ";
  $sms_text.=$site_url. '/inherent_personality?' .$ucode;
  $message=$sms_text;
    send_sms($mobile_number,$message);

     $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', 'test_complete', '".$message."', 'IP', '".date('Y-m-d')."', '1')");

  }
}
}       ?>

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
          $question_sql = "SELECT id,question,st_id FROM inherent_personality_questions WHERE st_id IN(1,2,3,4) AND status='1' LIMIT 0,4 ";

    } else {
      $rqid=$check_test_row+1;
      $rqid1=$check_test_row-1;
       $question_sql = "SELECT id,question,st_id FROM inherent_personality_questions WHERE st_id IN(1,2,3,4)  AND status='1' LIMIT ".$check_test_row.",4  ";
    }

    $question_query = mysqli_query($con,$question_sql);





    ?>

    <div class="portlet-grid panel-primary">
             <div class="panel-heading">
                  <h3 class="panel-title">Statement <?php if($check_test_row==0) { echo "1"; } else { echo ($check_test_row/4)+1; } ?> of <?php echo $total_question_row/4; ?></h3>
              </div> 
              <div class="panel-body">

                

            <form method="post" name="inherent_personality_frm" id="inherent_personality_frm">


          

                <table class="table table-hover border-top-none">

                  
                  <?php 

                $heading_id=($check_test_row/4)+1;

                $question_heading_sql="SELECT * FROM  inherent_personality_questions_heading WHERE id='".$heading_id."' ";
                $question_heading_query=mysqli_query($con,$question_heading_sql);
                $question_heading_rs=mysqli_fetch_array($question_heading_query); ?>

                <tr><td><strong><?=$heading_id;?> . <?=$question_heading_rs['statement']; ?></strong></td></tr>


            <?php
            
            while($question_rs=mysqli_fetch_array($question_query)) {



            //echo $sno;
               

                if($question_rs['st_id']=='1') {

                    $idv=$question_rs['id']+1; ?>
                <tr>
                    <td><?=$question_rs['question']?></td>
                    <td> 
                    <input type="text" name="apex1_<?=$question_rs['id']?>" id="apex1_<?=$question_rs['id']?>" required onblur="return calculate_score_ext('apex1_<?=$question_rs['id']?>','apmst1_<?=$question_rs['id']?>','apmy1_<?=$question_rs['id']?>','aplst1_<?=$question_rs['id']?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                    <input type="text" name="apmst1_<?=$question_rs['id']?>" id="apmst1_<?=$question_rs['id']?>" required onblur="return calculate_score_most('apex1_<?=$question_rs['id']?>','apmst1_<?=$question_rs['id']?>','apmy1_<?=$question_rs['id']?>','aplst1_<?=$question_rs['id']?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                    <input type="text" name="apmy1_<?=$question_rs['id']?>" id="apmy1_<?=$question_rs['id']?>" required onblur="return calculate_score_my('apex1_<?=$question_rs['id']?>','apmst1_<?=$question_rs['id']?>','apmy1_<?=$question_rs['id']?>','aplst1_<?=$question_rs['id']?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                    <input type="text" name="aplst1_<?=$question_rs['id']?>" id="aplst1_<?=$question_rs['id']?>" required onblur="return calculate_score_lst('apex1_<?=$question_rs['id']?>','apmst1_<?=$question_rs['id']?>','apmy1_<?=$question_rs['id']?>','aplst1_<?=$question_rs['id']?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box">              
                    </td>
                    </tr>
                       
<?php } ?>




<?php if($question_rs['st_id']=='2') {

$idv1=$question_rs['id']-1;
 ?>
                <tr>
                    <td><?=$question_rs['question']?></td>
                    <td> 

                    <input type="text" name="apex2_<?=$idv1?>" id="apex2_<?=$idv1?>" required onblur="return calculate_score_ext('apex2_<?=$idv1?>','apmst2_<?=$idv1?>','apmy2_<?=$idv1?>','aplst2_<?=$idv1?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                    <input type="text" name="apmst2_<?=$idv1?>" id="apmst2_<?=$idv1?>" required onblur="return calculate_score_most('apex2_<?=$idv1?>','apmst2_<?=$idv1?>','apmy2_<?=$idv1?>','aplst2_<?=$idv1?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                    <input type="text" name="apmy2_<?=$idv1?>" id="apmy2_<?=$idv1?>" required onblur="return calculate_score_my('apex2_<?=$idv1?>','apmst2_<?=$idv1?>','apmy2_<?=$idv1?>','aplst2_<?=$idv1?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                    <input type="text" name="aplst2_<?=$idv1?>" id="aplst2_<?=$idv1?>" required onblur="return calculate_score_lst('apex2_<?=$idv1?>','apmst2_<?=$idv1?>','apmy2_<?=$idv1?>','aplst2_<?=$idv1?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box">
                    
                    </td>
                    </tr>


                       
<?php } ?>



<?php if($question_rs['st_id']=='3') {

$idv2=$question_rs['id']-2;
 ?>
                <tr>
                    <td><?=$question_rs['question']?></td>
                    <td>               
                        <input type="text" name="apex3_<?=$idv1?>" id="apex3_<?=$idv1?>" required onblur="return calculate_score_ext('apex3_<?=$idv2?>','apmst3_<?=$idv2?>','apmy3_<?=$idv2?>','aplst3_<?=$idv2?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                    <input type="text" name="apmst3_<?=$idv1?>" id="apmst3_<?=$idv1?>" required onblur="return calculate_score_most('apex3_<?=$idv2?>','apmst3_<?=$idv2?>','apmy3_<?=$idv2?>','aplst3_<?=$idv2?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                    <input type="text" name="apmy3_<?=$idv1?>" id="apmy3_<?=$idv1?>" required onblur="return calculate_score_my('apex3_<?=$idv2?>','apmst3_<?=$idv2?>','apmy3_<?=$idv2?>','aplst3_<?=$idv2?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                    <input type="text" name="aplst3_<?=$idv1?>" id="aplst3_<?=$idv1?>" required onblur="return calculate_score_lst('apex3_<?=$idv2?>','apmst3_<?=$idv2?>','apmy3_<?=$idv2?>','aplst3_<?=$idv2?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box">
                    </td>
                    </tr>

              
<?php } ?>


<?php if($question_rs['st_id']=='4') {

$idv3=$question_rs['id']-3;
 ?>
                <tr>
                    <td><?=$question_rs['question']?></td>
                    <td> 

                    <input type="text" name="apex4_<?=$idv1?>" id="apex4_<?=$idv1?>" required onblur="return calculate_score_ext('apex4_<?=$idv3?>','apmst4_<?=$idv3?>','apmy4_<?=$idv3?>','aplst4_<?=$idv3?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                    <input type="text" name="apmst4_<?=$idv1?>" id="apmst4_<?=$idv1?>" required onblur="return calculate_score_most('apex4_<?=$idv3?>','apmst4_<?=$idv3?>','apmy4_<?=$idv3?>','aplst4_<?=$idv3?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                    <input type="text" name="apmy4_<?=$idv1?>" id="apmy4_<?=$idv1?>" required onblur="return calculate_score_my('apex4_<?=$idv3?>','apmst4_<?=$idv3?>','apmy4_<?=$idv3?>','aplst4_<?=$idv3?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box"> 

                    <input type="text" name="aplst4_<?=$idv1?>" id="aplst4_<?=$idv1?>" required onblur="return calculate_score_lst('apex4_<?=$idv3?>','apmst4_<?=$idv3?>','apmy4_<?=$idv3?>','aplst4_<?=$idv3?>')" maxlength="1" onkeypress="return isNumberKey(event)" class="score-box">

                    </td>
                    </tr>



                       
<?php } ?>





<?php $sno++; } 

if($check_test_row==0) { 
          $question_sql = "SELECT id,question,st_id FROM acquired_personality WHERE st_id IN(1,2,3,4) AND status='1' LIMIT 0,4";

    } else {
      $rqid=$check_test_row+1;
      $rqid1=$check_test_row-1;
      $question_sql = "SELECT id,question,st_id FROM acquired_personality WHERE st_id IN(1,2,3,4) AND status='1' LIMIT ".$check_test_row.",4 ";
    }

 $question_query = mysqli_query($con,$question_sql);
 $single_question_rs=mysqli_fetch_array($question_query);


 ?>

</table>

<div class="submit-btn-div">

<input type="hidden" class="btn" name="uniquecode" id="uniquecode" value="<?=$ucode?>">
<input type="button" class="btn btn-primary" name="inherent_personality_questions" value="Submit" onclick="submit_question('<?=$single_question_rs['id']?>')">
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
            url: 'inherent_personality_ajax.php?type=back&record_id='+recordid,
            data: $('#inherent_personality_frm').serialize(),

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

  if(((document.getElementById('apex1_'+recordid+'').value=="") && (document.getElementById('apmst1_'+recordid+'').value=="") && (document.getElementById('apmy1_'+recordid+'').value=="") && (document.getElementById('aplst1_'+recordid+'').value=="")) || ((document.getElementById('apex2_'+recordid+'').value=="") && (document.getElementById('apmst2_'+recordid+'').value=="") && (document.getElementById('apmy2_'+recordid+'').value=="") && (document.getElementById('aplst2_'+recordid+'').value=="")) || ((document.getElementById('apex3_'+recordid+'').value=="") && (document.getElementById('apmst3_'+recordid+'').value=="") && (document.getElementById('apmy3_'+recordid+'').value=="") && (document.getElementById('aplst3_'+recordid+'').value=="")) || ((document.getElementById('apex4_'+recordid+'').value=="") && (document.getElementById('apmst4_'+recordid+'').value=="") && (document.getElementById('apmy4_'+recordid+'').value=="") && (document.getElementById('aplst4_'+recordid+'').value==""))) {

     alert("Please enter a value.");
     return false;
  } else { 

     $.ajax({
            type: "POST",
            url: 'inherent_personality_ajax.php?type=ip&record_id='+recordid,
            data: $('#inherent_personality_frm').serialize(),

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

    var next_ques;
    var num = document.getElementById(id1).value;

       if(num!="") { 

        if (num > 4 || num == 0 || num < 4){
          alert('Choose number only 4'); 
          document.getElementById(id1).value="";
          document.getElementById(id2).value="";  
          document.getElementById(id3).value="";  
          document.getElementById(id4).value="";     
        return false;
    } else{

    document.getElementById(id2).value="";
    document.getElementById(id3).value="";
    document.getElementById(id4).value="";


        if(document.getElementById(id1).value==4) { 
            var res = id1.split("_");
            var other_id=res[0].slice(-1);


            if(other_id==1) {            
             document.getElementById('apex2_'+res[1]).value = "";
             document.getElementById('apex3_'+res[1]).value = "";
             document.getElementById('apex4_'+res[1]).value = "";
            }
            if(other_id==2) {  
             document.getElementById('apex1_'+res[1]).value = "";
             document.getElementById('apex3_'+res[1]).value = "";
             document.getElementById('apex4_'+res[1]).value = "";
            }
            if(other_id==3) { 
             document.getElementById('apex2_'+res[1]).value = "";
             document.getElementById('apex1_'+res[1]).value ="";
             document.getElementById('apex4_'+res[1]).value = "";
            }
            if(other_id==4) {   
             document.getElementById('apex1_'+res[1]).value = "";
             document.getElementById('apex2_'+res[1]).value = "";
             document.getElementById('apex3_'+res[1]).value = "";
            }
            //alert('apex'+other_id+'_'+1);
        document.getElementById(id2).value="";
        document.getElementById(id3).value=""; 
        document.getElementById(id4).value="";  
        return true;
    }

    
    }
}

} 


function calculate_score_most(id1,id2,id3,id4){

    
       var next_ques;
      var num = document.getElementById(id2).value;

      if(num!="") { 

        if (num > 3 || num == 0 || num < 3){
          alert('Choose number only 3'); 
          document.getElementById(id2).value="";
          document.getElementById(id1).value="";  
          document.getElementById(id3).value="";  
          document.getElementById(id4).value="";    
        return false;
    }else{


    document.getElementById(id1).value="";
    document.getElementById(id3).value="";
    document.getElementById(id4).value=""; 
       
    if(document.getElementById(id2).value==3) { 
      var res = id2.split("_");
      var other_id=res[0].slice(-1);  


       if(other_id==1) {               
             document.getElementById('apmst2_'+res[1]).value = "";
             document.getElementById('apmst3_'+res[1]).value = "";
             document.getElementById('apmst4_'+res[1]).value = "";
            }
            if(other_id==2) { 
             document.getElementById('apmst1_'+res[1]).value = "";
             document.getElementById('apmst3_'+res[1]).value = "";
             document.getElementById('apmst4_'+res[1]).value = "";
            }
            if(other_id==3) {               
             document.getElementById('apmst2_'+res[1]).value = "";
             document.getElementById('apmst1_'+res[1]).value = "";
             document.getElementById('apmst4_'+res[1]).value = "";
            }
            if(other_id==4) {               
             document.getElementById('apmst1_'+res[1]).value = "";
             document.getElementById('apmst2_'+res[1]).value = "";
             document.getElementById('apmst3_'+res[1]).value = "";
            }       

        document.getElementById(id4).value="";
        document.getElementById(id3).value="";
        document.getElementById(id1).value=""; 
        return true;
    }
       
    }
}

} 


function calculate_score_my(id1,id2,id3,id4){

    

    var next_ques;
    var num = document.getElementById(id3).value;

    if(num!="") { 

        if (num > 2 || num == 0 || num < 2){
          alert('Choose number only 2'); 
          document.getElementById(id3).value=""; 
          document.getElementById(id2).value="";  
          document.getElementById(id1).value="";  
          document.getElementById(id4).value="";   
        return false;
    }else{

    document.getElementById(id1).value="";
    document.getElementById(id2).value="";
    document.getElementById(id4).value="";  

    if(document.getElementById(id3).value==3) { 
        var res = id3.split("_");
        var other_id=res[0].slice(-1); 

        if(other_id==1) {               
             document.getElementById('apmy2_'+res[1]).value = "";
             document.getElementById('apmy3_'+res[1]).value = "";
             document.getElementById('apmy4_'+res[1]).value = "";
            }
            if(other_id==2) {               
             document.getElementById('apmy1_'+res[1]).value = "";
             document.getElementById('apmy3_'+res[1]).value = "";
             document.getElementById('apmy4_'+res[1]).value = "";
            }
            if(other_id==3) {               
             document.getElementById('apmy2_'+res[1]).value = "";
             document.getElementById('apmy1_'+res[1]).value = "";
             document.getElementById('apmy4_'+res[1]).value = "";
            }
            if(other_id==4) {               
             document.getElementById('apmy1_'+res[1]).value = "";
             document.getElementById('apmy2_'+res[1]).value = "";
             document.getElementById('apmy3_'+res[1]).value = "";
            }
        document.getElementById(id1).value="";
        document.getElementById(id2).value="";
        document.getElementById(id4).value="";
        return true;
    }  
        
    }
}

} 

function calculate_score_lst(id1,id2,id3,id4){
       var next_ques;
    var num = document.getElementById(id4).value;

    if(num!="") { 

        if (num > 1 || num == 0 || num < 1){
          alert('Choose number only 1'); 
          document.getElementById(id4).value="";
          document.getElementById(id2).value="";  
          document.getElementById(id3).value="";  
          document.getElementById(id1).value="";    
        return false;
    }else{

    document.getElementById(id1).value="";
    document.getElementById(id2).value="";
    document.getElementById(id3).value="";  

    if(document.getElementById(id4).value==1) { 
        var res = id4.split("_");
      var other_id=res[0].slice(-1); 

      if(other_id==1) {               
             document.getElementById('aplst2_'+res[1]).value = "";
             document.getElementById('aplst3_'+res[1]).value ="";
             document.getElementById('aplst4_'+res[1]).value = "";
            }
            if(other_id==2) {               
             document.getElementById('aplst1_'+res[1]).value = "";
             document.getElementById('aplst3_'+res[1]).value = "";
             document.getElementById('aplst4_'+res[1]).value = "";
            }
            if(other_id==3) {               
             document.getElementById('aplst1_'+res[1]).value = "";
             document.getElementById('aplst2_'+res[1]).value ="";
             document.getElementById('aplst4_'+res[1]).value ="";
            }
            if(other_id==4) {               
             document.getElementById('aplst1_'+res[1]).value ="";
             document.getElementById('aplst2_'+res[1]).value = "";
             document.getElementById('aplst3_'+res[1]).value = "";
            }

        document.getElementById(id2).value="";
        document.getElementById(id3).value="";
        document.getElementById(id1).value="";
        return true;
    }
        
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
<?php
include("includes/question_footer.php");
?>
