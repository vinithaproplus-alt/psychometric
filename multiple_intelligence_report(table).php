<?php
include("includes/db.php");
require_once('tcpdf/tcpdf.php');

session_start();

$cms_sql = "SELECT * FROM report WHERE id='1' ";  
$cms_result = mysqli_query($con,$cms_sql);
$cms_row = mysqli_fetch_array($cms_result);

$qsql1="SELECT * FROM multiple_intelligence_questions";
            $qquery1=mysqli_query($con,$qsql1);
            $qrows1=mysqli_num_rows($qquery1);
            $qrow=$qrows1/10;


            $qsql="SELECT * FROM multiple_intelligence_questions LIMIT 0,".$qrow." ";
            $qquery=mysqli_query($con,$qsql);

            $csql="SELECT * FROM multiple_intelligence_questions LIMIT 0,10 ";
            $cquery=mysqli_query($con,$csql);
            //$crs = mysqli_fetch_array($cquery);

            $csql1="SELECT * FROM multiple_intelligence_questions LIMIT 10,10 ";
            $cquery1=mysqli_query($con,$csql1);

            $csql2="SELECT * FROM multiple_intelligence_questions LIMIT 20,10 ";
            $cquery2=mysqli_query($con,$csql2);

            $csql3="SELECT * FROM multiple_intelligence_questions LIMIT 30,10 ";
            $cquery3=mysqli_query($con,$csql3);

            $csql4="SELECT * FROM multiple_intelligence_questions LIMIT 40,10 ";
            $cquery4=mysqli_query($con,$csql4);

            $csql5="SELECT * FROM multiple_intelligence_questions LIMIT 50,10 ";
            $cquery5=mysqli_query($con,$csql5);

            $csql6="SELECT * FROM multiple_intelligence_questions LIMIT 60,10 ";
            $cquery6=mysqli_query($con,$csql6);

            $csql7="SELECT * FROM multiple_intelligence_questions LIMIT 70,10 ";
            $cquery7=mysqli_query($con,$csql7);

            $csql8="SELECT * FROM multiple_intelligence_questions LIMIT 80,10 ";
            $cquery8=mysqli_query($con,$csql8);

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
            'http://upbright.org/',       // Link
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
        $this->Cell(0, 15, 'Multiple Intelligence Report', 0, false, 'R', 0, '', 0, false, 'T', 'M');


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

    $this->Cell(30, 10, 'Upbright.org', 0, false, 'C', 0, '', 0, false, 'T', 'M');

     $this->Cell(130, 10, 'Copyright © 2019 UP BRIGHT.', 0, false, 'C', 0, '', 0, false, 'T', 'M');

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
$content1 .='Report: Multiple Intelligence </strong>';
$pdf->writeHTML($content1);  
$pdf->SetTitle("Report - Upbright.org"); 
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
$content.= $cms_row['multiple_intelligence']; 

$content .= '<h3></h3><h3></h3><h3></h3><h3></h3><h3></h3><h3></h3><h3></h3><h3></h3><h3></h3>';

$content .= '<style>.form-horizontal .control-group { margin-bottom: 15px !important; }.control-label {  width: 280px !important; }.form-horizontal .controls { margin-top: 7px !important;}.rTable {display: table;width: 100%;}.rTableRow {display: table-row; height:20px;text-align:center;}.rTableCell, .rTableHead {display: table-cell;padding: 25px 20px;border: 1px solid #999999; text-align:center; height: 50px;}.rTableCell { text-align: center; }.rTableHeading {display: table-header-group;font-weight: bold;}.rTableFoot {display: table-footer-group;font-weight: bold;background-color: #ddd;}.rTableBody {display: table-row-group;}.test-result-div {color: #ff0000;font-weight: bold;}.total-test-result-div {color: #FF0000;font-weight: bold;}.career-pre-real { background-color: #ffcccc; }.career-pre-inves { background-color: #e6ccff; }.career-pre-artistic { background-color: #c2c2a3; }.career-pre-social { background-color: #d9ffb3; }.career-pre-enterprise { background-color: #99ff33;  }.career-pre-conven { background-color: #ccccff;  }.career-pre-strong { background-color: #CDFCF9;  }.career-pre-artistic-lite { background-color: #BCC1C1; }.career-pre-exist { background-color: #D7E0E2;  }.career-pre-d1 { background-color: #B2A6BC;  }.career-pre-d2 { background-color: #B3D0E1;  }.career-pre-d3 { background-color: #ECF68A;  }.career-pre-d4 { background-color: #89BC85;  }.career-pre-d5 { background-color: #4C9F5C;  }.career-pre-d6 { background-color: #AE827F;  }.career-pre-d7 { background-color: #91F6EE;  }.table-total { margin-top: -21px; }.rTableCell.total { border:0px solid #999999; } .table-responsive { overflow-y: hidden; }</style>

