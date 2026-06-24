<?php
include("includes/db.php");
require_once('tcpdf/tcpdf.php');

session_start();

$cms_sql = "SELECT * FROM report WHERE id='1' ";  
$cms_result = mysqli_query($con,$cms_sql);
$cms_row = mysqli_fetch_array($cms_result);

$csql="SELECT * FROM vak_adult_questions WHERE st_id='1' ";
$cquery=mysqli_query($con,$csql);
            

$csql1="SELECT * FROM vak_adult_questions WHERE st_id='2'  ";
$cquery1=mysqli_query($con,$csql1);

$csql2="SELECT * FROM vak_adult_questions WHERE st_id='3'  ";
$cquery2=mysqli_query($con,$csql2);

// Extend the TCPDF class to create custom Header and Footer
class MYPDF extends TCPDF {

    //Page header
    public function Header() {

      if ($this->page != 1) { 

      $this->setImageScale(1.53); 

        // Logo
        $image_file ='images/logo.png';

      // Plan Logo
        $this->Image($image_file,
            '120',    // X
            5,        // Y
           $this->pixelsToUnits(120),        // Width.  Leave blank to auto-detect
            '',      // Height.  Leave blank to auto-detect
            '',       // Image Type - JPEG, PNG, etc.  Leave blank to auto-detect.
            'https://prospertheories.com/',       // Link
            'T',      // Alignment - T: top right, M: middle right, B: bottom right, N: next line
            false,    // Resize flag
            '',       // DPI (300 is a typical value)
            'L',       // Line alignment: L: left align, C: center align, R: right align, '': left
            false,    // Is Mask? (Is this image a mask?)
            false,    // $imgmask - variable to hold image object returned, or false
            0,        // $border - 0: no border, 1: frame, or see docs for more options
            false,    // Fit Box - Scale image dimensions proportionally to fit within box (see docs)
            false,    // Hidden?
            false     // Fit on page?
        );     

        
        //$this->Image($image_file, 10, 10, 15, '', 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);
        // Set font
        $this->SetFont('helvetica', 'B', 15);
        // Title
        $this->Cell(0, 15, 'VAK Learning Style (ADULT) Report', 0, false, 'R', 0, '', 0, false, 'T', 'M');


        $this->Line(20, 20, 200, 20, array(
            'color' => array(200,200,200),
            'width' => $this->pixelsToUnits(2)
        ));


      }
    }

    // Page footer
    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number

    $this->Cell(30, 10, 'prospertheories.com', 0, false, 'C', 0, '', 0, false, 'T', 'M');

     $this->Cell(130, 10, 'Copyright © '.date('Y').' Prosper Theories.', 0, false, 'C', 0, '', 0, false, 'T', 'M');

