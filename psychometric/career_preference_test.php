<?php
include("includes/question_header.php");
session_start();


$actual_link = $_SERVER['REQUEST_URI'];
$request = explode('?', trim($actual_link,'/'));
$ucode=$request[1];

$check_test_sql="SELECT * FROM test_score_pref WHERE test_id='CP1' AND user_id='".$_SESSION['uid']."' AND status='1' ";
$check_test_query=mysqli_query($con,$check_test_sql);
$check_test_row=mysqli_num_rows($check_test_query);
if($check_test_row<0) { ?>

    <div class="inner-block">
    <div class="blank">
        <h3>Test Already Completed.</h3>
    </div>
</div>

<?php } else { 

    if($_SESSION['questions']=="") {
   $session_query = "SELECT question FROM pref_questions WHERE status='1' ";
    $statement = mysqli_query($con,$session_query);
    while($session_question = mysqli_fetch_array($statement) ) { 

    $sessionquestions[] = $session_question['question'];
}

$_SESSION['questions']=$sessionquestions;

 $_SESSION['counter'] = 0;
}



if($_POST['question']=="Submit") {

    $i=$_SESSION['counter']+1;

     if($_POST['q1_'.$i]!="") {

    $exist_sql="SELECT * FROM test_score_pref WHERE user_id='".$_SESSION['uid']."' AND test_id='CP1' AND qid='".$i."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $row=mysqli_num_rows($exist_query);

 if($row==0) {
  $sql="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('".$_SESSION['uid']."','CP1','".$i."','".$_POST['q1_'.$i]."','1')"; 
    $query=mysqli_query($con,$sql);
}
}

    $_SESSION['counter']++;

}

?>

<div class="inner-block">
    <div class="blank">

        <div class="alert alert-success">

        <div id="r"></div>

    </div>


    	<h3>Instructions for Career Preference.</h3>
        <div  class="note-txt">
        <p>1. Read each statement. </p>
        <p> 2. Choose 1 (= True) if you agree with the statement, Else choose 0 (= False) if you disagree with the Statement</p>
         <h5 class="note-msg">Remember: There are no wrong answers!</h5>

          


     </div>
    	<div class="blankpage-main" style="margin-top: -11px;">

            <?php
            
       $question = $_SESSION['questions'][$_SESSION['counter']];
    if(empty($question)) {
        echo "FINISHED ALL QUESTIONS";
    } else {
?>


    		<form method="post" name="career_preference_frm" id="career_preference_frm">       
    
    	
                        <label> <?php $qs=$_SESSION['counter']+1; echo $qs. ": " . $question; ?></label>

                        <div class="funkyradio"> 


                                           <div class="funkyradio-success">
            <input type="radio" name="q1_<?=$qs?>" id="q1_<?=$qs?>" required value="1" />
            <label for="q1_<?=$qs?>">True</label>
        </div>

          <div class="funkyradio-danger">
            <input type="radio" name="q1_<?=$qs?>" id="q2_<?=$qs?>" value="0" />
            <label for="q2_<?=$qs?>">False</label>
        </div>

        </div>

        <div class="submit-btn-div">

<input type="hidden" class="btn" name="uniquecode" id="uniquecode" value="<?=$ucode?>">
<input type="submit" class="btn btn-primary" name="question" value="Submit">
</div>

</form>


<?php
    } // if close 
?>




                 <!-- </div>
    	</div>
    </div>-->
<?php } ?>

<?php
//include("includes/dashboard_footer.php");
?>


<script type="text/javascript">
window.onload=function(){

var start=Date.now(),r=document.getElementById('r');
(function f(){
 var diff=Date.now()-start,ns=(((3e5-diff)/1000)>>0),m=(ns/60)>>0,s=ns-m*60;
 r.textContent="You have :  "+m+' mins : '+((''+s).length>1?'':'0')+s+' secs left';
 if(diff>(3e5)){start=Date.now()}

 var myTimeout = setTimeout(f,1000);

if((m==00)&&(s==00)) {
  clearTimeout(myTimeout);
  document.getElementById('career_preference_frm').submit();
}

})();

}

</script>

