<?php
include("includes/db.php");
require_once('tcpdf/tcpdf.php');
session_start();

$cms_sql = "SELECT * FROM report WHERE id='1' ";  
$cms_result = mysqli_query($con, $cms_sql);  
$cms_row = mysqli_fetch_array($cms_result);
   
            $csql="SELECT * FROM inherent_personality_questions WHERE category='c1' ";
            $cquery=mysqli_query($con,$csql);
            //$crs = mysqli_fetch_array($cquery);

            $csql1="SELECT * FROM inherent_personality_questions WHERE category='c2' ";
            $cquery1=mysqli_query($con,$csql1);

            $csql2="SELECT * FROM inherent_personality_questions WHERE category='c3' ";
            $cquery2=mysqli_query($con,$csql2);


            $csql3="SELECT * FROM inherent_personality_questions WHERE category='c4' ";
            $cquery3=mysqli_query($con,$csql3);


            
            while ($crs = mysqli_fetch_array($cquery)) { 

            $score_sql="SELECT * FROM test_score_pref WHERE test_id='IP' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs['id']."' ";
            $score_query=mysqli_query($con,$score_sql);
            $score_rs=mysqli_fetch_array($score_query); 
            $total_score[]=$score_rs['score'];

            } 
             
             
             while ($crs1 = mysqli_fetch_array($cquery1)) { 

            $score_sql1="SELECT * FROM test_score_pref WHERE test_id='IP'AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs1['id']."' ";
            $score_query1=mysqli_query($con,$score_sql1);
            $score_rs1=mysqli_fetch_array($score_query1);
            $total_score1[]=$score_rs1['score']; 
            } 
            
            
             while ($crs2 = mysqli_fetch_array($cquery2)) {


            $score_sql2="SELECT * FROM test_score_pref WHERE test_id='IP' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs2['id']."' ";
            $score_query2=mysqli_query($con,$score_sql2);
            $score_rs2=mysqli_fetch_array($score_query2);
            $total_score2[]=$score_rs2['score'];
             } 
            
             
             while ($crs3 = mysqli_fetch_array($cquery3)) {

            $score_sql3="SELECT * FROM test_score_pref WHERE test_id='IP' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs3['id']."' ";
            $score_query3=mysqli_query($con,$score_sql3);
            $score_rs3=mysqli_fetch_array($score_query3);
            $total_score3[]=$score_rs3['score']; 
             } 
            
             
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
        $this->Cell(0, 15, 'Inherent Personality Report', 0, false, 'R', 0, '', 0, false, 'T', 'M');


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
$content1 .='Report: Inherent Personality </strong>';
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
$content.= $cms_row['inherent_personality']; 
$content .= '<div id="chartContainer" style="height: 370px; width: 100%;"></div>';  

$report1 = '<h3>SENSOR</h3>
<p>
<ul>
<li>Love to take action</li>
<li>Enjoy taking a leadership role</li>
<li>Like to start new projects</li>
<li>Permitting activities after completion of quiet work</li>
<li>Praising completion of successful projects</li>
<li>Providing opportunities for leadership roles</li>
<li>Giving Specific, active responsibilities</li>
</ul>
Positives :
<ul>
<li>Are resourceful, determined, practical and down-to-earth</li>
<li>Have a talent for getting things done</li>
<li>Make decisions quickly based on facts and past experience</li>
<li>Focus on actions, results and rewards</li>
<li>Like to get to the “bottom line” or “cut to the chase”</li>
<li>Enjoy the present moment</li>
<li>Work steadily with a realistic idea of how long it will take.</li>
</ul>
Negatives :
<ul>
<li>Impulsive</li>
<li>Competitive</li>
<li>Aggressive</li>
<li>Impatient</li>
<li>Disregard long-term consequences of actions/decisions</li>
<li>Under stress may alienate others</li>
<li>May be poor listeners often interrupt</li>
<li>Might create ‘messes’ for others to ‘clean up”</li>
</ul>
</p>';

