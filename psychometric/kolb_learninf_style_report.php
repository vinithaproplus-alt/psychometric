<?php
include("includes/db.php");
require_once('tcpdf/tcpdf.php');
session_start();

$cms_sql = "SELECT * FROM report WHERE id='1' ";  
$cms_result = mysqli_query($con, $cms_sql);  
$cms_row = mysqli_fetch_array($cms_result);
   
            $csql="SELECT * FROM kolb_questions WHERE category='CE' ";
            $cquery=mysqli_query($con,$csql);
            //$crs = mysqli_fetch_array($cquery);

            $csql1="SELECT * FROM kolb_questions WHERE category='RO' ";
            $cquery1=mysqli_query($con,$csql1);

            $csql2="SELECT * FROM kolb_questions WHERE category='AC' ";
            $cquery2=mysqli_query($con,$csql2);


            $csql3="SELECT * FROM kolb_questions WHERE category='AE' ";
            $cquery3=mysqli_query($con,$csql3);


            
            while ($crs = mysqli_fetch_array($cquery)) { 

            $score_sql="SELECT * FROM test_score_pref WHERE test_id='KLS' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs['id']."' ";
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

            $score_sql1="SELECT * FROM test_score_pref WHERE test_id='KLS'AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs1['id']."' ";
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


            $score_sql2="SELECT * FROM test_score_pref WHERE test_id='KLS' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs2['id']."' ";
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

            $score_sql3="SELECT * FROM test_score_pref WHERE test_id='KLS' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs3['id']."' ";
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
        $this->Cell(0, 15, 'Learning Style 1 (KLS) Report', 0, false, 'R', 0, '', 0, false, 'T', 'M');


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
$content1 .='Report: Learning Style 1 (KLS) </strong>';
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
$content2 = '<br><br>'; 
$pdf->writeHTML($content2);  
$content.= $cms_row['learning_style1']; 
$content .= '<div id="chartContainer" style="height: 370px; width: 100%;"></div>';

$report4 = '<h3>CONVERGER</h3>
<h3>ABSTRACT- CEPTUALISATION/ACTIVE-EXPERIMENTER</h3>
<p>GREATEST STRENGTH OF THIS APPROACH LIES IN PROBLEM SOLVING, DECISION MAKING AND PRACTICAL APPLICATION OF IDEAS. THEY WILL WANT TO LEARN BY UNDERSTANDING HOW THINGS WORK IN PRACTICE. THEY PREFER TO WORK INDEPENDENTLY. PEOPLE WITH A CONVERGING LEARNING STYLE ARE MORE ATTRACTED TO TECHNICAL TASKS AND PROBLEMS THAN SOCIAL OR INTERPERSONAL ISSUES A CONVERGING LEARNING STYLE ENABLES SPECIALIST AND TECHNOLOGY ABILITIES. THEY TEND TO DO BEST IN SITUATION WHERE THERE IS A SINGLE BEST SOLUTION OR ANSWER TO A PROBLEM. THEY PREFER TO WORK BY THEMSELVES THINKING CAREFULLY AND ACTING INDEPENDENTLY. THEY LEARN THROUGH INTERACTION AND COMPUTER BASED LEARNING IS EFFECTIVE THAN OTHER METHODS.</p>';

$report3 = '<h3>ASSIMILATORS</h3>
<h3>ABSTRACT- CEPTUALISATION/REFECTIVE-OBSERVER</h3>
<p>GREATEST STRENGTH OF THIS APPROACH IS THAT THEY HAVE MOST COGNITIVE APPROACH PREFERENCE TO CONCISE LOGICAL APPROACH.THEY PREFER ORGANISED AND STRUCTURED LEARNING PEOPLE WITH ASSIMILATING LEARNING STYLE ARE LESS FOCUSED ON PEOPLE AND MORE INTERESTING IN IDEA. THEY WILL ASK “WHAT IS THERE I CAN KNOW”, THEY EXCEL AT UNDERSTANDING WIDE RANGING INFORMATION. INDIVIDUALS WHO WORK IN MATH AND BASIC SCIENCES TEND TO HAVE THIS TYPE OF LEARNING STYLE. ASSIMILATORS ARE NOT GREATLY CONCERNED OF PRACTICAL APPLICATION OF THEORIES. ASSIMILATORS ALSO ENJOY WORK THAT INVOLVES PLANNING AND RESEARCH. THE BEST WAY TO TEACH AN ASSIMILATOR IS WITH LECTURES THAT START FROM HIGH-LEVEL CONCEPTS AND WORK DOWN TO THE DETAIL. GIVE THEM READING MATERIAL, ESPECIALLY ACADEMIC STUFF AND THEY’LL GOBBLE IT DOWN. DO NOT TEACH THROUGH PLAY WITH THEM AS THEY LIKE TO STAY SERIOUS.</p>';

$report2 = '<h3>DIVERGERS</h3>
<h3>CONCRETE-EXPERIANCER/REFLECTIVE-OBSERVER</h3>
<p>THE DIVERGERS DOMINANT ABILITIES ARE SEEING THE “BIG PICTURE” AND ORGANISING SMALLER BITS OF INFORMATION INTO A MEANINGFUL WHOLE. THEY ARE SENSITIVE, THEY LOOK AT THINGS FROM DIFFERENT PERSPECTIVE. THEY PREFER TO WATCH RATHER THAN DO. DIVERGERS PERFORM BETTER IN SITUATION THAT REQUIRES IDEA GENERATION, EXAMPLE: BRAINSTORMING. PEOPLE WITH DIVERGING LEARNING STYLE HAVE BROAD CULTURAL INTEREST. THEY ARE INTERESTED IN PEOPLE, TEND TO BE IMAGINATIVE AND EMOTIONAL. THEY LIKE TO RECEIVE CONSTRUCTIVE FEEDBACK.ARTIST, MUSICIANS, COUNSELORS, AND PEOPLE WITH A STRONG INTEREST IN FINE ART, HUMANITY AND LIBERAL ARTS TEND TO HAVE THIS LEARNING STYLE.THEY LIKE TO LEARNING VIA LOGICAL INSTRUCTION OR HANDS ON EXPLORATION WITH CONVERSATIONS THAT LEAD TO DISCOVERY.</p>';


$report1 = '<h3>ACCOMODATORS</h3>
<h3>CONCRETE-EXPERIANCER/ACTIVE-EXPERIMENTOR
</h3>
<p>GREATEST STRENGTH LIE IN HAVING THE MOST HANDS-ON APPROACH, WITH A STRONG PREFERENCE RATHER THAN THINKING. THEY LIKE TO ASK “WHAT IF?” AND “WHY NOT?” TO SUPPORT THE ACTION FIRST APPROACH. THEY DO NOT LIKE ROUTINE AND LIKE TAKE CREATIVE RISKS TO SEE WHAT HAPPENS. THESE LEARNERS ARE GOOD WITH COMPLEXITY AND ARE ABLE TO SEE RELATIONSHIP AMONG ASPECT OF A SYSTEM. ACCOMMODATIONS PREFER TO BE ACTIVE PARTICIPANTS IN THEIR LEARNING. THEY ARE GOOD AT THINKING ON THEIR FEET AND CHANGING THEIR PLANS SPONTANISELY IN RESPONSE TO NEW INFORMATION. OUT OF ALL 4 LEARNING STYLES, ACCOMMODATORS TEND TO BE THE GREATEST RISK TAKERS. THEY LIKE TO EXPLORE COMPLEXITY BY DIRECT INTERACTION AND LEARN BETTER BY THEMSELVES THAN WITH OTHER PEOPLE. AS MIGHT BE EXPECTED THEY LIKE HANDS ON AND PRACTICAL LEARNING RATHER THAN LECTURES.</p>';

$dataPoints = array("Concrete Experience"=>$score1,"Reflective Observation"=>$score2,"Abstract Conceptualization"=>$score3,"Active Experimentation"=>$score4);
//arsort($dataPoints);

$max_value=max($dataPoints);

foreach ($dataPoints as $key => $val) {
    //$content .="$key = $val\n";
    $key_value[]=$key;
}

//$content .= '<br><br><h3>Revenue Chart of Learning Style 1 (KLS)</h3>'; 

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

 $freport .= $report21;  

}
if($max_value==$score3) {

 $freport .= $report3;  

}
if($max_value==$score4) {

 $freport .= $report4;  

} 

$pdf->AddPage(); 
  
$pdf->writeHTML($freport);

//$content .= ucfirst($_SESSION['flog_username']). ' is under type of ' .$key_value[0]; 

  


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
    $pdf->Output($_GET['user_name'].'_KLS_report.pdf', 'D'); 
    } else {
    $pdf->Output($_SESSION['flog_username'].'_KLS_report.pdf', 'D'); 

    }

 
?>