    $this->Cell(30, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
   


        //$this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}

$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->AddPage();  
$content1 = '<br><br><br><img src="images/logo.png"><br><br><br><br><br><br><br><br><br><br><br><br>'; 
if($_GET['user_name']!="") {
$content1 .='<strong>Name: '.ucfirst($_GET[user_name]).'<br><br> ';
} else {
$content1 .='<strong>Name: '.ucfirst($_SESSION[flog_username]).'<br><br> ';
}

$content1 .='Report: VAK Learning Style (ADULT)</strong>';
$pdf->writeHTML($content1);  
$pdf->SetTitle("Report - prospertheories.com"); 
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 001', PDF_HEADER_STRING);
$pdf->setFooterData(array(0,64,0), array(0,64,128));
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
$pdf->SetFont('helvetica', 'I', 11);
$pdf->AddPage();
$content2 = '<br><br><br><br>'; 
$pdf->writeHTML($content2);  
$content.= $cms_row['vak_adult']; 

$content .= '<h3></h3><h3></h3><h3></h3>';

$content .= '<style>.form-horizontal .control-group { margin-bottom: 15px !important; }.control-label {  width: 280px !important; }.form-horizontal .controls { margin-top: 7px !important;}.rTable {display: table;width: 100%;}.rTableRow {display: table-row; height:20px;text-align:center;}.rTableCell, .rTableHead {display: table-cell;padding: 25px 20px;border: 1px solid #999999; text-align:center; height: 50px;}.rTableCell { text-align: center; }.rTableHeading {display: table-header-group;font-weight: bold;}.rTableFoot {display: table-footer-group;font-weight: bold;background-color: #ddd;}.rTableBody {display: table-row-group;}.test-result-div {color: #ff0000;font-weight: bold;}.total-test-result-div {color: #FF0000;font-weight: bold;}.career-pre-real { background-color: #ffcccc; }.career-pre-inves { background-color: #e6ccff; }.career-pre-artistic { background-color: #c2c2a3; }.career-pre-social { background-color: #d9ffb3; }.career-pre-enterprise { background-color: #99ff33;  }.career-pre-conven { background-color: #ccccff;  }.career-pre-strong { background-color: #CDFCF9;  }.career-pre-artistic-lite { background-color: #BCC1C1; }.career-pre-exist { background-color: #D7E0E2;  }.career-pre-d1 { background-color: #B2A6BC;  }.career-pre-d2 { background-color: #B3D0E1;  }.career-pre-d3 { background-color: #ECF68A;  }.career-pre-d4 { background-color: #89BC85;  }.career-pre-d5 { background-color: #4C9F5C;  }.career-pre-d6 { background-color: #AE827F;  }.career-pre-d7 { background-color: #91F6EE;  }.table-total { margin-top: -21px; }.rTableCell.total { border:0px solid #999999; } .table-responsive { overflow-y: hidden; }</style>

<div style="height: 370px; width: 100%;"></div>
<div class="table_responsive">';
              
    //$content .= '<table class="rTable table table-striped table-hover table-bordered"><tr class="rTableRow career-pre-d7"><td class="rTableHead"><strong>Auditory</strong></td>';              

    while ($crs = mysqli_fetch_array($cquery)) { 

            $score_sql="SELECT * FROM test_score_pref WHERE test_id='VAK-ADULT' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs['id']."' ";
            $score_query=mysqli_query($con,$score_sql);
            $score_rs=mysqli_fetch_array($score_query); 
            $total_score[]=$score_rs['score'];
 } 
      //$content .= '<td class="rTableCell test-result-div">'.array_sum($total_score).' x 4</td> <td class="rTableCell test-result-div">'.(array_sum($total_score)*4).'</td></tr> <tr class="rTableRow career-pre-d1"><td class="rTableHead"><strong>Visual</strong></td>';  


     while ($crs1 = mysqli_fetch_array($cquery1)) { 

            $score_sql1="SELECT * FROM test_score_pref WHERE test_id='VAK-ADULT' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs1['id']."' ";
            $score_query1=mysqli_query($con,$score_sql1);
            $score_rs1=mysqli_fetch_array($score_query1);
            $total_score1[]=$score_rs1['score']; 
            } 
    //$content .= '<td class="rTableCell test-result-div">'.array_sum($total_score1).' x 4</td> <td class="rTableCell test-result-div">'.(array_sum($total_score1)*4).'</td></tr><tr class="rTableRow career-pre-d2"><td class="rTableHead"><strong>Kinesthetic</strong></td>';  


      while ($crs2 = mysqli_fetch_array($cquery2)) {


            $score_sql2="SELECT * FROM test_score_pref WHERE test_id='VAK-ADULT' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs2['id']."' ";
            $score_query2=mysqli_query($con,$score_sql2);
            $score_rs2=mysqli_fetch_array($score_query2);
            $total_score2[]=$score_rs2['score']; 
      }
     //$content .= '<td class="rTableCell test-result-div">'.array_sum($total_score2).' x 4</td><td class="rTableCell test-result-div">'.(array_sum($total_score2)*4).'</td></tr>';


 $row_total=array_sum($total_score) + array_sum($total_score1) + array_sum($total_score2);


  
  
  $content .= '</table>';

 $content .= '<div style="height: 370px; width: 100%;"></div>
    </div><br><br><br>';

    $score1=(array_sum($total_score)*4);
    $score2=(array_sum($total_score1)*4);
    $score3=(array_sum($total_score2)*4);

    


 $report2 = '<h3>VISUAL</h3>
<p>Visual learners have two sub-channels—linguistic and spatial. Learners who are visual-linguistic like to learn through written language, such as reading and writing tasks. They remember what has been written down, even if they do not read it more than once. They like to write down directions and pay better attention to lectures if they watch them. Learners who are visual-spatial usually have difficulty with the written language and do better with charts, demonstrations, videos, and other visual materials. They easily visualize faces and places by using their imagination and seldom get lost in new surroundings. To integrate this style into the learning environment:
<ul>
<li>Use graphs, charts, illustrations, or other visual aids.</li>
<li>Include outlines, concept maps, agendas, handouts, etc. for reading and taking notes.</li>
<li>Include plenty of content in handouts to reread after the learning session.</li>
<li>Leave white space in handouts for note-taking.</li>
<li>Invite questions to help them stay alert in auditory environments.</li>
<li>Post flip charts to show what will come and what has been presented.</li>
<li>Emphasize key points to cue when to takes notes.</li>
<li>Eliminate potential distractions.</li>
<li>Supplement textual information with illustrations whenever possible.</li>
<li>Have them draw pictures in the margins.</li>
<li>Have the learners envision the topic or have them act out the subject matter.</li>
</ul>
</p>';

$report1 = '<h3>AUDITORY</h3>
<p>Auditory learners often talk to themselves. They also may move their lips and read out loud. They may have difficulty with reading and writing tasks. They often do better talking to a colleague or a tape recorder and hearing what was said. To integrate this style into the learning environment:

<ul>
<li>Begin new material with a brief explanation of what is coming. Conclude with a summary of what has been covered. This is the old adage of “tell them what they are going to lean, teach them, and tell them what they have learned.”</li>
<li>Use the Socratic method of lecturing by questioning learners to draw as much information from them as possible and then fill in the gaps with you own expertise.</li>
<li>Include auditory activities, such as brainstorming, buzz groups, or Jeopardy. Leave plenty of time to debrief activities. This allows them to make connections of what they leaned and how it applies to their situation.
<li>Have the learners verbalize the questions.</li>
<li>Develop an internal dialogue between yourself and the learners.</li>
</ul></p>';

$report3 = '<h3>KINAESTHETIC</h3>
<p>Kinesthetic learners do best while touching and moving. It also has two sub-channels: kinesthetic (movement) and tactile (touch). They tend to lose concentration if there is little or no external stimulation or movement. When listening to lectures they may want to take notes for the sake of moving their hands. When reading, they like to scan the material first, and then focus in on the details (get the big picture first). They typically use color high lighters and take notes by drawing pictures, diagrams, or doodling. To integrate this style into the learning environment:
<ul>
<li>Use activities that get the learners up and moving.</li>
<li>Play music, when appropriate, during activities.</li>
<li>Use colored markers to emphasize key points on flip charts or white boards.</li>
<li>Give frequent stretch breaks (brain breaks).</li>
<li>Provide toys such as Koosh balls and Play-Dough to give them something to do with their hands.</li>
<li>To highlight a point, provide gum, candy, scents, etc. which provides a cross link of scent (aroma) to the topic at hand (scent can be a powerful cue).</li>
<li>Provide high lighters, colored pens and/or pencils.</li>
<li>Guide learners through a visualization of complex tasks.</li>
<li>Have them transfer information from the text to another medium such as a keyboard or a tablet.</li>
</ul>
</p>';



$dataPoints = array("Auditory"=>$score1,"Visual"=>$score2,"Kinesthetic"=>$score3);

$max_value=max($dataPoints);

foreach ($dataPoints as $key => $val) {
    //$content .="$key = $val\n";
    $key_value[]=$key;
}

//$content .= '<h3></h3><h3></h3><h3></h3><h3></h3>';

//$content .= '<h3>Revenue Chart of VAK Learning (ADULT) Style</h3>'; 

//$content .= '<h3></h3>';

$pdf->writeHTML($content);

//$pdf->AddPage(); 

require_once 'SVGGraph/autoloader.php';

$settings = array(
  'back_colour' => '#eee',
  'stroke_colour' => '#000',
  'back_stroke_width' => 0,
  'back_stroke_colour' => '#eee',
  'axis_colour' => '#333',
  'axis_overlap' => 2,
  'axis_font' => 'Georgia',
  'axis_font_size' => 15,
  'grid_colour' => '#666',
  'label_colour' => '#000',
  'pad_right' => 10,
  'pad_left' => 10,
  'link_base' => '/',
  'link_target' => '_top',
  'grid_division_h' => 10,
  'show_grid_h' => false,
  'minimum_grid_spacing' =>10
);
  

$graph = new Goat1000\SVGGraph\SVGGraph(700, 500,$settings);
$graph->Values($dataPoints); 
$output = $graph->fetch('HorizontalBarGraph');


/*$pdf->ImageSVG('@' . $output, $x=15, $y=30, $w='', $h='', 
$link='https://prospertheories.com/onlinetest/', $align='', $palign='', $border=0, 
$fitonpage=false);*/ 

if($max_value==$score1) {

 $freport .= $report1;  

}
if($max_value==$score2) {

 $freport .= $report2;  

}
if($max_value==$score3) {

 $freport .= $report3;  

}

$pdf->AddPage(); 
  
$pdf->writeHTML($freport);


/*$xc = 105;
$yc = 200;
$r = 50;

//print_r($dataPoints);

$pdf->SetFillColor(0, 0, 255);
$pdf->PieSector($xc, $yc, $r, 20, 120, 'FD', false, 0, 2);

$pdf->SetFillColor(0, 0, 255);
$pdf->PieSector($xc, $yc, $r, 120, 250, 'FD', false, 0, 2);

$pdf->SetFillColor(255, 0, 0);
$pdf->PieSector($xc, $yc, $r, 250, 20, 'FD', false, 0, 2);

// write labels
$pdf->SetTextColor(255,255);
$pdf->Text(105, 170, $key_value[2]. '(' .$key_val[2]. ')');
$pdf->Text(120, 200, $key_value[0]. '(' .$key_val[0]. ')'); 
$pdf->Text(65, 200, $key_value[1]. '(' .$key_val[1]. ')'); */

if($_GET['user_name']!="") {
    $pdf->Output($_GET['user_name'].'_VAK_ADULT_report.pdf', 'D'); 
    } else {
    $pdf->Output($_SESSION['flog_username'].'_VAK_ADULT_report.pdf', 'D'); 

    }


?>
 

 
  