$report2 = '<h3>INTUITOR</h3>
<p>
<ul>
<li>Love to respond to an intellectual change</li>
<li>Like to think about important goals and issues</li>
<li>Need time and breathing space</li>
<li>Valuing their creativity by encouraging it in discussions; allowing thinking time</li>
<li>Allowing them to design their own goals/objectives</li>
<li>Putting them with people who will value their skills</li>
<li>Taking the time to talk with them about things that are interesting to them</li>
</ul>
Positives :
<ul>
<li>Are visionary, seem to see into the future and are good, long-range planners</li>
<li>Love to learn new skills</li>
<li>Have great imaginations</li>
<li>Focus on how things can be improved</li>
<li>Are able to identify creative solutions and fresh and novel approaches</li>
</ul>
Negatives :
<ul>
<li>Absent-minded” scattered</li>
<li>Long on vision, short on action</li>
<li>Avoid nitty-gritty, hates phone coverage</li>
<li>Hard to read</li>
<li>May come across as ‘superior’, arrogant, or condescending</li>
<li>May not follow-through on tasks</li>
<li>May procrastinate</li>
</ul>
</p>';

$report3 = '<h3>FEELER</h3>
<p>
<ul>
<li>Enjoy personal attention</li>
<li>Like being helpful to others</li>
<li>Like hearing about and expressing feelings</li>
<li>Praising a good effort</li>
<li>Allowing opportunities for them to help</li>
<li>Permitting creative and expressive activities</li>
<li>Sharing the personal part of your reactions</li>
</ul>
Positives :
<ul>
<li>Are good at building rapport and communicating tactfully</li>
<li>Consider the impact on other people when making decisions</li>
<li>Have a talent for empathizing and creating harmony</li>
<li>Are naturally friendly and have a good sense of humor</li>
<li>Take an interest in the person behind the job</li>
<li>Treat each person uniquely</li>
</ul>
Negatives :
<ul>
<li>Overly personalize situations</li>
<li>Relationships can cloud judgment</li>
<li>Might overlook important details</li>
<li>Lack of planning can cause disorganization</li>
<li>May spend too much time socializing</li>
<li>Ask a feeler “how are you” and they will tell you more than you ever wanted to know.</li>
</ul>
</p>';

$report4 = '<h3>THINKER</h3>
<p>
<ul>
<li>Love to be right and hate to be wrong</li>
<li>Like to take their time to get things done</li>
<li>Like working with others who appreciate their capabilities</li>
<li>Praising neatness</li>
<li>Praising completion of work</li>
<li> Praising thoroughness and detail</li>
<li>Allowing them to set their own learning and testing schedule</li>
<li>Grouping them with  people who appreciate them</li>
</ul>
Positives :
<ul>
<li>Are good at putting things in order.</li>
<li>Have a talent for analyzing a problem or situation</li>
<li>Make objective decisions based on logic</li>
<li>Tend to be brief and businesslike</li>
<li>Value accuracy and preciseness</li>
<li>Treat people fairly</li>
<li>Follow policies and rules</li>
<li>Are sought out for problem solving abilities</li>
</ul>
Negatives :
<ul>
<li>Can be overly cautious or too slow</li>
<li>Might miss the forest for the trees</li>
<li>Can hurt other’s feelings</li>
<li>Might not give enough positive feedback</li>
<li>Their knack for remembering policy, adhering to policy and attention to detail can cause a Feeler to think the Thinker is looking for things to criticize</li>
</ul>
</p>';

$dataPoints = array("SENSOR"=>$score1,"INTUITOR"=>$score2,"FEELER"=>$score3,"THINKER"=>$score4);
//arsort($dataPoints);

$max_value=max($dataPoints);

foreach ($dataPoints as $key => $val) {
    //$content .="$key = $val\n";
    $key_value[]=$key;
}

//$content .= '<h3></h3><h3></h3><h3></h3>  ';

//$content .= '<h3>Revenue Chart of Inherent Personality</h3>'; 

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
    $pdf->Output($_GET['user_name'].'_IP_report.pdf', 'D'); 
    } else {
    $pdf->Output($_SESSION['flog_username'].'_IP_report.pdf', 'D'); 

    }

 
?>



