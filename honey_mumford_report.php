<?php
include("includes/db.php");
require_once('tcpdf/tcpdf.php');
session_start();

$cms_sql = "SELECT * FROM report WHERE id='1' ";  
$cms_result = mysqli_query($con, $cms_sql);  
$cms_row = mysqli_fetch_array($cms_result);
   
            $csql="SELECT * FROM honey_mumford_questions WHERE category='A' ";
            $cquery=mysqli_query($con,$csql);
            //$crs = mysqli_fetch_array($cquery);

            $csql1="SELECT * FROM honey_mumford_questions WHERE category='R' ";
            $cquery1=mysqli_query($con,$csql1);

            $csql2="SELECT * FROM honey_mumford_questions WHERE category='T' ";
            $cquery2=mysqli_query($con,$csql2);


            $csql3="SELECT * FROM honey_mumford_questions WHERE category='P' ";
            $cquery3=mysqli_query($con,$csql3);


            
            while ($crs = mysqli_fetch_array($cquery)) { 

            $score_sql="SELECT * FROM test_score_pref WHERE test_id='HM' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs['id']."' ";
            $score_query=mysqli_query($con,$score_sql);
            $score_rs=mysqli_fetch_array($score_query); 
            $total_score[]=$score_rs['score'];

            } 
             /*if(array_sum($total_score)>=13 && array_sum($total_score)<=20) { echo "Very strong preference"; }
             if(array_sum($total_score)>=11 && array_sum($total_score)<=12) { echo "Strong preference"; }
             if(array_sum($total_score)>=7 && array_sum($total_score)<=10) { echo "Moderate preference"; }
             if(array_sum($total_score)>=4 && array_sum($total_score)<=6) { echo "Low preference"; }
             if(array_sum($total_score)>=0 && array_sum($total_score)<=3) { echo "Very low preference"; }*/
             
             while ($crs1 = mysqli_fetch_array($cquery1)) { 

            $score_sql1="SELECT * FROM test_score_pref WHERE test_id='HM'AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs1['id']."' ";
            $score_query1=mysqli_query($con,$score_sql1);
            $score_rs1=mysqli_fetch_array($score_query1);
            $total_score1[]=$score_rs1['score']; 
            } 
            /*if(array_sum($total_score1)>=18 && array_sum($total_score1)<=20) { echo "Very strong preference"; }
             if(array_sum($total_score1)>=15 && array_sum($total_score1)<=17) { echo "Strong preference"; }
             if(array_sum($total_score1)>=12 && array_sum($total_score1)<=14) { echo "Moderate preference"; }
             if(array_sum($total_score1)>=9 && array_sum($total_score1)<=11) { echo "Low preference"; }
             if(array_sum($total_score1)>=0 && array_sum($total_score1)<=8) { echo "Very low preference"; }*/
            
             while ($crs2 = mysqli_fetch_array($cquery2)) {


            $score_sql2="SELECT * FROM test_score_pref WHERE test_id='HM' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs2['id']."' ";
            $score_query2=mysqli_query($con,$score_sql2);
            $score_rs2=mysqli_fetch_array($score_query2);
            $total_score2[]=$score_rs2['score'];
             } 
            /*if(array_sum($total_score2)>=16 && array_sum($total_score2)<=20) { echo "Very strong preference"; }
             if(array_sum($total_score2)>=14 && array_sum($total_score2)<=15) { echo "Strong preference"; }
             if(array_sum($total_score2)>=11 && array_sum($total_score2)<=13) { echo "Moderate preference"; }
             if(array_sum($total_score2)>=8 && array_sum($total_score2)<=10) { echo "Low preference"; }
             if(array_sum($total_score2)>=0 && array_sum($total_score2)<=7) { echo "Very low preference"; }*/
             
             while ($crs3 = mysqli_fetch_array($cquery3)) {

            $score_sql3="SELECT * FROM test_score_pref WHERE test_id='HM' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs3['id']."' ";
            $score_query3=mysqli_query($con,$score_sql3);
            $score_rs3=mysqli_fetch_array($score_query3);
            $total_score3[]=$score_rs3['score']; 
             } 
            /*if(array_sum($total_score3)>=17 && array_sum($total_score3)<=20) { echo "Very strong preference"; }
             if(array_sum($total_score3)>=15 && array_sum($total_score3)<=16) { echo "Strong preference"; }
             if(array_sum($total_score3)>=12 && array_sum($total_score3)<=14) { echo "Moderate preference"; }
             if(array_sum($total_score3)>=9 && array_sum($total_score3)<=11) { echo "Low preference"; }
             if(array_sum($total_score3)>=0 && array_sum($total_score3)<=8) { echo "Very low preference"; }*/
             
    $score1=array_sum($total_score);
    $score2=array_sum($total_score1);
    $score3=array_sum($total_score2);
    $score4=array_sum($total_score3);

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
        $this->Cell(0, 15, 'Learning Style 2 (HM) Report', 0, false, 'R', 0, '', 0, false, 'T', 'M');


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

$content1 .='Report: Learning Style 2 (HM) </strong>';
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
$content.= $cms_row['learning_style2']; 
$content .= '<div id="chartContainer" style="height: 370px; width: 100%;"></div>';  