<div id="chartContainer" style="height: 370px; width: 100%;"></div>
<div class="table_responsive">

              
    <table class="rTable table table-striped table-hover table-bordered">

  
            <tr class="rTableRow career-pre-real">  

   <td class="rTableHead" valign="middle"><strong>SNO</strong></td>';              

  while ($qrs = mysqli_fetch_array($qquery)) { 

    $content .= '<td class="rTableCell" valign="middle">'.$qrs['id'].'</td>';

    } 

      $content .= '</tr>

   <tr class="rTableRow career-pre-d2">  

   <td class="rTableHead"><strong># of 1’s </strong></td>';             

  while ($crs = mysqli_fetch_array($cquery)) { 

            $score_sql="SELECT * FROM test_score_pref WHERE test_id='MII' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs['id']."' ";
            $score_query=mysqli_query($con,$score_sql);
            $score_rs=mysqli_fetch_array($score_query); 
            $total_score[]=$score_rs['score'];
          }

             while ($crs1 = mysqli_fetch_array($cquery1)) { 

            $score_sql1="SELECT * FROM test_score_pref WHERE test_id='MII' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs1['id']."' ";
            $score_query1=mysqli_query($con,$score_sql1);
            $score_rs1=mysqli_fetch_array($score_query1);
            $total_score1[]=$score_rs1['score']; 
           } 

           while ($crs2 = mysqli_fetch_array($cquery2)) { 

            $score_sql2="SELECT * FROM test_score_pref WHERE test_id='MII' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs2['id']."' ";
            $score_query2=mysqli_query($con,$score_sql2);
            $score_rs2=mysqli_fetch_array($score_query2);
            $total_score2[]=$score_rs2['score']; 
           } 

           while ($crs3 = mysqli_fetch_array($cquery3)) { 

            $score_sql3="SELECT * FROM test_score_pref WHERE test_id='MII' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs3['id']."' ";
            $score_query3=mysqli_query($con,$score_sql3);
            $score_rs3=mysqli_fetch_array($score_query3);
            $total_score3[]=$score_rs3['score']; 
           } 

           while ($crs4 = mysqli_fetch_array($cquery4)) { 

            $score_sql4="SELECT * FROM test_score_pref WHERE test_id='MII' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs4['id']."' ";
            $score_query4=mysqli_query($con,$score_sql4);
            $score_rs4=mysqli_fetch_array($score_query4);
            $total_score4[]=$score_rs4['score']; 
           } 


           while ($crs5 = mysqli_fetch_array($cquery5)) { 

            $score_sql5="SELECT * FROM test_score_pref WHERE test_id='MII' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs5['id']."' ";
            $score_query5=mysqli_query($con,$score_sql5);
            $score_rs5=mysqli_fetch_array($score_query5);
            $total_score5[]=$score_rs5['score']; 
           } 

           while ($crs6 = mysqli_fetch_array($cquery6)) { 

            $score_sql6="SELECT * FROM test_score_pref WHERE test_id='MII' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs6['id']."' ";
            $score_query6=mysqli_query($con,$score_sql6);
            $score_rs6=mysqli_fetch_array($score_query6);
            $total_score6[]=$score_rs6['score']; 
           } 


           while ($crs7 = mysqli_fetch_array($cquery7)) { 

            $score_sql7="SELECT * FROM test_score_pref WHERE test_id='MII' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs7['id']."' ";
            $score_query7=mysqli_query($con,$score_sql7);
            $score_rs7=mysqli_fetch_array($score_query7);
            $total_score7[]=$score_rs7['score']; 
           } 

           while ($crs8 = mysqli_fetch_array($cquery8)) { 

            $score_sql8="SELECT * FROM test_score_pref WHERE test_id='MII' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs8['id']."' ";
            $score_query8=mysqli_query($con,$score_sql8);
            $score_rs8=mysqli_fetch_array($score_query8);
            $total_score8[]=$score_rs8['score']; 
           } 


     $content .= '<td class="rTableCell">'.array_sum($total_score).'</td>
     <td class="rTableCell">'.array_sum($total_score1).'</td>
     <td class="rTableCell">'.array_sum($total_score2).'</td>
     <td class="rTableCell">'.array_sum($total_score3).'</td>
     <td class="rTableCell">'.array_sum($total_score4).'</td>
     <td class="rTableCell">'.array_sum($total_score5).'</td>
     <td class="rTableCell">'.array_sum($total_score6).'</td>
     <td class="rTableCell">'.array_sum($total_score7).'</td>
     <td class="rTableCell">'.array_sum($total_score8).'</td>


      </tr>
  

       <tr class="rTableRow career-pre-d1">

        <td class="rTableHead"><strong>Multiply</strong></td> 

     <td class="rTableCell">x10</td>
     <td class="rTableCell">x10</td>
     <td class="rTableCell">x10</td>
     <td class="rTableCell">x10</td>
     <td class="rTableCell">x10</td>
     <td class="rTableCell">x10</td>
     <td class="rTableCell">x10</td>
     <td class="rTableCell">x10</td>
     <td class="rTableCell">x10</td>


    
    
     
  </tr>


   <tr class="rTableRow career-pre-d3">

        <td class="rTableHead"><strong>Multiplied Score </strong></td>

     <td class="rTableCell test-result-div">'.(array_sum($total_score)*10).'</td>
     <td class="rTableCell test-result-div">'.(array_sum($total_score1)*10).'</td>
     <td class="rTableCell test-result-div">'.(array_sum($total_score2)*10).'</td>
     <td class="rTableCell test-result-div">'.(array_sum($total_score3)*10).'</td>
     <td class="rTableCell test-result-div">'.(array_sum($total_score4)*10).'</td>
     <td class="rTableCell test-result-div">'.(array_sum($total_score5)*10).'</td>
     <td class="rTableCell test-result-div">'.(array_sum($total_score6)*10).'</td>
     <td class="rTableCell test-result-div">'.(array_sum($total_score7)*10).'</td>
     <td class="rTableCell test-result-div">'.(array_sum($total_score8)*10).'</td>  


     
     
  </tr>

  
 </table>

