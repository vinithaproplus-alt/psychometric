<?php
include("includes/db.php");
require_once('tcpdf/tcpdf.php');

session_start();

$cms_sql = "SELECT * FROM report WHERE id='1' ";  
$cms_result = mysqli_query($con,$cms_sql);
$cms_row = mysqli_fetch_array($cms_result);


            $qsql1="SELECT * FROM acquired_personality";
            $qquery1=mysqli_query($con,$qsql1);
            $qrows1=mysqli_num_rows($qquery1);
            $qrow=$qrows1/4;


            $qsql="SELECT * FROM acquired_personality LIMIT 0,".$qrow." ";
            $qquery=mysqli_query($con,$qsql);

            $csql="SELECT * FROM acquired_personality WHERE category='c1' ";
            $cquery=mysqli_query($con,$csql);
            //$crs = mysqli_fetch_array($cquery);

            $csql1="SELECT * FROM acquired_personality WHERE category='c2' ";
            $cquery1=mysqli_query($con,$csql1);

            $csql2="SELECT * FROM acquired_personality WHERE category='c3' ";
            $cquery2=mysqli_query($con,$csql2);

            $csql3="SELECT * FROM acquired_personality WHERE category='c4' ";
            $cquery3=mysqli_query($con,$csql3);

            while ($crs = mysqli_fetch_array($cquery)) { 

           $score_sql="SELECT * FROM test_score_pref WHERE test_id='AP' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."') AND qid='".$crs['id']."' ";
            $score_query=mysqli_query($con,$score_sql);
            $score_rs=mysqli_fetch_array($score_query); 
            $total_score[]=$score_rs['score'];
          }

          while ($crs1 = mysqli_fetch_array($cquery1)) { 

            $score_sql1="SELECT * FROM test_score_pref WHERE test_id='AP' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."')  AND qid='".$crs1['id']."' ";
            $score_query1=mysqli_query($con,$score_sql1);
            $score_rs1=mysqli_fetch_array($score_query1);
            $total_score1[]=$score_rs1['score']; 
          }

          while ($crs2 = mysqli_fetch_array($cquery2)) {


            $score_sql2="SELECT * FROM test_score_pref WHERE test_id='AP' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."')  AND qid='".$crs2['id']."' ";
            $score_query2=mysqli_query($con,$score_sql2);
            $score_rs2=mysqli_fetch_array($score_query2);
            $total_score2[]=$score_rs2['score']; 
          }

          while ($crs3 = mysqli_fetch_array($cquery3)) {

            $score_sql3="SELECT * FROM test_score_pref WHERE test_id='AP' AND (user_id='".$_SESSION['uid']."' or user_id='".$_GET['user_id']."')  AND  qid='".$crs3['id']."' ";
            $score_query3=mysqli_query($con,$score_sql3);
            $score_rs3=mysqli_fetch_array($score_query3);
            $total_score3[]=$score_rs3['score']; 
          }

    $score1=array_sum($total_score);
    $score2=array_sum($total_score1);
    $score3=array_sum($total_score2);
    $score4=array_sum($total_score3);


//echo $dataPoints[0];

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
        $this->Cell(0, 15, 'Aquired Personality Report', 0, false, 'R', 0, '', 0, false, 'T', 'M');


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
$content1 .='Report: Acquired Personality </strong>';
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
$content.= $cms_row['acquired_personality']; 
$content .= '<div id="chartContainer" style="height: 370px; width: 100%;"></div>';  

 $report1 = "<h3>CONTROLLING</h3>
