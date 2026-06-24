<?php
include("includes/db.php");
session_start();
/*function fetch_data()  
 {  
      $output = '';  
      $connect = mysqli_connect("localhost", "root", "", "upbright_test");  
      $sql = "SELECT * FROM report WHERE id='1' ";  
      $result = mysqli_query($connect, $sql);  
      $row = mysqli_fetch_array($result);
      $output=$row['career_pref'];
      return $output;  
 }  */
$sql = "SELECT * FROM report WHERE id='1' ";  
$result = mysqli_query($con, $sql);  
$row = mysqli_fetch_array($result);



require_once('tcpdf/tcpdf.php');


// Extend the TCPDF class to create custom Header and Footer
class MYPDF extends TCPDF {

    //Page header
    public function Header() {
        // Logo
        $image_file ='images/logo.png';
        $this->Image($image_file, 10, 10, 15, '', 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);
        // Set font
        $this->SetFont('helvetica', 'B', 20);
        // Title
        $this->Cell(0, 15, 'Career Preference Report', 0, false, 'C', 0, '', 0, false, 'M', 'M');
    }

    // Page footer
    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}

$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);  
$pdf->SetTitle("Career Preference"); 
$pdf->AddPage();
$pdf->writeHTML('<img src="images/logo.png">');
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 001', PDF_HEADER_STRING);
$pdf->setFooterData(array(0,64,0), array(0,64,128));
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER,20);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER,10);
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
$pdf->SetFont('helvetica', 'BI', 12);
$pdf->AddPage();
$content .= '<style>.form-horizontal .control-group { margin-bottom: 15px !important; }.control-label {  width: 280px !important; }.form-horizontal .controls { margin-top: 7px !important;}.rTable {display: table;width: 100%;}.rTableRow {display: table-row;}.rTableCell, .rTableHead {display: table-cell;padding: 14px 25px;border: 1px solid #999999;text-align: center; height:30px;}.rTableCell { text-align: center;    padding: 12px 25px; }.rTableHeading {display: table-header-group;font-weight: bold;}.rTableFoot {display: table-footer-group;font-weight: bold;background-color: #ddd;}.rTableBody {display: table-row-group;}.test-result-div {color: #ff0000;font-weight: bold;}.total-test-result-div {color: #FF0000;font-weight: bold;}.career-pre-real { background-color: #ffcccc; }.career-pre-inves { background-color: #e6ccff; }.career-pre-artistic { background-color: #c2c2a3; }.career-pre-social { background-color: #d9ffb3; }.career-pre-enterprise { background-color: #99ff33;  }.career-pre-conven { background-color: #ccccff;  }.career-pre-strong { background-color: #CDFCF9;  }.career-pre-artistic-lite { background-color: #BCC1C1; }.career-pre-exist { background-color: #D7E0E2;  }.career-pre-d1 { background-color: #B2A6BC;  }.career-pre-d2 { background-color: #B3D0E1;  }.career-pre-d3 { background-color: #ECF68A;  }.career-pre-d4 { background-color: #89BC85;  }.career-pre-d5 { background-color: #4C9F5C;  }.career-pre-d6 { background-color: #AE827F;  }.career-pre-d7 { background-color: #91F6EE;  }.table-total { margin-top: -21px; }.rTableCell.total { border:0px solid #999999; } .table-responsive { overflow-y: hidden; }</style>';  
$content .= '<br /><br />';  
$content .= $output=$row['career_pref'];
$content.='<div class="table_responsive">

                <p><strong>R: REALISTIC I: INVESTIGATIVE A: ARTISTIC S: SOCIAL E: ENTERPRISING C: CONVENTIONAL</strong></p>

                


    <table class="rTable table table-striped table-hover table-bordered">';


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


   $content.='<tr class="rTableRow career-pre-real">  

   <td class="rTableHead"><strong>R</strong></td>';             

   while ($crs = mysqli_fetch_array($cquery)) { 

            $score_sql="SELECT * FROM test_score_pref WHERE test_id='CP1' AND user_id='".$_SESSION['uid']."' AND qid='".$crs['id']."' ";
            $score_query=mysqli_query($con,$score_sql);
            $score_rs=mysqli_fetch_array($score_query); 
            $total_score[]=$score_rs['score'];

    $content.='<td class="rTableHead">'.$score_rs['score'].'</td>';

      } 
     $content.='<td class="rTableCell test-result-div">'.array_sum($total_score).'</td>

      </tr>
  
 
       <tr>

        <td class="rTableHead"><strong>I</strong></td>';  


     while ($crs1 = mysqli_fetch_array($cquery1)) { 

            $score_sql1="SELECT * FROM test_score_pref WHERE test_id='CP1'AND user_id='".$_SESSION['uid']."' AND qid='".$crs1['id']."' ";
            $score_query1=mysqli_query($con,$score_sql1);
            $score_rs1=mysqli_fetch_array($score_query1);
            $total_score1[]=$score_rs1['score']; 
           

    $content.='<td class="rTableCell">'.$score_rs1['score'].'</td>';
 
      } 

     $content.='<td class="rTableCell test-result-div">'.array_sum($total_score1).'</td>
  </tr>


   <tr class="rTableRow career-pre-artistic">

        <td class="rTableHead"><strong>A</strong></td>';  


     while ($crs2 = mysqli_fetch_array($cquery2)) {


            $score_sql2="SELECT * FROM test_score_pref WHERE test_id='CP1' AND user_id='".$_SESSION['uid']."' AND qid='".$crs2['id']."' ";
            $score_query2=mysqli_query($con,$score_sql2);
            $score_rs2=mysqli_fetch_array($score_query2);
            $total_score2[]=$score_rs2['score'];  

    $content.='<td class="rTableCell">'.$score_rs2['score'].'</td>';
 
      } 
     $content.='<td class="rTableCell test-result-div">'.array_sum($total_score2).'</td>
  </tr>



   <tr class="rTableRow career-pre-social">

        <td class="rTableHead"><strong>S</strong></td> '; 


      while ($crs3 = mysqli_fetch_array($cquery3)) {

            $score_sql3="SELECT * FROM test_score_pref WHERE test_id='CP1' AND user_id='".$_SESSION['uid']."' AND qid='".$crs3['id']."' ";
            $score_query3=mysqli_query($con,$score_sql3);
            $score_rs3=mysqli_fetch_array($score_query3);
            $total_score3[]=$score_rs3['score'];  

    $content.='<td class="rTableCell">'.$score_rs3['score'].'</td>';
 
      } 
     $content.='<td class="rTableCell test-result-div">'.array_sum($total_score3).'</td>
  </tr>


   <tr class="rTableRow career-pre-enterprise">

        <td class="rTableHead"><strong>E</strong></td>';  


     while ($crs4 = mysqli_fetch_array($cquery4)) {

            $score_sql4="SELECT * FROM test_score_pref WHERE test_id='CP1' AND user_id='".$_SESSION['uid']."' AND qid='".$crs4['id']."' ";
            $score_query4=mysqli_query($con,$score_sql4);
            $score_rs4=mysqli_fetch_array($score_query4);
            $total_score4[]=$score_rs4['score'];  

    $content.='<td class="rTableCell">'.$score_rs4['score'].'</td>';
 
      } 
    $content.=' <td class="rTableCell test-result-div">'.array_sum($total_score4).'</td>
  </tr>


   <tr class="rTableRow career-pre-conven">

        <td class="rTableHead"><strong>C</strong></td> '; 


      while ($crs5 = mysqli_fetch_array($cquery5)) { 

            $score_sql5="SELECT * FROM test_score_pref WHERE test_id='CP1' AND user_id='".$_SESSION['uid']."' AND qid='".$crs5['id']."' ";
            $score_query5=mysqli_query($con,$score_sql5);
            $score_rs5=mysqli_fetch_array($score_query5);
            $total_score5[]=$score_rs5['score']; 

    $content.='<td class="rTableCell">'.$score_rs5['score'].'</td>';
 
      } 
     $content.='<td class="rTableCell test-result-div">'.array_sum($total_score5).'</td>
  </tr>
  
 </table>

 <div id="chartContainer" style="height: 370px; width: 100%;"></div>

  </div>';  

  $dataPoints = array( 
    array("y" => array_sum($total_score),"label" => "REALISTIC" ),
    array("y" => array_sum($total_score1),"label" => "INVESTIGATIVE" ),
    array("y" => array_sum($total_score2),"label" => "ARTISTIC" ),
    array("y" => array_sum($total_score3),"label" => "SOCIAL" ),
    array("y" => array_sum($total_score4),"label" => "ENTERPRISING" ),
    array("y" => array_sum($total_score5),"label" => "CONVENTIONAL" )
);
$content .= '<h3>Revenue Chart of Career Preference</h3>'; 
//$content .=file_get_contents('career_preference_report.php') ;
$pdf->writeHTML($content);
$xc = 105;
$yc = 180;
$r = 50;

$pdf->SetFillColor(0, 0, 255);
$pdf->PieSector($xc, $yc, $r, 20, 120, 'FD', false, 0, 2);

$pdf->SetFillColor(0, 255, 0);
$pdf->PieSector($xc, $yc, $r, 120, 250, 'FD', false, 0, 2);

$pdf->SetFillColor(255, 0, 0);
$pdf->PieSector($xc, $yc, $r, 250, 20, 'FD', false, 0, 2);

// write labels
$pdf->SetTextColor(255,255,255);
$pdf->Text(105, 65, 'BLUE');
$pdf->Text(60, 95, 'GREEN');
$pdf->Text(120, 115, 'RED');

$pdf->Output('sample.pdf', 'I'); 


?>
<script>
window.onload = function() {
 
var chart = new CanvasJS.Chart("chartContainer", {
    animationEnabled: true,
    title:{
        text: "Revenue Chart of Career Preference"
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