<div id="chartContainer" style="height: 370px; width: 100%;"></div>


    </div><br><br><br><br><br><br><br>';

    $score1=(array_sum($total_score)*10);
    $score2=(array_sum($total_score1)*10);
    $score3=(array_sum($total_score2)*10);
    $score4=(array_sum($total_score3)*10);
    $score5=(array_sum($total_score4)*10);
    $score6=(array_sum($total_score5)*10);
    $score7=(array_sum($total_score6)*10);
    $score8=(array_sum($total_score7)*10);
    $score9=(array_sum($total_score8)*10);

    $report1 = '<h3>Naturalist Intelligence :</h3>
<p>The naturalist intelligence involves the full range of knowing that occurs in and through our
encounters with the natural world including our recognition, appreciation, and understanding of
the natural environment. It involves such capacities as species discernment, communion with the
natural world and its phenomena, and the ability to recognize and classify various flora and fauna.</p>
<p>If the naturalist intelligence is one of your strengths you have a profound love for the outdoors,
animals, plants, and almost any natural object. You are probably fascinated by and noticeably
affected by such things as the weather, changing leaves in the fall, the sound of the wind, the
warm sun or lack thereof, or an insect in the room. At a young age you were likely nature
collectors, adding such things as bugs, rocks leaves, seashells, sticks, and so on to your
collections. You probably brought home all manner and kinds of stray animals and today you may
have several pets and want more. You tend to have an affinity with and respect for all living
beings.</p>';
    $report2 = '<h3>Musical-Rhythmic Intelligence :</h3><p>This is the knowing that happens through sound and vibration. In the original research on the
