<?php
include("includes/dashboard_header.php");
session_start();
?>



<div class="inner-block">
    <div class="blank">
    	<h3>THE INJUNCTIONS SCALE</h3>
    	<div class="blankpage-main">
            
            <div class="table_responsive"> 

             <?php

            $csql="SELECT * FROM injunctions_questions WHERE category='d1' ";
            $cquery=mysqli_query($con,$csql);


            $csql1="SELECT * FROM injunctions_questions WHERE category='d2' ";
            $cquery1=mysqli_query($con,$csql1);

             $csql2="SELECT * FROM injunctions_questions WHERE category='d3' ";
             $cquery2=mysqli_query($con,$csql2);


             $csql3="SELECT * FROM injunctions_questions WHERE category='d4' ";
             $cquery3=mysqli_query($con,$csql3);


             $csql4="SELECT * FROM injunctions_questions WHERE category='d5' ";
             $cquery4=mysqli_query($con,$csql4);

             $csql5="SELECT * FROM injunctions_questions WHERE category='d6' ";
             $cquery5=mysqli_query($con,$csql5);

             $csql6="SELECT * FROM injunctions_questions WHERE category='d7' ";
             $cquery6=mysqli_query($con,$csql6);

             $csql7="SELECT * FROM injunctions_questions WHERE category='d8' ";
             $cquery7=mysqli_query($con,$csql7);

             $csql8="SELECT * FROM injunctions_questions WHERE category='d9' ";
             $cquery8=mysqli_query($con,$csql8);

             $csql9="SELECT * FROM injunctions_questions WHERE category='d10' ";
             $cquery9=mysqli_query($con,$csql9);

             $csql10="SELECT * FROM injunctions_questions WHERE category='d11' ";
             $cquery10=mysqli_query($con,$csql10);

             $csql11="SELECT * FROM injunctions_questions WHERE category='d12' ";
             $cquery11=mysqli_query($con,$csql11);


           ?>       

    <div class="rTable table table-striped table-hover table-bordered">
    

   <div class="rTableRow career-pre-exist">  

   <div class="rTableHead"><strong>Don't Be or  Don’t exist</strong></div>              

   <?php while ($crs = mysqli_fetch_array($cquery)) { 

            $score_sql="SELECT * FROM test_score_pref WHERE test_id='INJ' AND user_id='".$_SESSION['uid']."' AND qid='".$crs['id']."' ";
            $score_query=mysqli_query($con,$score_sql);
            $score_rs=mysqli_fetch_array($score_query); 
            $total_score[]=$score_rs['score'];

            ?>

    <div class="rTableCell"><?php //$crs['id']?> <?=$score_rs['score']?></div>

     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score); ?></div>

      </div>
  

       <div class="rTableRow career-pre-artistic ">

        <div class="rTableHead"><strong>Don’t Be You</strong></div>  


     <?php while ($crs1 = mysqli_fetch_array($cquery1)) { 

            $score_sql1="SELECT * FROM test_score_pref WHERE test_id='INJ'AND user_id='".$_SESSION['uid']."' AND qid='".$crs1['id']."' ";
            $score_query1=mysqli_query($con,$score_sql1);
            $score_rs1=mysqli_fetch_array($score_query1);
            $total_score1[]=$score_rs1['score']; 
            ?>

    <div class="rTableCell"><?=$score_rs1['score']?></div>
 
     <?php } ?>

     <div class="rTableCell test-result-div"><?php echo array_sum($total_score1); ?></div>
  </div>


   <div class="rTableRow career-pre-social">

        <div class="rTableHead"><strong>Don’t  Grow up</strong></div>  


     <?php while ($crs2 = mysqli_fetch_array($cquery2)) {


            $score_sql2="SELECT * FROM test_score_pref WHERE test_id='INJ' AND user_id='".$_SESSION['uid']."' AND qid='".$crs2['id']."' ";
            $score_query2=mysqli_query($con,$score_sql2);
            $score_rs2=mysqli_fetch_array($score_query2);
            $total_score2[]=$score_rs2['score'];   ?>

    <div class="rTableCell"><?=$score_rs2['score']?></div>
 
     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score2); ?></div>
  </div>


  <div class="rTableRow career-pre-d1">

        <div class="rTableHead"><strong>Don’t be a Child</strong></div>  


     <?php while ($crs3 = mysqli_fetch_array($cquery3)) {


            $score_sql3="SELECT * FROM test_score_pref WHERE test_id='INJ' AND user_id='".$_SESSION['uid']."' AND qid='".$crs3['id']."' ";
            $score_query3=mysqli_query($con,$score_sql3);
            $score_rs3=mysqli_fetch_array($score_query3);
            $total_score3[]=$score_rs3['score'];   ?>

    <div class="rTableCell"><?=$score_rs3['score']?></div>
 
     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score3); ?></div>
  </div>


  <div class="rTableRow career-pre-inves">

        <div class="rTableHead"><strong>Don’t be important</strong></div>  


     <?php while ($crs4 = mysqli_fetch_array($cquery4)) {


            $score_sql4="SELECT * FROM test_score_pref WHERE test_id='INJ' AND user_id='".$_SESSION['uid']."' AND qid='".$crs4['id']."' ";
            $score_query4=mysqli_query($con,$score_sql4);
            $score_rs4=mysqli_fetch_array($score_query4);
            $total_score4[]=$score_rs4['score'];   ?>

    <div class="rTableCell"><?=$score_rs4['score']?></div>

     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score4); ?></div>
  </div>



   <div class="rTableRow career-pre-d2">

        <div class="rTableHead"><strong>Don’t Be Close</strong></div>  


     <?php while ($crs5 = mysqli_fetch_array($cquery5)) {


            $score_sql5="SELECT * FROM test_score_pref WHERE test_id='INJ' AND user_id='".$_SESSION['uid']."' AND qid='".$crs5['id']."' ";
            $score_query5=mysqli_query($con,$score_sql5);
            $score_rs5=mysqli_fetch_array($score_query5);
            $total_score5[]=$score_rs5['score'];   ?>

    <div class="rTableCell"><?=$score_rs5['score']?></div>

     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score5); ?></div>
  </div>


   <div class="rTableRow career-pre-d3">

        <div class="rTableHead"><strong>Don’t Make it</strong></div>  


     <?php while ($crs6 = mysqli_fetch_array($cquery6)) {


            $score_sql6="SELECT * FROM test_score_pref WHERE test_id='INJ' AND user_id='".$_SESSION['uid']."' AND qid='".$crs6['id']."' ";
            $score_query6=mysqli_query($con,$score_sql6);
            $score_rs6=mysqli_fetch_array($score_query6);
            $total_score6[]=$score_rs6['score'];   ?>

    <div class="rTableCell"><?=$score_rs6['score']?></div>

     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score6); ?></div>
  </div>

   <div class="rTableRow career-pre-real">

        <div class="rTableHead"><strong>Don’t  Feel</strong></div>  


     <?php while ($crs7 = mysqli_fetch_array($cquery7)) {


            $score_sql7="SELECT * FROM test_score_pref WHERE test_id='INJ' AND user_id='".$_SESSION['uid']."' AND qid='".$crs7['id']."' ";
            $score_query7=mysqli_query($con,$score_sql7);
            $score_rs7=mysqli_fetch_array($score_query7);
            $total_score7[]=$score_rs7['score'];   ?>

    <div class="rTableCell"><?=$score_rs7['score']?></div>

     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score7); ?></div>
  </div>


   <div class="rTableRow career-pre-d4">

        <div class="rTableHead"><strong>Don’t  be Sane</strong></div>  


     <?php while ($crs8 = mysqli_fetch_array($cquery8)) {


            $score_sql8="SELECT * FROM test_score_pref WHERE test_id='INJ' AND user_id='".$_SESSION['uid']."' AND qid='".$crs8['id']."' ";
            $score_query8=mysqli_query($con,$score_sql8);
            $score_rs8=mysqli_fetch_array($score_query8);
            $total_score8[]=$score_rs8['score'];   ?>

    <div class="rTableCell"><?=$score_rs8['score']?></div>

     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score8); ?></div>
  </div>

   <div class="rTableRow career-pre-d5">

        <div class="rTableHead"><strong>Don’t  Belong</strong></div>  


     <?php while ($crs9 = mysqli_fetch_array($cquery9)) {


            $score_sql9="SELECT * FROM test_score_pref WHERE test_id='INJ' AND user_id='".$_SESSION['uid']."' AND qid='".$crs9['id']."' ";
            $score_query9=mysqli_query($con,$score_sql9);
            $score_rs9=mysqli_fetch_array($score_query9);
            $total_score9[]=$score_rs9['score'];   ?>

    <div class="rTableCell"><?=$score_rs9['score']?></div>

     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score9); ?></div>
  </div>

   <div class="rTableRow career-pre-d6">

        <div class="rTableHead"><strong>Don’t  be Well</strong></div>  


     <?php while ($crs10 = mysqli_fetch_array($cquery10)) {


            $score_sql10="SELECT * FROM test_score_pref WHERE test_id='INJ' AND user_id='".$_SESSION['uid']."' AND qid='".$crs10['id']."' ";
            $score_query10=mysqli_query($con,$score_sql10);
            $score_rs10=mysqli_fetch_array($score_query10);
            $total_score10[]=$score_rs10['score'];   ?>

    <div class="rTableCell"><?=$score_rs10['score']?></div>

     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score10); ?></div>
  </div>

   <div class="rTableRow career-pre-artistic-lite">

        <div class="rTableHead"><strong>Don’t’ Think</strong></div>  


     <?php while ($crs11 = mysqli_fetch_array($cquery11)) {


            $score_sql11="SELECT * FROM test_score_pref WHERE test_id='INJ' AND user_id='".$_SESSION['uid']."' AND qid='".$crs11['id']."' ";
            $score_query11=mysqli_query($con,$score_sql11);
            $score_rs11=mysqli_fetch_array($score_query11);
            $total_score11[]=$score_rs11['score'];   ?>

    <div class="rTableCell"><?=$score_rs11['score']?></div>

     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score11); ?></div>
  </div>

</div>



  </div> 


 




        </div>
    	</div>
    </div>


<?php
include("includes/dashboard_footer.php");
?>