<p>HIGH on C1
<ul>
<li>Dominant Emotion - Anger</li>
<li>Desire – Control</li>
<li>Fear - Being Taken Advantage Of</li>
<li> Stress Relief - Physical Activity • Priority: Task and Results • Motivation: Challenges • Appears To Be: Direct & Self Assured • The “D” Style wants you to Be Efficient</li>
</ul>
High C1
<ul>
<li>Task Oriented or Result Oriented (Action Oriented)</li>
<li>Fast Paced</li>
<li>Ambitious</li>
<li>Forceful</li>
<li>Decisive</li>
<li>Direct</li>
<li>Independent</li>
<li>Challenging</li>
<li>Competitive</li>
<li>Dictates people</li>
<li>Determined</li>
<li>Demanding</li>
<li> Delegator</li>
<li>Makes own rules</li>
<li>Aggressive</li>
</ul>
Low C1
<ul>
<li>People Oriented</li>
<li>Slow Paced</li>
<li>Slow to anger</li>
<li>Mild</li>
<li>Modest</li>
<li>Agreeable</li>
<li>Peaceful</li>
<li>Hesitant</li>
<li>Mild</li>
<li> Low decision need</li>
<li>Non-demanding</li>
<li> Accommodating</li>
<li>Team-player</li>
</ul>
Positive C1
<ul>
<li>Risk taker</li>
<li>Sees big picture</li>
<li>Thrives on challenge</li>
<li>Decisive</li>
<li>Adventurous</li>
<li>Results oriented or Goal Oriented</li>
<li>Desires change</li>
<li>Solves problems</li>
<li>Generates ideas</li>
<li>Makes things happen</li>
<li>Entrepreneurial</li>
<li>Fast paced</li>
<li>Directs</li>
<li>Strong willed</li>
<li>Competitive</li>
<li>Independent</li>
<li>Leader</li>
<li>Self-reliant</li>
<li>Productive</li>
<li>Born Leader</li>
<li>Visionary</li>
<li>Courageous</li>
<li>Independent</li>
<li>Self-Motivated</li>
<li>Resolute</li>
</ul>
Negative C1
<ul>
<li>Pushy</li>
<li>Impatient</li>
<li>Domineering</li>
<li>Acts, then thinks</li>
<li>Egoistical</li>
<li>Rebellious</li>
<li>Tactless</li>
<li>Tough</li>
<li>Harsh</li>
<li>Can’t relax</li>
<li>Rude</li>
<li>Low tolerance for errors</li>
<li>Bored by Trivia</li>
<li>Manipulative</li>
<li>Demanding</li>
<li>Workaholic</li>
<li>Rash Decision maker</li>
</ul>
IDENTIFYING C1 PERSONALITY
<ul>
<li>Energy</li>
<li>Talks and walks with a purpose</li>
<li>Fashion – functional</li>
<li>Expression – focused, scowl</li>
<li>Gestures - hands on hips, pointing</li>
<li>Impatient, unsympathetic</li>
<li>Short tempered</li>
<li>Instinctive Leaders</li>
<li>Autocratic Managers</li>
<li>Self-Reliant</li>
<li>Specific and Direct</li>
<li>Pushes towards decisions</li>
<li>Willing to speak out</li>
<li>Generally optimistic</li>
<li>Can handle multiple projects</li>
</ul>
INFLUENCING C1 PERSONALITY
<ul>
<li>Put him in charge and give her a challenge</li>
<li>Enjoy him leadership</li>
<li>Give him choices and options</li>
<li>Give him credit and appreciation</li>
<li>Let him work quickly and efficiently</li>
<li>Turn to him in a crisis</li>
<li>Trust him instincts, he is usually right</li>
<li>Encourage him to rest and be healthy</li>
<li>If you disagree, take issue with facts</li>
<li>Be direct and to the point</li>
<li>Be persistent in friendship</li>
<li>Be brief, direct and to the point.</li>
<li>Ask “What” not “How” questions.</li>
<li>Focus on the Result/Task/Action.</li>
<li>When discussing problems highlight how they will hamper accomplishment.</li>
<li>Don’t ramble</li>
<li>Don’t be too social</li>
<li>Don’t repeat yourself</li>
<li>Don’t focus on problems</li>
<li>Don’t make generalizations</li>
</ul>
MOTIVATING C1 PERSONALITY
<ul>
<li>Power - authority</li>
<li>Tangible, measurable, achievable results</li>
<li>Money and material things</li>
<li>Challenging assignments</li>
<li>Opportunity for advancement</li>
<li>Accomplishments - results</li>
<li>Knowing 'why'</li>
<li>Wide scope operation</li>
<li>Direct answers</li>
<li>Freedom from controls, supervision and detail</li>
<li>Efficiency of operation</li>
<li>New and varied activities</li>
</ul>
VALUE TO ORGANIZATION
<ul>
<li>Drive to accomplish results in spite of opposition or antagonistic stances.</li>
<li>Getting results</li>
<li>Expediting action</li>
<li>Accepting challenge</li>
<li>Venturing into the unknown</li>
<li>Making decisions</li>
<li>Questioning status quo</li>
<li>Taking authority</li>
<li>Trouble-shooting</li>
<li>Reducing costs Solving problems</li>
</ul>
LEADERSHIP STYLE
<ul>
<li>Strengths - They have a direct, no nonsense, goal-orientated, dynamic style. Their dynamism can be infectious; they cut comers in order to achieve quick results.</li>
<li>Leadership and motivation limitations - Dominant people emphasize the task rather than the group or individual. They do not give adequately detailed briefings. They can be too demanding and challenging. They tend to see others as merely being there to support them in their aim. They are inclined to tell others what to do.</li>
</ul>
COMMUNICATIONAL STRENGTHS
<ul>
<li>These people communicate in ways which are direct and to the point, without waffle.</li>
<li>Because they have a fear of failure, they say what they mean without holding back.</li>
<li>Such individuals avoid the use of hints and innuendo which can easily lead to misunderstandings.</li>
<li>Since they respond very positively to challenges they are frequent transmitters of ideas, opinions and instructions.</li>
<li>In general dominant people skim-read to check for relevance, then will read again carefully if they perceive a benefit.</li>
</ul>
COMMUNICATIONAL LIMITATIONS
<ul>
<li>Individuals with dominance tend to discount feelings in communication, whether their own or the other person's.</li>
<li>Usually such people are poor listeners unless they see a benefit in a particular situation. Furthermore, they make little effort to send positive signals to the speaker to indicate that listening is taking place. They may even send non-listening signals when they are actually listening.</li>
<li>In oral communications, they have a tendency to tell people once only (with insufficient information) and then to assume that their message has been received.</li>
<li>Their writing style tends to be terse and abrupt and their body language is aggressive and overbearing.</li>
</ul>
MAY FOUND TO BE
<ul>
<li>Probably running late, in a hurry.</li>
<li>Impatient and impulsive.</li>
<li>Tries to dominate, or take over, direct.</li>
<li>Uses challenging questions related to his/her objectives, rather than about technicalities.</li>
<li>Strong, assertive handshake (brief strong grip).</li>
<li>Office and desk are probably disorganized.</li>
<li>Office is functional, rather than comfortable or stylish.</li>
<li>Often dislikes filing (except in the dustbin) and uses the 'heap' system to save time.</li>
<li>High 'D' with a high 'I' will generally be well dressed. High 'D' with a low 'I' is generally not bothered about outward appearance but will dress appropriately, e.g. a conservatively styled business suit, and particularly with a man it may be drab, rumpled or marked.</li>
<li>Can be or appears to be rude or blunt - will interrupt you, make phone calls or read a letter while you are talking.</li>
<li>Direct, steady eye contact, can be challenging or threatening.</li>
<li>Restless and fidgety, usually looks directly at the speaker and leans forward when interested; may lean back or look away when waiting or when bored. Uses finger pointing and other hand gestures to emphasize or take control.</li>
<li>Forceful and direct.</li>
<li>Will not flinch from conflict, may even welcome it. 'Let's get this sorted out now.'</li>
<li>Offer innovative and progressive systems and ideas.</li>
<li>
<ul><li>While analyzing a situation or problem:</li>
<li>May ignore potential risks</li>
<li>May not weigh the Pros and Cons</li>
<li>May not consider others’ opinions</li>
</ul></li>
</ul>
AREAS OF IMPROVEMENT
<ul>
<li>Strive to be an active Listener.</li>
<li>Be attentive to other’s ideas until everyone reaches consensus.</li>
<li>Develop a greater appreciation for the opinions, feelings and desires of others.</li>
<li>Put more energy into personal relationships and courtesy.</li>
<li>Show your support for others.</li>
<li>Take time to explain the “Whys” of your statements and actions.</li>
<li>Be friendlier and more approachable.</li>
</ul></p>";