theory of multiple intelligences this intelligence was called musical-rhythmic intelligence.
However, it is not limited to music and rhythm so I’m calling it auditory-vibrational, for it deals
with the whole realm of sound, tones, beats, and vibrational patterns as well as music.</p><p>If you are strong in this intelligence area you likely have a love of music and rhythmic patterns.
You are probably very sensitive to sounds in the environment; the chirp of cricket, rain on the
roof, varying traffic patterns. You may study and work better with music in the background. You
can often reproduce a melody or rhythmic pattern after hearing it only once. Various sounds,
tones, and rhythms may have a visible effect on you--others can often see a change in facial
expressions, body movement, or emotional responses. You probably like to create music and you
enjoy listening to a wide variety of music. You may be skilled at mimicking sounds, language
accents, and others’ speech patterns, and you can probably readily recognize different musical
instruments in a composition.</p>';
    $report3 = '<h3>Mathematical-Logical Intelligence :</h3><p>This intelligence uses numbers, math, and logic to find and understand the various patterns that
occur in our lives: thought patterns, number patterns, visual patterns, color patters, and so on. It
begins with concrete patterns in the real world but gets increasingly abstract as we try to
understand relationships of the patterns we have seen.</p><p>If you happen to be a logical-mathematically inclined person you tend to think more conceptually
and abstractly and are often able to see patterns and relationships that others miss. You probably
like to conduct experiments, to solve puzzles and other problems, to ask cosmic questions, and
analyze circumstances and people’s behavior. You most likely enjoy working with numbers and
mathematical formulas and operations, and you love the challenge of a complex problem to solve.
You are probably systematic and organized, and you likely always have a logical rationale or
argument for what you are doing or thinking at any given time.</p>';
    $report4 = '<h3>Existentialist :</h3><p>There are many people who feel that there should be a ninth intelligence, existential intelligence (A.K.A.: “wondering smart, cosmic smart, spiritually smart, or metaphysical intelligence”). The possibility of this intelligence has been alluded to by Howard Gardner in several of his works. He has stated that existential intelligence might be manifest in someone who is concerned with fundamental questions about existence, or who questions the intricacies of existence. And while Professor Gardner has offered a preliminary definition as:  “Individuals who exhibit the proclivity to pose and ponder questions about life, death, and ultimate realities,” he has not fully confirmed, endorsed, or described this intelligence.</p><p>if he offered an official definition it would open a can of worms best left out of the arena of education. Or, since a great deal of the importance and credibility of Gardner’s work rests on neurological evidence of site specific locations within the brain, it might be that it is a bit risky for any author or scientist to definitively pinpoint the exact biological seat of spiritual wonder or cosmic awareness without offending any number of people, or some cultural or religious groups. I think it is important to remember that part of the power of Gardner’s work depends upon careful examination of the available data and scientific evidence. So, at this point in time, it might be safer to say that existential intelligence is the “half” in 8-1/2 intelligences that comprise MI Theory.</p>';
    $report5 = '<h3>Interpersonal :</h3><p>This is the person-to-person way of knowing. It is the knowing that happens when we work with
and relate to other people, often as part of a team. This way of knowing also asks use to develop a
whole range of social skills that are needed for effective person-to-person communication and
relating.</p><p>If this person-to-person way of knowing is more developed in you, you learn through personal
interactions. You probably have lots of friends, show a great deal of empathy for other people and
exhibit a deep understanding of other points of view. You probably love team activities of all kinds
and are a good team member--you “pull your own weight” and often much more! You are
sensitive to other people’s feelings and ideas, and are good at piggybacking your ideas on others’
thoughts. And you are likely skilled at drawing others out in a discussion. You are also probably
skilled in conflict resolution, mediation, and finding compromise when people are in radical
opposition to each other.</p>';
    $report6 = '<h3>Bodily-Kinesthetic Intelligence :</h3><p>We often talk about “learning by doing.” This way of knowing happens through physical
movement and through the knowing of our physical body. The body “knows” many things that are
not necessarily known by the conscious, logical mind, such as how to ride a bike, how to parallel
park a car, dance the waltz, catch a thrown object, maintain balance while walking, and where the
keys are on a computer keyboard.</p><p>If you have strength in this intelligence area you tend to have a keen sense of body awareness.
You like physical movement, dancing, making and inventing things with your hands, and roleplaying. You probably communicate well through body language and other physical gestures. You
can often perform a task much better after seeing someone else do it first and then mimicking
their actions. You probably like physical games of all kinds and you like to demonstrate how to do
something for someone else. You may find it difficult to sit still for long periods of time and are
easily bored or distracted if you are not actively involved in what is going on around you.</p>';
    $report7 = '<h3>Verbal-Linguistic Intelligence :</h3><p>This intelligence involves the knowing which comes through language; through reading, writing,
