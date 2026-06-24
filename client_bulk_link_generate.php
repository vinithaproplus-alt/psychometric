<?php
include("includes/db.php");
session_start();

function getName($n) { 
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'; 
    $randomString = ''; 
  
    for ($i = 0; $i < $n; $i++) { 
        $index = rand(0, strlen($characters) - 1); 
        $randomString .= $characters[$index]; 
    } 
  
    return $randomString; 
} 

$link_count_sql="SELECT * FROM client_restrict_link WHERE test_code='".$_POST['testcode']."' AND client_id='".$_SESSION['admin_logged_id']."' ";
$link_count_query=mysqli_query($con,$link_count_sql);
$link_count_query_rs=mysqli_fetch_array($link_count_query);


$sql="SELECT * FROM registration WHERE group_id ='".$_POST['usergroup']."' AND client_id='".$_SESSION['admin_logged_id']."' LIMIT 0,".$link_count_query_rs['no_of_links']." ";
$query=mysqli_query($con,$sql);
$user_row=mysqli_num_rows($query);

while($rs=mysqli_fetch_array($query))
{


if($_POST['testcode']=="CP1" || $_POST['testcode']=="CD" || $_POST['testcode']=="CO" || $_POST['testcode']=="AP" || $_POST['testcode']=="IP" || $_POST['testcode']=="IN" || $_POST['testcode']=="EGO" || $_POST['testcode']=="LP" || $_POST['testcode']=="INJ" || $_POST['testcode']=="DR" || $_POST['testcode']=="KLS" || $_POST['testcode']=="HM" || $_POST['testcode']=="VAK" || $_POST['testcode']=="VAK-ADULT" || $_POST['testcode']=="MII") {


  $n=10; 


  $serverName = $_SERVER['SERVER_NAME'];
  $serverPort = $_SERVER['SERVER_PORT'];
  $site_url = dirname('https://' . $serverName . '' . $_SERVER['REQUEST_URI']);


    $exist_test_sql="SELECT * FROM test_link WHERE test_code='".$_POST['testcode']."' AND user_id='".$rs['id']."' ";
    $exist_test_query=mysqli_query($con,$exist_test_sql);
    $exist_query_rs=mysqli_fetch_array($exist_test_query);
    $exist_test_row=mysqli_num_rows($exist_test_query);

     if($exist_test_row>0) {
      $unique_code=$exist_query_rs['invite_code'];
     } else {
      $unique_code=getName($n);
     }
  


  if($_POST['testcode']=='CP1') {

    $unique_link=$site_url. '/career_preference?' .$unique_code; 

  }
  if($_POST['testcode']=='CD') {

    $unique_link=$site_url. '/career_drivers?' .$unique_code; 

  }
  if($_POST['testcode']=='CO') {

    $unique_link=$site_url. '/career_orientation?' .$unique_code; 

  }
  if($_POST['testcode']=='AP') {

    $unique_link=$site_url. '/acquired_personality?' .$unique_code; 

  }
  if($_POST['testcode']=='IP') {

    $unique_link=$site_url. '/inherent_personality?' .$unique_code; 

  }
  if($_POST['testcode']=='IN') {

    $unique_link=$site_url. '/interpersonal_needs?' .$unique_code; 

  }
  if($_POST['testcode']=='EGO') {

    $unique_link=$site_url. '/egogram?' .$unique_code; 

  }
  if($_POST['testcode']=='LP') {

    $unique_link=$site_url. '/life_position?' .$unique_code; 

  }
  if($_POST['testcode']=='INJ') {

    $unique_link=$site_url. '/injunction?' .$unique_code; 

  }
  if($_POST['testcode']=='DR') {

    $unique_link=$site_url. '/drivers?' .$unique_code; 

  }
  if($_POST['testcode']=='KLS') {

    $unique_link=$site_url. '/kolb_learninf_style?' .$unique_code; 

  }
  if($_POST['testcode']=='HM') {

    $unique_link=$site_url. '/honey_mumford?' .$unique_code; 

  }
  if($_POST['testcode']=='MII') {

    $unique_link=$site_url. '/multiple_intelligence?' .$unique_code; 

  }
  if($_POST['testcode']=='VAK') {

    $unique_link=$site_url. '/vak?' .$unique_code; 

  }
  if($_POST['testcode']=='VAK-ADULT') {

    $unique_link=$site_url. '/vak_adult?' .$unique_code; 

  }

     $exist_sql="SELECT * FROM test_link WHERE test_code='".$_POST['testcode']."' AND user_id='".$rs['id']."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $row=mysqli_num_rows($exist_query);
    
    if($row<=0) {

       $sql=mysqli_query($con,"INSERT INTO `test_link`(`user_id`, `test_code`, `test_link`, `invite_code`, `date`, `status`) VALUES('".$rs['id']."', '".$_POST['testcode']."', '".$unique_link."', '".$unique_code."', '".date('Y-m-d')."', '1')");


    }



 $link_response_link[]=$unique_link; 
  

} else {


 $curl = curl_init();
 curl_setopt_array($curl, array(
 CURLOPT_URL => "http://api.onlinepsychometrictest.com/test_link",
 CURLOPT_RETURNTRANSFER => true,
 CURLOPT_ENCODING => "",
 CURLOPT_MAXREDIRS => 10,
 CURLOPT_TIMEOUT => 30,
 CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
 CURLOPT_CUSTOMREQUEST => "POST",
 CURLOPT_POSTFIELDS =>
"secretCode=107b4d42ab435980e40d22bdd1e175a1&testCode=".$_POST[testcode]."&uniqueCandidateId=".$rs['id']."&title=".$rs['title'].".&firstName=".$rs['first_name']."&lastName=".$rs['last_name']."&email=".$rs['email']."&gender=".$rs['gender']."",
 CURLOPT_HTTPHEADER => array(
 "cache-control: no-cache",
 "content-type: application/x-www-form-urlencoded",
 "postman-token: 6685a8ee-c678-4609-c478-4ed40d25d996"
 ),
));
$link_response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

$link_response_data = json_decode($link_response,true);


$link_response_link[]=$link_response_data['testLink'];

    $exist_sql="SELECT * FROM test_link WHERE test_code='".$_POST[testcode]."' AND user_id='".$rs['id']."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $row=mysqli_num_rows($exist_query);
    
    if($row<=0) {

      $sql=mysqli_query($con,"INSERT INTO `test_link`(`user_id`, `test_code`, `test_link`, `invite_code`, `date`, `status`) VALUES('".$rs['id']."', '".$_POST[testcode]."', '".$link_response_data['testLink']."', '".$link_response_data['inviteCode']."', '".date('Y-m-d')."', '1')");


    }
    
}

}

echo $link_count_query_rs['no_of_links']. 'linkcount';
echo json_encode($link_response_link,true); exit;






?>