$report2 = "<h3>CONVINCING</h3>
<p>HIGH on C2
<ul>
<li>Dominant Emotion – Optimism</li>
<li>Desire – Fun</li>
<li>Fear - Social Rejection</li>
<li>Stress Relief – Interacting With People</li>
<li> Prioritizes: People and Communication</li>
<li> Motivated by: Social Recognition</li>
<li>Appears to be: Persuasive & enthusiastic</li>
<li>The “I” Style wants you to Be Enthusiastic</li>
</ul>
High C2
<ul>
<li>People Oriented or Relationship Oriented</li>
<li>Fast Paced</li>
<li>Expressive</li>
<li>Enthusiastic</li>
<li>Friendly</li>
<li>Demonstrative</li>
<li>Talkative</li>
<li>Stimulating</li>
<li>Emotional</li>
<li>Inspirational</li>
<li>Impressive</li>
<li>Persuasive</li>
<li>Generous</li>
<li> Humorous</li>
<li>Compassionate</li>
<li>Creative</li>
</ul>
Low C2
<ul>
<li> Task Oriented</li>
<li>Slow Paced</li>
<li>Critical</li>
<li>Moody</li>
<li>Pessimistic</li>
<li>Incisive</li></li>
<li>Matter-of-fact</li>
<li>Reserved</li>
<li>Reflective</li>
<li>Suspicious</li>
<li>Self-conscious</li>
<li>Probing</li>
<li>Serious</li>
<li>Detached</li>
<li>Acts illogically</li>
<li>Remains calm</li>
<li>Reacts covertly</li>
</ul>
Positive C2
<ul>
<li>Inspirational</li>
<li>Influential</li>
<li>Relationship - oriented</li>
<li>Recognition motivated</li>
<li>Persuasive</li></li>
<li>Tenderness</li>
<li>Optimistic</li>
<li>Poised</li>
<li>Expressive</li>
<li>Spontaneous</li>
<li>Fun-loving</li>
<li>Interdependent</li>
<li>Empathic</li>
<li>Responsive to others</li>
<li>Informal</li>
<li>Sensitivity</li>
<li>Honest communication</li>
</ul>
Negative C2
<ul>
<li>Withholds communication</li>
<li>Ignores profitability</li>
<li>Approval seeking</li>
<li>Rushes around when late</li>
<li>Talks too much</li>
<li>Patronizes</li>
<li>Disorganized</li>
<li>Undisciplined</li>
<li>Emotional</li>
<li>Subjective</li>
<li>Utopic</li>
<li>Gullible</li>
<li>Undependable</li>
<li>Restless</li>
<li>Naïve</li>
<li>Egocentric</li>
<li>Moody</li>
<li>Time-waster</li>
<li>Unobligated</li>
</ul>
IDENTIFYING C2 PERSONALITY
<ul>
<li>Loud Voice</li>
<li>Flashy cloths</li>
<li>Easily distracted from work</li>
<li>Enthusiastic</li>
<li>She hugs you the first time she meets you</li>
<li>She trusts you immediately</li>
<li>She forgets something</li>
<li>She seems a little too happy to be sincere</li>
<li>She wants your approval</li>
<li>She considers you a dear friend after one meeting</li>
<li>Enjoys Surprises</li>
<li>Will offer Opinion</li>
<li>Persuasive</li>
<li>Good Sense of Humour</li>
<li>Accepting of others</li>
<li>Has a Positive Attitude</li>
<li>Influences and Inspires</li>
<li>Instinctive Communicators</li>
</ul>
INFLUENCING C2 PERSONALITY
<ul>
<li>Make it fun!</li>
<li>Be warm and friendly</li>
<li>Allow her to express ideas and opinions</li>
<li>Get excited with her and be realistic</li>
<li>Allow frequent interaction with people</li>
<li>Make use of her verbal skills</li>
<li>Realize her “out of sight, out of mind” tendency</li>
<li>Write the details down</li>
<li>Give her structure and a support system</li>
<li>Show affection</li>
<li>Allow time for social activities</li>
<li>Share testimonials from others relating to the proposed ideas.</li>
<li>Assist them in transferring the talk into action.</li>
<li>Develop a Participative relationship.</li>
<li>Create incentives for following through on tasks.</li>
<li>Don’t Interrupt</li>
<li>Don’t tell them what to do.</li>
<li>Don’t do all the talking.</li>
</ul>
MOTIVATING C2 PERSONALITY
<ul>
<li>Popularity - social recognition</li>
<li>Monetary rewards to cover expensive living</li>
<li>Public recognition to indicate bis/her ability</li>
<li>Freedom of speech - people to talk to</li>
<li>Favorable working conditions</li>
<li>Group activities outside of job</li>
<li>Democratic relationships</li>
<li>Freedom from control and detail</li>
<li>To feel good about the job</li>
</ul>
VALUE TO ORGANIZATION
<ul>
<li>INFLUENCING of people to act positively and favourably.</li>
<li>Contacting people</li>
<li>Making favorable impressions</li>
<li>Verbalization</li>
<li>Exhibiting poise</li>
<li>Motivating people to act</li>
<li>Desiring to help others</li>
<li>Generating enthusiasm</li>
<li>Entertaining people</li>
<li>Participating in the community</li>
<li>Radiating optimism</li>
</ul>
LEADERSHIP STYLE
<ul>
<li>Strengths - Positive, persuasive and enthusiastic in getting people to follow then- lead. Adopt a demonstrative style to encourage everyone to participate.</li>
<li>Leadership and motivation limitations - Can be too optimistic and are sometimes carried away with their own optimism and hyperbole, which can lead to them being unrealistic. Influencers may place too much emphasis on the individual at the expense of the group and particularly the task.</li>
</ul>
COMMUNICATIONAL STRENGTHS
<ul>
<li>High influencers tend to be verbally assertive and articulate, with good use of words and effective delivery.</li>
<li>They communicate with enthusiasm and/or humor and usually therefore hook the interest of the listener(s).</li>
<li>Invariably they will use body language to emphasize a particular point they are trying to make.</li>
<li>Because they fear rejection, they give the impression of listening intently when another person is speaking.</li>
<li>They send regular listening signals to reassure the speaker that the message is being received</li>
</ul>
COMMUNICATIONAL LIMITATIONS
<ul>
<li>Wherever possible, high influencers avoid writing because they are more comfortable with concepts and emotions than with facts. Their writing style tends to be informal and quirky.</li>
<li>In reality, their listening is selective and opportunistic, waiting for a hook to latch on to. They may even mentally rehearse their own next sentence whilst someone else is speaking.</li>
<li>They tend to skim-read to pick up the gist of a document and then to feign knowledge of the subject matter.</li>
<li>When speaking, they have a tendency to waffle without focus or direction. Their body language is excessive and may be distracting.</li>
</ul>
MAY FOUND TO BE
<ul>
<li>Very enthusiastic and friendly.</li>
<li>Often inattentive to details, such as keeping appointments and double booking, so may not give you much time.</li>
<li>Positive and verbal, tells stories and anecdotes.</li>
<li>Could appear superficial and impulsive.</li>
<li>Happy to share their feelings.</li>
<li>Very friendly handshake - may pump or hold.</li>
<li>Office may well be untidy and disorganized.</li>
<li>May have pictures of self or awards for performance.</li>
<li>Stylish, fashionable, casual furnishings, gimmicks, executive toys, the latest electronic gadget or computer.</li>
<li>Likely to dress stylishly, fashionably or even flamboyantly. Good color coordination.</li>
<li>Generally looks professional but often ends the day untidy or even disheveled.</li>
<li>Friendly, sociable and courteous - hospitality is important to them. Friendly, steady eye contact - usually smile with their eyes.</li>
<li>Much hand and body movement - will even use hand movements to describe something over the telephone.</li>
<li>Generally open and relaxed style. Will touch or hold others as a sign of friendship or sincerity.</li>
<li>While seeming very interested or concerned, may delay a decision. Prefers to persuade or coach rather than confront aggressively or demand.</li>
<li>While analyzing a situation or problem they:
<ul>
<li>May lose concentration</li>
<li>Miss important facts and details</li>
<li>Interrupt</li>
<li>May be creative in Problem-Solving.</li>
</ul></li>
</ul>
AREAS OF IMPROVEMENT
<ul>
<li>Weigh the Pros and Cons before making a decision.</li>
<li>Focus more on results.</li>
<li> Exercise control over your actions, words and emotions.</li>
<li> Focus more on details and facts</li>
<li> Talk less – listen more.</li>
<li>Concentrate on following through with the tasks.</li>
</ul></p>";