and speaking. It involves understanding the order and meaning of words in both speech and
writing and how to properly use the language. It involves understanding the sociocultural
nuances of a language, including idioms, plays on words, and linguistically-based humor.</p><p>If this is a strong intelligence for you, you have highly developed skills for reading, speaking, and
writing and you tend to think in words. You probably like various kinds of literature, playing word
games, making up poetry and stories, engaging in involved discussions with other people,
debating, formal speaking, creative writing, and telling jokes. You are likely precise in expressing
yourself and irritated when others are not! You love learning new words, you do well with written
assignments, and your comprehension of anything you read is high.</p>';
    $report8 = '<h3>Intrapersonal Intelligence :</h3><p>At the heart of this intelligence are our human selfreflective abilities by which we can step outside of ourselves and think about our own lives. This
is the introspective intelligence. It involves our uniquely human propensity to want to know the meaning, purpose, and significance of things. It involves our awareness of the inner world of the
self, emotions, values, beliefs, and our various quests for genuine spirituality.</p><p>If this intelligence is one of your strong points you may like to work alone and sometimes you
may shy away from others. You are probably self-reflective and self-aware and thus you tend to be
in tune with your inner feelings, values, beliefs, and thinking processes. You are frequently
bearers of creative wisdom and insight, are highly intuitive, and you are inwardly motivated rather
than needing external rewards to keep you going. You are often strong willed, self-confident, and
have definite, well-thought out opinions on almost any issue. Other people will often come to you for advice and counsel.</p>';

    $report9 = '<h3>Visual-Spatial Intelligence :</h3><p>We often say “A picture is worth a thousand words!” or “Seeing is believing!” This intelligence
represents the knowing that occurs through the shapes, images, patterns, designs, and textures
we see with our external eyes, but also includes all of the images we are able to conjure inside our
heads.</p><p>If you are strong in this intelligence you tend to think in images and pictures. You are likely very
aware of object, shapes, colors, textures, and patterns in the environment around you. You
probably like to draw, paint, and make interesting designs and patterns, and work with clay,
2
colored markers, construction paper, and fabric. Many who are strong in visual-spatial
intelligence love to work jigsaw puzzles, read maps and find their way around new places. You
probably have definite opinions about colors that go together well, textures that are appropriate
and pleasing, and how a room should be decorated. And, you are likely excellent at performing
tasks that require “seeing with the mind’s eyes,” such as visualizing, pretending, imagining, and
forming mental images.</p>';


$dataPoints = array("Naturalistic"=>$score1,"Musical"=>$score2,"Logical"=>$score3,"Existential"=>$score4,"Interpersonal"=>$score5,"Kinesthetic"=>$score6,"Verbal"=>$score7,"Intrapersonal"=>$score8,"Visual"=>$score9);

$max_value=max($dataPoints);

foreach ($dataPoints as $key => $val) {
    $content .="$key = $val\n";
    $key_value[]=$key;
}

//arsort($dataPoints);
$content .= '<h3></h3><h3></h3><h3></h3><h3></h3>';

$content .= '<h3>Revenue Chart of Multiple Intelligence</h3>'; 

$content .= '<h3></h3>';

$pdf->writeHTML($content);


$pdf->AddPage(); 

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


$pdf->ImageSVG('@' . $output, $x=15, $y=30, $w='', $h='', 
$link='http://upbright.org/onlinetest/', $align='', $palign='', $border=0, 
$fitonpage=false); 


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
if($max_value==$score5) {

 $freport .= $report5;  

}
if($max_value==$score6) {

 $freport .= $report6;  

}
if($max_value==$score7) {

 $freport .= $report7;  

}
if($max_value==$score8) {

 $freport .= $report8;  

}
if($max_value==$score9) {

 $freport .= $report9;  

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
$pdf->Text(120, 115, $key_value[1]); */ 
if($_GET['user_name']!="") {
    $pdf->Output($_GET['user_name'].'_MII_report.pdf', 'D'); 
    } else {
   $pdf->Output($_SESSION['flog_username'].'_MII_report.pdf', 'D'); 

    }

?>


