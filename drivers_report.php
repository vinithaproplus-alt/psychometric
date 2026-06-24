<?php
include("includes/dashboard_header.php");
session_start();
?>



<div class="inner-block">
    <div class="blank">
    	<h3>Identify your drivers.</h3>
    	<div class="blankpage-main">
            
            <div class="table_responsive"> 


             <?php

            $csql="SELECT * FROM drivers_questions WHERE category='c1' ";
            $cquery=mysqli_query($con,$csql);


            $csql1="SELECT * FROM drivers_questions WHERE category='c2' ";
            $cquery1=mysqli_query($con,$csql1);

             $csql2="SELECT * FROM drivers_questions WHERE category='c3' ";
             $cquery2=mysqli_query($con,$csql2);


             $csql3="SELECT * FROM drivers_questions WHERE category='c4' ";
             $cquery3=mysqli_query($con,$csql3);


             $csql4="SELECT * FROM drivers_questions WHERE category='c5' ";
            $cquery4=mysqli_query($con,$csql4);


            ?>       

    <div class="rTable table table-striped table-hover table-bordered">
    

   <div class="rTableRow career-pre-social">  

   <div class="rTableHead"><strong>Be Perfect</strong></div>              

   <?php while ($crs = mysqli_fetch_array($cquery)) { 

            $score_sql="SELECT * FROM test_score_pref WHERE test_id='DR' AND user_id='".$_SESSION['uid']."' AND qid='".$crs['id']."' ";
            $score_query=mysqli_query($con,$score_sql);
            $score_rs=mysqli_fetch_array($score_query); 
            $total_score[]=$score_rs['score'];

            ?>

    <div class="rTableCell"> <?=$score_rs['score']?></div>

     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score); ?></div>

      </div>
  

       <div class="rTableRow career-pre-strong">

        <div class="rTableHead"><strong>Be Strong</strong></div>  


     <?php while ($crs1 = mysqli_fetch_array($cquery1)) { 

            $score_sql1="SELECT * FROM test_score_pref WHERE test_id='DR'AND user_id='".$_SESSION['uid']."' AND qid='".$crs1['id']."' ";
            $score_query1=mysqli_query($con,$score_sql1);
            $score_rs1=mysqli_fetch_array($score_query1);
            $total_score1[]=$score_rs1['score']; 
            ?>

    <div class="rTableCell"><?=$score_rs1['score']?></div>
 
     <?php } ?>

     <div class="rTableCell test-result-div"><?php echo array_sum($total_score1); ?></div>
  </div>


   <div class="rTableRow career-pre-real">

        <div class="rTableHead"><strong>Hurry Up</strong></div>  


     <?php while ($crs2 = mysqli_fetch_array($cquery2)) {


            $score_sql2="SELECT * FROM test_score_pref WHERE test_id='DR' AND user_id='".$_SESSION['uid']."' AND qid='".$crs2['id']."' ";
            $score_query2=mysqli_query($con,$score_sql2);
            $score_rs2=mysqli_fetch_array($score_query2);
            $total_score2[]=$score_rs2['score'];   ?>

    <div class="rTableCell"><?=$score_rs2['score']?></div>
 
     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score2); ?></div>
  </div>


    

   <div class="rTableRow career-pre-strong">

        <div class="rTableHead"><strong>Please Me</strong></div>  


     <?php while ($crs3 = mysqli_fetch_array($cquery3)) {

            $score_sql3="SELECT * FROM test_score_pref WHERE test_id='DR' AND user_id='".$_SESSION['uid']."' AND qid='".$crs3['id']."' ";
            $score_query3=mysqli_query($con,$score_sql3);
            $score_rs3=mysqli_fetch_array($score_query3);
            $total_score3[]=$score_rs3['score'];   ?>

    <div class="rTableCell"><?=$score_rs3['score']?></div>
 
     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score3); ?></div>
  </div>


   <div class="rTableRow career-pre-real">

        <div class="rTableHead"><strong>Try Hard</strong></div>  


     <?php while ($crs4 = mysqli_fetch_array($cquery4)) {

            $score_sql4="SELECT * FROM test_score_pref WHERE test_id='DR' AND user_id='".$_SESSION['uid']."' AND qid='".$crs4['id']."' ";
            $score_query4=mysqli_query($con,$score_sql4);
            $score_rs4=mysqli_fetch_array($score_query4);
            $total_score4[]=$score_rs4['score'];   ?>

    <div class="rTableCell"><?=$score_rs4['score']?></div>
 
     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score4); ?></div>
  </div>


  
</div>



<div class="rTable table table-striped table-hover table-bordered table-total">

   <div class="rTableRow"><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"><strong>TOTAL : </strong></div>

<div class="rTableCell total"><strong><?php echo (array_sum($total_score) + array_sum($total_score1) + array_sum($total_score2) + array_sum($total_score3)+ array_sum($total_score4)); ?></strong></div>
</div>


   
  
 </div>

 <p>If you get total of 25 or more in any one of the rows, then it indicates the presence of that particular driver in you.</p>




  </div> 


 




        </div>
    	</div>
    </div>


<?php
include("includes/dashboard_footer.php");
?>