$report3 = "<h3>CONFORMING</h3>
<p>High on C3
<ul>
<li>Emotion – Fear</li>
<li>Fear - Criticism of Performance</li>
<li>Desire – Perfection</li>
<li>Stress Relief – Solitude </li>
<li>Priority - Task and Accuracy</li>
<li>Motivation - Order & Proper Ways</li>
<li>Appears to be - Detail Oriented </li>
<li>The “C” Style wants you to Be Correct</li>
  </ul>
High C3
<ul>
<li>Task Oriented</li>
<li>Slow Paced</li>
<li>Analytical</li>
<li>Contemplative</li>
<li>Conservative</li>
<li>Exacting</li>
<li>Careful</li>
<li>Deliberate</li>
<li>Structured</li>
<li>Avoids disagreement</li>
<li>Demands details</li>
<li>Calculative</li>
<li>Contemplative</li>
<li>Cautious</li>
<li>Competent</li>
<li>Perfectionist</li>
<li>Critical</li>
<li>Loyal</li>
<li>Sensitive</li>
<li>Serious and purposeful</li>
<li>Problem-Solver</li>
<li>Organized</li>
</ul>
Low C3
<ul>
<li>People Oriented</li>
<li>Fast Paced</li>
<li>Careless with details</li>
<li>Unbending</li>
<li>Arbitrary</li>
<li>Uninhibited</li>
<li>Self-righteous</li>
<li>Firm</li>
<li>Persistent</li>
<li>Stubborn</li>
<li>Strong-willed</li>
<li>Independent</li>
<li>Unstructured</li>
<li>Conforming</li>
<li>Acts arbitrarily</li>
<li>Sarcastic</li>
</ul>
Positive C3
<ul>
<li>Structured</li>
<li>Persistent</li>
<li>Cautious</li>
<li>Efficient</li>
<li>Accurate</li>
<li>Deliberate</li>
<li>Information seeking</li>
<li>Stabilizing</li>
<li>Slow paced</li>
<li>Respectful & caring</li>
<li>Critical thinker</li>
<li>Reserved</li>
<li>High standard</li>
<li>Organized</li>
<li>Calculated risk taker</li>
</ul>
Negative C3
<ul>
<li>Perfectionist</li>
<li>Indecisive</li>
<li>Unemotional</li>
<li>Nit-picker</li>
<li>Critical</li>
<li>Can’t withstand criticism</li>
<li>Judgmental</li>
<li>Over analytical</li>
<li>Revengeful</li>
<li>Self-centered</li>
<li>Moody</li>
<li>Rigid</li>
<li>Unsociable</li>
<li>Impractical</li>
<li>Low Self-esteem</li>
<li>Meticulous</li>
<li>Sulky</li>
<li>Socially Insecure</li>
<li>Unforgiving</li>
<li>Hard to please</li>
<li>Seeks approvals</li>
</ul>
IDENTIFYING C3 PERSONALITY
<ul>
<li>Quiet</li>
<li>Private</li>
<li>Neat</li>
<li>Fashion – Classic</li>
<li>Listens well</li>
<li>Asks clarifying questions</li>
<li>High standards</li>
<li>Detail-conscious</li>
<li>Sees the problems</li>
<li>Deep concern for others</li>
<li>Cautious</li>
<li>Instinctive organizers</li>
<li>Creates and manages systems</li>
<li>Logical thinking</li>
<li>Works systematically</li>
<li>Analyses Situations and Problems</li>
<li>Willing to share risks and responsibilities</li>
</ul>
INFLUENCING C3 PERSONALITY
<ul>
<li>Respect her quiet nature</li>
<li>Don’t touch her, respect her space</li>
<li>Be accurate, realistic, neat, and organized</li>
<li>Be punctual</li>
<li>Give her all the data she needs</li>
<li>Give her time to make decisions</li>
<li>Ask questions to draw out concerns</li>
<li>Make use of her critical thinking skills</li>
<li>Enjoy her commitment to quality</li>
<li>Give her tough problems to solve</li>
<li>Be sensitive and supportive</li>
<li>Help her lighten up</li>
<li>Prepare your case in advance</li>
<li>Describe the Pros and Cons of the proposed idea</li></li>
<li>Support ideas and statement with accurate data</li>
<li>Reassure them that No surprises will occur</li>
<li>Submit exact job descriptions with precise explanations of how that task fits into the big picture.</li>
<li>Review in a systematic and comprehensive manner.</li>
<li>When agreeing, be specific.</li>
<li>When disagreeing with facts rather than with the person.</li>
<li>Be patient, persistent and diplomatic while providing explanations</li>
<li>Don’t refuse to explain details</li>
<li>Don’t answer questions vaguely or casually.</li>
</ul>
MOTIVATING C3 PERSONALITY
<ul>
<li>Standard operating procedures</li>
<li>Exposure limited to area of expertise</li>
<li>Security (protection through rules)</li>
<li>References</li>
<li>Reassurance</li>
<li>Authorized and agreed changes</li>
<li>To be pan of a group</li>
<li>Personal attention</li>
<li>Logical associate</li>
<li>Opportunity to perform competently</li>
</ul>
VALUE TO THE ORGANIZATION
<ul>
<li>Compliance with exacting standards to avoid error, trouble or danger.</li>
<li>Following directions or standards</li>
<li>Controlling quality</li>
<li>Concentrating on detail</li>
<li>Operating under controlled circumstances</li>
<li>Being diplomatic with people</li>
<li>Checking for accuracy</li>
<li>Complying with the rules</li>
<li>Adhering to procedure</li>
<li>Avoiding trouble</li>
<li>Criticizing performance</li>
</ul>
LEADERSHIP
<ul>
<li>Strengths - They brief others with extreme care, they answer questions and queries. Very good at leading others in a technical or specialist environment, where they can lead through and be respected for their expertise.</li>
<li>Leadership and motivation limitations - Often appear rather cool and distant. Their perfectionism can be off-putting. They tend to spend too much time writing memos, which for some are too clinical and tend to dampen their enthusiasm. They are more concerned with 'things' rather than people.</li>
</ul>
COMMUNICATION STRENGTHS
<ul>
<li>Individuals with high compliance write clearly and crisply without any ambiguity or padding.</li>
<li>They listen primarily for facts and absorb those facts effectively for later recording and recall.</li>
<li>Because they fear direct confrontation they speak factually, with evidence to support their statements.</li>
<li>Being perfectionists, they read documents very carefully indeed to ensure that they understand.</li>
</ul>
COMMUNICATION LIMITATIONS
<ul>
<li>Compliant people tend to avoid dealing with emotions and feelings as part of communication.</li>
<li>In general they lack the confidence to communicate outside their own area of expertise.</li>
<li>Their communication, whether oral or written, tends to be packed so tightly with facts that the listener can be over-whelmed.</li>
<li>When communicating verbally, their delivery tends to be dry and pedantic and their body language is minimal.</li>
</ul>
MAY FOUND TO BE
<ul>
<li>Prepared for your visit, unhurried, organized and punctual.</li>
<li>Time disciplined and systematic.</li>
<li>Tends not to share personal feelings.</li>
<li>Detailed, logical, precise and cautious phrasing of questions. Very fact, detail and evidence-orientated and if not totally satisfied will be very reluctant to make a decision.</li>
<li>Looks for precedents or policy to support a decision or action. Loose, brief possibly even nervous handshake.</li>
<li>Very neat, orderly, almost impersonal office. The desk is often clear apart from your file/letter etc.</li>
<li>Everything is neatly and precisely filed in a system that works.</li>
<li>Conservative, neat, smart business clothes. Might be mistaken for a high 'I' except that the high 'C' avoids the flamboyant or very fashionable and stays neat all day.</li>
<li>Very polite, correct and diplomatic.</li>
<li>Tends to avoid a lot of eye contact, particularly in an aggressive or hostile situation. May therefore appear to have fleeting-or evasive eye contact.</li>
<li>Tends to be cautious about expressing feelings through gesture or facial expression so may be seen as 'expressionless' or cold.</li>
<li>May give a nervous laugh, cough or pause to gain thinking time, or to try and soften a potentially contentious statement.</li>
<li>Can get defensive when threatened</li>
<li>May yield position to avoid conflict.</li>
<li>Will quote facts, policy or rules and be authoritative when they are certain that they are right.</li>
<li>While analyzing a situation or problem they:
<ul>
<li>May become overly cautious and conservative</li>
<li>Get too bogged down in details</li>
<li>Avoid or postpone decisions, especially if they perceive a risk</li>
<li>Can be an effective trouble-shooter.</li>
</ul>
</li>
</ul>
AREAS OF IMPROVEMENT
<ul>
<li>Focus not just on doing things right but also on doing right things.</li>
<li>Be less critical of others’ ideas, approaches and methods.</li>
<li>Respond more quickly.</li>
<li>Strive to build relationships with others.</li>
<li>Be more decisive.</li>
<li>Focus less of facts and more on people.</li>
<li>Take risk along with others.</li></ul></p>";

