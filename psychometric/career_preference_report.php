<?php
include("includes/dashboard_header.php");
session_start();
$sql = "SELECT * FROM report WHERE id='1' ";  
$result = mysqli_query($con, $sql);  
$row = mysqli_fetch_array($result);
?>

<div class="inner-block">
    <div class="blank">

         <input type="button" class="btn btn-primary report-download" name="report-download" id="report-download" value="Download" onclick="window.location='pdf_download.php'">

    	<h3>I WOULD ENJOY A CAREER TO BE</h3>

    	<div class="blankpage-main">
            <?php echo $output=$row['career_pref']; ?>
            
            <div class="table_responsive">

                <p><strong>R: REALISTIC I: INVESTIGATIVE A: ARTISTIC S: SOCIAL E: ENTERPRISING C: CONVENTIONAL</strong></p>

                <!--<table class='table table-striped table-hover table-bordered' colspan='6' border ='1' style='padding-top:25px;'>

<tr>
    <td>R</td><td>I</td><td>A</td><td>S</td><td>E</td><td>C</td>
</tr>
</table>-->



    <div class="rTable table table-striped table-hover table-bordered">


     <?php

    
            $csql="SELECT * FROM pref_questions WHERE category='R' ";
            $cquery=mysqli_query($con,$csql);
            //$crs = mysqli_fetch_array($cquery);



            $csql1="SELECT * FROM pref_questions WHERE category='I' ";
            $cquery1=mysqli_query($con,$csql1);

             $csql2="SELECT * FROM pref_questions WHERE category='A' ";
            $cquery2=mysqli_query($con,$csql2);


             $csql3="SELECT * FROM pref_questions WHERE category='S' ";
            $cquery3=mysqli_query($con,$csql3);


             $csql4="SELECT * FROM pref_questions WHERE category='E' ";
            $cquery4=mysqli_query($con,$csql4);


             $csql5="SELECT * FROM pref_questions WHERE category='C' ";
            $cquery5=mysqli_query($con,$csql5);
            //$crs1 = mysqli_fetch_array($cquery1);

            ?>

   <div class="rTableRow career-pre-real">  

   <div class="rTableHead"><strong>R</strong></div>              

   <?php while ($crs = mysqli_fetch_array($cquery)) { 

            $score_sql="SELECT * FROM test_score_pref WHERE test_id='CP1' AND user_id='".$_SESSION['uid']."' AND qid='".$crs['id']."' ";
            $score_query=mysqli_query($con,$score_sql);
            $score_rs=mysqli_fetch_array($score_query); 
            $total_score[]=$score_rs['score'];

            ?>

    <div class="rTableCell"><?php //$crs['id']?> <?=$score_rs['score']?></div>

     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score); ?></div>

      </div>
  
 
       <div class="rTableRow career-pre-inves">

        <div class="rTableHead"><strong>I</strong></div>  


     <?php while ($crs1 = mysqli_fetch_array($cquery1)) { 

            $score_sql1="SELECT * FROM test_score_pref WHERE test_id='CP1'AND user_id='".$_SESSION['uid']."' AND qid='".$crs1['id']."' ";
            $score_query1=mysqli_query($con,$score_sql1);
            $score_rs1=mysqli_fetch_array($score_query1);
            $total_score1[]=$score_rs1['score']; 
            ?>

    <div class="rTableCell"><?=$score_rs1['score']?></div>
 
     <?php } ?>

     <div class="rTableCell test-result-div"><?php echo array_sum($total_score1); ?></div>
  </div>


   <div class="rTableRow career-pre-artistic">

        <div class="rTableHead"><strong>A</strong></div>  


     <?php while ($crs2 = mysqli_fetch_array($cquery2)) {


            $score_sql2="SELECT * FROM test_score_pref WHERE test_id='CP1' AND user_id='".$_SESSION['uid']."' AND qid='".$crs2['id']."' ";
            $score_query2=mysqli_query($con,$score_sql2);
            $score_rs2=mysqli_fetch_array($score_query2);
            $total_score2[]=$score_rs2['score'];   ?>

    <div class="rTableCell"><?=$score_rs2['score']?></div>
 
     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score2); ?></div>
  </div>



   <div class="rTableRow career-pre-social">

        <div class="rTableHead"><strong>S</strong></div>  


     <?php while ($crs3 = mysqli_fetch_array($cquery3)) {

            $score_sql3="SELECT * FROM test_score_pref WHERE test_id='CP1' AND user_id='".$_SESSION['uid']."' AND qid='".$crs3['id']."' ";
            $score_query3=mysqli_query($con,$score_sql3);
            $score_rs3=mysqli_fetch_array($score_query3);
            $total_score3[]=$score_rs3['score'];   ?>

    <div class="rTableCell"><?=$score_rs3['score']?></div>
 
     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score3); ?></div>
  </div>


   <div class="rTableRow career-pre-enterprise">

        <div class="rTableHead"><strong>E</strong></div>  


     <?php while ($crs4 = mysqli_fetch_array($cquery4)) {

            $score_sql4="SELECT * FROM test_score_pref WHERE test_id='CP1' AND user_id='".$_SESSION['uid']."' AND qid='".$crs4['id']."' ";
            $score_query4=mysqli_query($con,$score_sql4);
            $score_rs4=mysqli_fetch_array($score_query4);
            $total_score4[]=$score_rs4['score'];   ?>

    <div class="rTableCell"><?=$score_rs4['score']?></div>
 
     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score4); ?></div>
  </div>


   <div class="rTableRow career-pre-conven">

        <div class="rTableHead"><strong>C</strong></div>  


     <?php while ($crs5 = mysqli_fetch_array($cquery5)) { 

            $score_sql5="SELECT * FROM test_score_pref WHERE test_id='CP1' AND user_id='".$_SESSION['uid']."' AND qid='".$crs5['id']."' ";
            $score_query5=mysqli_query($con,$score_sql5);
            $score_rs5=mysqli_fetch_array($score_query5);
            $total_score5[]=$score_rs5['score'];  ?>

    <div class="rTableCell"><?=$score_rs5['score']?></div>
 
     <?php } ?>
     <div class="rTableCell test-result-div"><?php echo array_sum($total_score5); ?></div>
  </div>
  
 </div>

  </div> 


  <!--<div class="span-2c">  
                        <h3 class="tlt">Sales Analytics</h3>
                        <canvas id="bar" height="300" width="400" style="width: 400px; height: 300px;"></canvas>
                        <script>
                            var barChartData = {
                            labels : ["REALISTIC","INVESTIGATIVE","ARTISTIC","SOCIAL","ENTERPRISING","CONVENTIONAL"],
                            datasets : [
                                {
                                    fillColor : "#FC8213",
                                    data : [65,59,90,81,56,55,40]
                                },
                                {
                                    fillColor : "#337AB7",
                                    data : [28,48,40,19,96,27,100]
                                }
                            ]

                        };
                            new Chart(document.getElementById("bar").getContext("2d")).Bar(barChartData);

                        </script>
                    </div> --> 


<div id="chartContainer" style="height: 370px; width: 100%;"></div>




        </div>
    	</div>
    </div>







<?php

$dataPoints = array( 
    array("y" => array_sum($total_score),"label" => "REALISTIC" ),
    array("y" => array_sum($total_score1),"label" => "INVESTIGATIVE" ),
    array("y" => array_sum($total_score2),"label" => "ARTISTIC" ),
    array("y" => array_sum($total_score3),"label" => "SOCIAL" ),
    array("y" => array_sum($total_score4),"label" => "ENTERPRISING" ),
    array("y" => array_sum($total_score5),"label" => "CONVENTIONAL" )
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
