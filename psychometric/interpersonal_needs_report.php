<?php
include("includes/dashboard_header.php");
session_start();
?>



<div class="inner-block">
    <div class="blank">
    	<h3>Fundamental Interpersonal Relations Orientation-Behaviour</h3>
    	<div class="blankpage-main">
            
            <div class="table_responsive"> 

            <p><strong>EXPRESSED</strong></p>  

             <?php

            $csql="SELECT * FROM interpersonal_needs_questions WHERE category='EI' ";
            $cquery=mysqli_query($con,$csql);


            $csql1="SELECT * FROM interpersonal_needs_questions WHERE category='EC' ";
            $cquery1=mysqli_query($con,$csql1);

             $csql2="SELECT * FROM interpersonal_needs_questions WHERE category='EA' ";
             $cquery2=mysqli_query($con,$csql2);


             $csql3="SELECT * FROM interpersonal_needs_questions WHERE category='WI' ";
             $cquery3=mysqli_query($con,$csql3);


             $csql4="SELECT * FROM interpersonal_needs_questions WHERE category='WC' ";
            $cquery4=mysqli_query($con,$csql4);


             $csql5="SELECT * FROM interpersonal_needs_questions WHERE category='WA' ";
            $cquery5=mysqli_query($con,$csql5);

            ?>       

    <div class="rTable table table-striped table-hover table-bordered">
    

   <div class="rTableRow career-pre-real">  

   <div class="rTableHead"><strong>INCLUSION</strong></div>              

   <?php while ($crs = mysqli_fetch_array($cquery)) { 

            $score_sql="SELECT * FROM test_score_pref WHERE test_id='IN' AND user_id='".$_SESSION['uid']."' AND qid='".$crs['id']."' ";
            $score_query=mysqli_query($con,$score_sql);
            $score_rs=mysqli_fetch_array($score_query); 
            $total_score[]=$score_rs['score'];

            ?>

    <div class="rTableCell"><?php //$crs['id']?> <?=$score_rs['score']?></div>

     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score); ?></div>

      </div>
  

       <div class="rTableRow career-pre-inves">

        <div class="rTableHead"><strong>CONTROL</strong></div>  


     <?php while ($crs1 = mysqli_fetch_array($cquery1)) { 

            $score_sql1="SELECT * FROM test_score_pref WHERE test_id='IN'AND user_id='".$_SESSION['uid']."' AND qid='".$crs1['id']."' ";
            $score_query1=mysqli_query($con,$score_sql1);
            $score_rs1=mysqli_fetch_array($score_query1);
            $total_score1[]=$score_rs1['score']; 
            ?>

    <div class="rTableCell"><?=$score_rs1['score']?></div>
 
     <?php } ?>

     <div class="rTableCell test-result-div"><?php echo array_sum($total_score1); ?></div>
  </div>


   <div class="rTableRow career-pre-social">

        <div class="rTableHead"><strong>AFFECTION</strong></div>  


     <?php while ($crs2 = mysqli_fetch_array($cquery2)) {


            $score_sql2="SELECT * FROM test_score_pref WHERE test_id='IN' AND user_id='".$_SESSION['uid']."' AND qid='".$crs2['id']."' ";
            $score_query2=mysqli_query($con,$score_sql2);
            $score_rs2=mysqli_fetch_array($score_query2);
            $total_score2[]=$score_rs2['score'];   ?>

    <div class="rTableCell"><?=$score_rs2['score']?></div>
 
     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score2); ?></div>
  </div>

</div>

<div class="rTable table table-striped table-hover table-bordered table-total">

   <div class="rTableRow"><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"><strong>TOTAL EXPRESSED : </strong></div>

<div class="rTableCell total"><strong><?php echo (array_sum($total_score) + array_sum($total_score1)+ array_sum($total_score2)); ?></strong></div>
</div>


   
  
 </div>

<p><strong>WANTED</strong></p>  


  <div class="rTable table table-striped table-hover table-bordered">
    

   <div class="rTableRow career-pre-real">

        <div class="rTableHead"><strong>INCLUSION</strong></div>  


     <?php while ($crs3 = mysqli_fetch_array($cquery3)) {

            $score_sql3="SELECT * FROM test_score_pref WHERE test_id='IN' AND user_id='".$_SESSION['uid']."' AND qid='".$crs3['id']."' ";
            $score_query3=mysqli_query($con,$score_sql3);
            $score_rs3=mysqli_fetch_array($score_query3);
            $total_score3[]=$score_rs3['score'];   ?>

    <div class="rTableCell"><?=$score_rs3['score']?></div>
 
     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score3); ?></div>
  </div>


   <div class="rTableRow career-pre-inves">

        <div class="rTableHead"><strong>CONTROL</strong></div>  


     <?php while ($crs4 = mysqli_fetch_array($cquery4)) {

            $score_sql4="SELECT * FROM test_score_pref WHERE test_id='IN' AND user_id='".$_SESSION['uid']."' AND qid='".$crs4['id']."' ";
            $score_query4=mysqli_query($con,$score_sql4);
            $score_rs4=mysqli_fetch_array($score_query4);
            $total_score4[]=$score_rs4['score'];   ?>

    <div class="rTableCell"><?=$score_rs4['score']?></div>
 
     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score4); ?></div>
  </div>


   <div class="rTableRow career-pre-social">

        <div class="rTableHead"><strong>AFFECTION</strong></div>  


     <?php while ($crs5 = mysqli_fetch_array($cquery5)) { 

            $score_sql5="SELECT * FROM test_score_pref WHERE test_id='IN' AND user_id='".$_SESSION['uid']."' AND qid='".$crs5['id']."' ";
            $score_query5=mysqli_query($con,$score_sql5);
            $score_rs5=mysqli_fetch_array($score_query5);
            $total_score5[]=$score_rs5['score'];  ?>

    <div class="rTableCell"><?=$score_rs5['score']?></div>
 
     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score5); ?></div>
  </div>

</div>



<div class="rTable table table-striped table-hover table-bordered table-total">

   <div class="rTableRow"><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"><strong>TOTAL WANTED : </strong></div>

<div class="rTableCell total"><strong><?php echo (array_sum($total_score3) + array_sum($total_score4)+ array_sum($total_score5)); ?></strong></div>
</div>


   
  
 </div>




  </div> 


 




        </div>
    	</div>
    </div>


<?php
include("includes/dashboard_footer.php");
?>