$report4 = "<h3>CONSISTENT</h3>
<p>High on C4
<ul>
<li>Dominant Emotion – No Emotion</li>
<li>Desire – Peace</li>
<li>Fear – Change</li>
<li>Stress Relief – Sleep</li>
<li>Priority: People and Collaboration</li>
<li>Motivation: Stability and Status Quo</li>
<li>Appears to be: A Loyal Team Person </li>
<li>The “S” Style wants you to Be Sincere</li>
</ul>
High C4
<ul>
<li>People Oriented</li>
<li>Slow Paced</li>
<li>Methodical</li>
<li>Systematic</li>
<li>Reliable</li>
<li>Steady</li>
<li>Relaxed</li>
<li>Modest</li>
<li>Supportive</li>
<li>Complies</li>
<li>Stubbornly attacks</li>
<li>Sentimental</li>
<li>Submissive</li>
<li>Shy</li>
<li>Loyal</li>
<li>Rule book</li>
<li>Resists Change</li>
<li>Diplomatic</li>
<li>Organized</li>
<li>Conservative</li>
<li>Practical</li>
<li>Sympathetic</li>
<li>Efficient</li>
<li>Easy-going</li>
<li>Quiet but witty</li>
<li>Hides emotions</li>
</ul>
Low C4
<ul>
<li>Task Oriented</li>
<li>Fast Paced</li>
<li>Impetuous</li>
<li>Impulsive</li>
<li>Flexible</li>
<li>Impatient</li>
<li>Mobile</li>
<li>Alert</li>
<li>Active</li>
<li>Restless</li>
<li>Demonstrative</li>
<li>Challenges others</li>
<li>Assesses blame</li></li>
<li>Spontaneous</li>
<li>Spectator</li>
<li>Stubborn</li>
<li>Stingy</li>
<li>Avoids responsibility</li>
<li>Discourages others</li>
</ul>
Positive C4
<ul>
<li>Dependable</li>
<li>Quietly powerful</li>
<li>Wants to help</li>
<li>Gets along easily</li>
<li>Systematic</li>
<li>Cooperative</li>
<li>Group-oriented</li>
<li>Gentleness</li>
<li>Supportive</li>
<li>Nurturing</li>
<li>Receptive</li>
<li>Calculated risk taker</li>
<li>Great listener</li>
<li>Service-oriented</li>
<li>Practical</li>
<li>Contended</li>
<li>Calm & relaxed</li>
<li>Slow to change</li>
<li>Non-demonstrative</li>
</ul>
Negative C4
<ul>
<li>Possessive</li>
<li>Wishy-washy</li>
<li>Too compromising</li>
<li>Insecure</li>
<li>Wimpy</li>
<li>Inflexible</li>
<li>Observer</li>
<li>Sarcastic</li>
<li>Undisciplined</li>
<li>Dampens enthusiasm</li>
<li>Uninvolved</li>
<li>Unenthusiastic</li>
<li>Indecisive</li>
<li>Resents being pushed</li>
</ul>
IDENTIFYING C4 PESONALITY
<ul>
<li>She is calm, cool, collected</li>
<li>She’s a people watcher</li>
<li>She’s a great listener</li>
<li>She ASKS questions and waits to be asked</li>
<li>Her clothes are comfortable and casual</li>
<li>She’d rather sit than stand</li>
<li>She has a dry sense of humor</li>
<li>She doesn’t waste energy</li>
<li>She’ll let you make the plans</li>
<li>Instinctive Relators</li>
<li>Sees and easier way to do things</li>
<li>Full of common sense</li>
<li>Intuitive about people and relationships</li>
<li>Dependable</li>
<li>Strives to build relationships</li>
<li>Realistic and Practical</li>
<li>Even-tempered</li>
<li>Provides Specialized Skills</li>
<li>Patient with others</li>
<li>Loyal</li>
</ul>
INFLUENCING C4 PERSONALITY
<ul>
<li>Begin with a personal comment.</li>
<li>Provide clarification for tasks and Answer their “How” questions.</li>
<li>Give her time to prepare for change.</li>
<li>Create a favorable environment: Personal and Agreeable.</li>
<li>Allow her to work with a few close associates.</li>
<li>Look for hidden emotion.</li>
<li>Get her involved.</li>
<li>Make use of her relational savvy.</li>
<li>Let her know how valuable she is to you.</li>
<li>Allow adequate time for family and friends.</li>
<li>Enjoy her sense of humor.</li>
<li>Express genuine interest in them as a person.</li>
<li>Give them time to adjust to new ideas or practices.</li>
<li>Clearly define goals, procedures and their roles in the overall plan.</li>
<li>Assure them of personal follow-up support.</li>
<li>Explain how their actions will minimize the risks involved and how they will enhance the current procedures.</li>
<li>Don’t be pushy, demanding or overly aggressive.</li>
<li>Don’t be too confrontational.</li>
</ul>
MOTIVATING C4 PERSONALITY
<ul>
<li>Status quo</li>
<li>Security of situation</li>
<li>Covering references</li>
<li>Historical procedures</li>
<li>A happy home life</li>
<li>Sincerity</li>
<li>Known territory</li>
<li>Time to adjust to change</li>
<li>Constant appreciation</li>
<li>Identification with the company</li>
<li>Recognition for long service</li>
</ul.
VALUE TO ORGANIZATION
<ul>
<li>STEADINESS in performing work to consistently produce in a predictable manner.</li>
<li>Performing accepted work pattern</li>
<li>Sitting or staying at one place</li>
<li>Exhibiting patience</li>
<li>Developing special skills</li>
<li>Concentrating on work</li>
<li>Satisfaction with job</li>
<li>Demonstrating loyalty</li>
<li>Reflecting composure</li>
<li>Being a good listener</li>
<li>Stabilizing excited people</li>
</ul>
LEADERSHIP
<ul>
<li>Strengths – They listen carefully, coach and counsel and generally adopt a caring approach. They are often perceived as genuine and approachable.</li>
<li>Leadership and motivation limitations - May move at the pace of the slowest in order to keep the team together, which can frustrate those who are more dynamic. This may lead to them over-emphasizing the group and the individual at the expense of the task. May appear to lack a sense of urgency (but remember the tortoise and the hare).</li>
</ul>
COMMUNICATION STRENGTHS
<ul>
<li>Individuals with steadiness characteristics are good listeners. They have the patience to wait until the speaker has finished articulating a point before they formulate their reply. They also have the thoroughness to check out then-understanding.</li>
<li>They are equally comfortable communicating in the areas of facts and feelings.</li>
<li>Their writing style is comprehensive as they aim to cover all angles.</li>
<li>Because they fear insecurity they read every page thoroughly from cover to cover, missing nothing.</li>
</ul>
COMMUNICATION LIMITATIONS
<ul>
<li>Those with high steadiness tend to lack confidence as verbal communicators outside defined and secure areas.</li>
<li>Their single paced, measured delivery can be boring to other styles, who tend to lose interest.</li>
<li>The quantity of peripheral written communication that they generate tends to detract from the central message.</li>
<li>Their body language is restrained.</li>
</ul>
MAY FOUND TO BE
<ul>
<li>Methodical, organized and thorough, but relaxed and often apparently contented.</li>
<li>Security conscious and often reluctant to change the status quo rapidly </li>
<li>Tends to question in order to clarify and verify and, although apparently convinced, will also make tentative statements.</li>
<li>May have a slow pace or response, particularly when presented with a problem or question they have not experienced before.</li>
<li>Often a good listener, but may appear lacking in imagination because of a thorough but cautious approach/response to a problem.</li>
<li>Friendly, firm, sincere but not a flamboyant or aggressive handshake.</li>
<li>A secure, comfortable environment. Often there is a name plate on the door. plus one on the desk.</li>
<li>Pictures of possessions and/or family, certificates of competence.</li>
<li>Desk well organized, often with neat piles of papers, books and magazines. Furnishings are usually comfortable and may also be old fashioned or worn.</li>
<li>Tends to dress appropriately but for comfort rather than fashion. May lack color co-ordination. Men in particular will tend to dress for utility and comfort, m clothes they have become familiar with over a long period of time.</li>
<li>Generally very courteous and welcoming. Warm, friendly, sincere eye contact, often used as an aid to their willingness to listen carefully and considerately.</li>
<li>Relaxed but not demonstrative. Often displays defensive posture and gestures with people they do not trust, or in a competitive/aggressive situation.</li>
<li>Prefers to manage or smooth the situation, rather than rush in with an aggressive decision</li>
<li>While analyzing a situation or problem they:
<ul>
<li>May be overtly agreeable but unyielding covertly</li>
<li>Internalize their doubts and concerns</li>
<li>Hesitate to share their feedback during the presentations</li>
<li>Slow down the action</li>
<li>Provide valuable support for team goals</li>
</ul></li>
AREAS OF IMPROVEMENT
<ul>
<li>Be more to change</li>
<li>Be more direct in interactions</li>
<li>Focus on overall goals rather than specific procedures</li>
<li>Deal with confrontation constructively</li>
<li>Develop more flexibility</li>
<li>Increase pace to accomplish goals and take more initiatives</li>
<li>Work at expressing thoughts, opinions and feelings.</li>
</ul></p>";


$dataPoints = array("CONTROLLING"=>$score1,"CONVINCING"=>$score2,"CONFORMING"=>$score3,"CONSISTENT"=>$score4);
//arsort($dataPoints);

$max_value=max($dataPoints);

foreach ($dataPoints as $key => $val) {
    //$content .="$key = $val\n";
    $key_value[]=$key;
}

//$content .= '<h3>Revenue Chart of Acquired Personality</h3>'; 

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
$fitonpage=false); */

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
$pdf->Text(120, 115, $key_value[1]); */ 

if($_GET['user_name']!="") {
    $pdf->Output($_GET['user_name'].'_AP_report.pdf', 'D'); 
    } else {
    $pdf->Output($_SESSION['flog_username'].'_AP_report.pdf', 'D');     
    }

?>




