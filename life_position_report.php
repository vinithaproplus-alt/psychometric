<?php
include("includes/dashboard_header.php");
session_start();
?>



<div class="inner-block">
    <div class="blank">
    	<h3>LIFE POSITIONS</h3>
    	<div class="blankpage-main">

            
            <div class="table_responsive">

                <!--<table class='table table-striped table-hover table-bordered' colspan='6' border ='1' style='padding-top:25px;'>

<tr>
    <td>R</td><td>I</td><td>A</td><td>S</td><td>E</td><td>C</td>
</tr>
</table>-->



    <div class="rTable table table-striped table-hover table-bordered">


     <?php

            $csql="SELECT * FROM life_position_questions WHERE category='c1' ";
            $cquery=mysqli_query($con,$csql);

            $csql1="SELECT * FROM life_position_questions WHERE category='c2' ";
            $cquery1=mysqli_query($con,$csql1);

             $csql2="SELECT * FROM life_position_questions WHERE category='c3' ";
            $cquery2=mysqli_query($con,$csql2);


             $csql3="SELECT * FROM life_position_questions WHERE category='c4' ";
            $cquery3=mysqli_query($con,$csql3);

            ?>

   <div class="rTableRow career-pre-real">  

   <div class="rTableHead"><strong>I + U +</strong></div>              

   <?php while ($crs = mysqli_fetch_array($cquery)) { 

            $score_sql="SELECT * FROM test_score_pref WHERE test_id='LP' AND user_id='".$_SESSION['uid']."' AND qid='".$crs['id']."' ";
            $score_query=mysqli_query($con,$score_sql);
            $score_rs=mysqli_fetch_array($score_query); 
            $total_score[]=$score_rs['score'];

            ?>

    <div class="rTableCell"><?php //$crs['id']?> <?=$score_rs['score']?></div>

     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score); ?></div>

      </div>
  
 
       <div class="rTableRow career-pre-inves">

        <div class="rTableHead"><strong>I - U +</strong></div>  


     <?php while ($crs1 = mysqli_fetch_array($cquery1)) { 

            $score_sql1="SELECT * FROM test_score_pref WHERE test_id='LP'AND user_id='".$_SESSION['uid']."' AND qid='".$crs1['id']."' ";
            $score_query1=mysqli_query($con,$score_sql1);
            $score_rs1=mysqli_fetch_array($score_query1);
            $total_score1[]=$score_rs1['score']; 
            ?>

    <div class="rTableCell"><?=$score_rs1['score']?></div>
 
     <?php } ?>

     <div class="rTableCell test-result-div"><?php echo array_sum($total_score1); ?></div>
  </div>


   <div class="rTableRow career-pre-artistic">

        <div class="rTableHead"><strong>I + U -</strong></div>  


     <?php while ($crs2 = mysqli_fetch_array($cquery2)) {


            $score_sql2="SELECT * FROM test_score_pref WHERE test_id='LP' AND user_id='".$_SESSION['uid']."' AND qid='".$crs2['id']."' ";
            $score_query2=mysqli_query($con,$score_sql2);
            $score_rs2=mysqli_fetch_array($score_query2);
            $total_score2[]=$score_rs2['score'];   ?>

    <div class="rTableCell"><?=$score_rs2['score']?></div>
 
     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score2); ?></div>
  </div>



   <div class="rTableRow career-pre-social">

        <div class="rTableHead"><strong>I - U -</strong></div>  


     <?php while ($crs3 = mysqli_fetch_array($cquery3)) {

            $score_sql3="SELECT * FROM test_score_pref WHERE test_id='LP' AND user_id='".$_SESSION['uid']."' AND qid='".$crs3['id']."' ";
            $score_query3=mysqli_query($con,$score_sql3);
            $score_rs3=mysqli_fetch_array($score_query3);
            $total_score3[]=$score_rs3['score'];   ?>

    <div class="rTableCell"><?=$score_rs3['score']?></div>
 
     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score3); ?></div>
  </div>
 
 </div>

 <div class="rTable table table-striped table-hover table-bordered table-total">

   <div class="rTableRow"><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"></div><div class="rTableCell total"><strong>YOUR DOMINANT LIFE POSITION: </strong></div>

<div class="rTableCell total"><strong><?php echo (array_sum($total_score) + array_sum($total_score1)+ array_sum($total_score2) + array_sum($total_score3)); ?></strong></div>
</div>  
  
 </div>

  </div> 


<div id="chartContainer" style="height: 370px; width: 100%;"></div>




        </div>
    	</div>
    </div>







<?php

$dataPoints = array( 
    array("y" => array_sum($total_score),"label" => "REALISTIC" ),
    array("y" => array_sum($total_score1),"label" => "INVESTIGATIVE" ),
    array("y" => array_sum($total_score2),"label" => "ARTISTIC" ),
    array("y" => array_sum($total_score3),"label" => "SOCIAL" )
    
);
 
?>

<script>
window.onload = function() {
 
var chart = new CanvasJS.Chart("chartContainer", {
    animationEnabled: true,
    title:{
        text: "Bar Graph"
    },
    axisY: {
        interval: 1,
       /* title: "Revenue (in USD)",
        prefix: "$",
        suffix:  "k"*/
    },
    data: [{
        type: "bar",
        //yValueFormatString: "$#,##0K",
        indexLabel: "{y}",
        indexLabelPlacement: "inside",
        indexLabelFontWeight: "bolder",
        indexLabelFontColor: "white",
        dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
    }]
});
chart.render();
 
}
</script>
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>

<?php
include("includes/dashboard_footer.php");
?>