$report1 = '<h3>ACTIVISTS</h3>
<p>Activist prefer practical oriented activity. Their focus is more on the present, here and the now and their philosophy is “I will try anything once.” they are  enthusiastic gregarious and open minded. They immerse themselves completely into a new experience and thrive on challenges. They are constantly involved in activity .They tackle problems by brainstorming. They seek attention and like to be the centre of all activities. They get bored easily if implementation is long term. They sometimes tend to act first without considering the consequences. 

Activists learn best when:
<ul>
<li>involved in new experiences, problems and opportunities;</li>
<li>thrown in at the deep end;</li>
<li>working with others in problem solving, games, role-playing exercises;</li>
<li>able to lead a group. </li>
</ul>
Activists learn least when:
<ul>
<li>listening to lectures or reading long explanations;</li>
<li>reading, writing and thinking on their own;</li>
<li>analysing and interpreting lots of data;</li>
<li>following precise instructions.</li>
</ul>
</p>';

$report3 = '<h3>THEORISTS</h3>
<p>They are perfectionist and they integrate observations into complex but logically sound theories. They are rational and logical and explore theories and methodology of the subject before arriving at any conclusion. They can understand any complex situations and think out the problems in a vertical step by step logical way. Their philosophy is based of rationality and logic. “If its logic then its good.” questions they frequently ask are, “Does it make sense?” “how does this fit with that?” “what are the basic assumptions?” There is a clear and obvious purpose to their activity They tend to be detached, and are uncomfortable  with subjective judgements, lateral thinking and anything flipint.
<p><strong>Theorists learn best when: </strong></p>

<ul>
  <li>an activity is backed up by ideas and concepts that form a model, system or theory;</li>
  <li>in a structured situation with a clear purpose;</li>
  <li>they have the chance to question and probe;</li>
  <li>required to understand a complex situation.</li>
</ul>

<p><strong>Theorists learn least:</strong></p>

<ul>
  <li>in situations that emphasise emotions and feelings;</li>
  <li>when activities are unstructured or ambiguous;</li>
  <li>when asked to act without knowing the principles or concepts involved.</li>
</ul>
</p>';

$report2 = '<h3>REFLECTORS</h3>
<p>They are thoughtful observers, they ponder on experiences and observe them from different perspective. They  collect data and arrive at conclusions after careful considerations. They keep reviewing  their decisions and judgements. Their philosophy is to be cautious.  They prefer to take a back seat and do not like much attention on them, and observe passively. They will listen carefully and get the drift of discussion before making their own point. They always look at the larger picture which would include past, present and others observations as well as their own. They keep a low profile and appear slightly distant to others. 
<p><strong>Reflectors learn best when:</strong></p>

<ul>
  <li>able to stand back and observe first;</li>
  <li>given time to think and investigate before commenting or acting;</li>
  <li>given an opportunity to review what has happened;</li>
  <li>&nbsp;doing tasks without tight deadlines.</li>
</ul>

<p><strong>Reflectors learn least when: </strong></p>

<ul>
  <li>forced to take a lead in a group;</li>
  <li>doing things without preparation;</li>
  <li>rushed by deadlines.</li>
</ul>
</p>';


$report4 = '<h3>PRAGMATISTS</h3>
<p>They are essentially practical, down to earth people, who believe in practical decisions and find solutions to problems. They respond to problems and opportunities, and take it as a challenge. Their philosophy is -”there is always a better way” “if it works its good.” They like to get on with things and like to work quickly and confidently with ideas that attract them. They can relate to successful role models and they implement what they have learnt. When they realise relevance what they learn is easily transferred to implementing it. They tend to be impatient with ruminating and open ended discussions. They like to take shortcuts and work out techniques which would make work easier. 
<p><strong>Pragmatists learn best when: </strong></p>

<ul>
  <li>there is an obvious link between the topic and a current need;</li>
  <li>they are shown techniques with clear practical advantages;</li>
  <li>&nbsp;they can try things out with feedback from an expert;</li>
  <li>&nbsp;they can copy an example, or emulate a role model.</li>
</ul>

<p><strong>Pragmatists learn least when: </strong></p>

<ul>
  <li>there is no immediate practical benefit;</li>
  <li>there are no clear guidelines on how to do it;</li>
  <li>it appears to be &lsquo;all theory&rsquo;</li>
</ul></p>';

$dataPoints = array("ACTIVIST"=>$score1,"REFLECTOR"=>$score2,"THEORIST"=>$score3,"PRAGMATIST"=>$score4);

//arsort($dataPoints);
$max_value=max($dataPoints);

foreach ($dataPoints as $key => $val) {
   //$content .="$key = $val\n";
    $key_value[]=$key;
}


//$content .= '<br><br><h3>Revenue Chart of Learning Style 2 (HM)</h3>'; 

//$content .= ucfirst($_SESSION['flog_username']). ' is under type of ' .$key_value[0]; 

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
if($max_value==$score4) {

 $freport .= $report4;  

}

  
$pdf->AddPage(); 
  
$pdf->writeHTML($freport);

/*$xc = 105;
$yc = 110;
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
$pdf->Text(105, 75, $key_value[0]);
$pdf->Text(120, 115, $key_value[1]);*/  


if($_GET['user_name']!="") {
    $pdf->Output($_GET['user_name'].'_HM_report.pdf', 'D'); 
    } else {
    $pdf->Output($_SESSION['flog_username'].'_HM_report.pdf', 'D'); 
     
    }

 
?>



