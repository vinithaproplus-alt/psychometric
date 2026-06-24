<?php
include("includes/db.php");
session_start();

$sql="SELECT * FROM registration WHERE email ='".$_POST['usercode']."' ";
$query=mysqli_query($con,$sql);
$rs=mysqli_fetch_array($query);


  $n=10; 
function getName($n) { 
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'; 
    $randomString = ''; 
  
    for ($i = 0; $i < $n; $i++) { 
        $index = rand(0, strlen($characters) - 1); 
        $randomString .= $characters[$index]; 
    } 
  
    return $randomString; 
}


$testc=explode(',',$_POST['testcode']);

for($t=0;$t<count($testc);$t++) {

  if($testc[$t]=="CP1" || $testc[$t]=="CD" || $testc[$t]=="CO" || $testc[$t]=="AP" || $testc[$t]=="IP" || $testc[$t]=="IN" || $testc[$t]=="EGO" || $testc[$t]=="LP" || $testc[$t]=="INJ" || $testc[$t]=="DR" || $testc[$t]=="KLS" || $testc[$t]=="HM" || $testc[$t]=="VAK-ADULT" || $testc[$t]=="VAK" || $testc[$t]=="MII") {


  $serverName = $_SERVER['SERVER_NAME'];
  $serverPort = $_SERVER['SERVER_PORT'];
  $site_url = dirname('https://' . $serverName . '' . $_SERVER['REQUEST_URI']);

    $exist_test_sql="SELECT * FROM test_link WHERE test_code='".$testc[$t]."' AND user_id='".$rs['id']."' ";
    $exist_test_query=mysqli_query($con,$exist_test_sql);
    $exist_query_rs=mysqli_fetch_array($exist_test_query);
    $exist_test_row=mysqli_num_rows($exist_test_query);

     if($exist_test_row>0) {
      $unique_code=$exist_query_rs['invite_code'];
     } else {
      $unique_code=getName($n);
     }

  if($testc[$t]=='CP1') {

    $unique_link[]=$site_url. '/career_preference?' .$unique_code; 

  }
  if($testc[$t]=='CD') {

    $unique_link[]=$site_url. '/career_drivers?' .$unique_code; 

  }
  if($testc[$t]=='CO') {

    $unique_link[]=$site_url. '/career_orientation?' .$unique_code; 

  }
  if($testc[$t]=='AP') {

   $unique_link[]=$site_url. '/acquired_personality?' .$unique_code; 

  }
  if($testc[$t]=='IP') {

    $unique_link[]=$site_url. '/inherent_personality?' .$unique_code; 

  }
  if($testc[$t]=='IN') {

    $unique_link[]=$site_url. '/interpersonal_needs?' .$unique_code; 

  }
  if($testc[$t]=='EGO') {

    $unique_link[]=$site_url. '/egogram?' .$unique_code; 

  }
  if($testc[$t]=='LP') {

    $unique_link[]=$site_url. '/life_position?' .$unique_code; 

  }
  if($testc[$t]=='INJ') {

    $unique_link[]=$site_url. '/injunction?' .$unique_code; 

  }
  if($testc[$t]=='DR') {

    $unique_link[]=$site_url. '/drivers?' .$unique_code; 

  }
  if($testc[$t]=='KLS') {

    $unique_link[]=$site_url. '/kolb_learninf_style?' .$unique_code; 

  }
  if($testc[$t]=='HM') {

    $unique_link[]=$site_url. '/honey_mumford?' .$unique_code; 

  }
  if($testc[$t]=='MII') {

    $unique_link[]=$site_url. '/multiple_intelligence?' .$unique_code; 

  }
  if($testc[$t]=='VAK-ADULT') {

    $unique_link[]=$site_url. '/vak_adult?' .$unique_code; 

  }

  if($testc[$t]=='VAK') {

    $unique_link[]=$site_url. '/vak?' .$unique_code; 

  }


    $exist_sql="SELECT * FROM test_link WHERE test_code='".$testc[$t]."' AND user_id='".$rs['id']."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $row=mysqli_num_rows($exist_query);
    
    if($row<=0) {

       $sql=mysqli_query($con,"INSERT INTO `test_link`(`user_id`, `test_code`, `test_link`, `invite_code`, `date`, `status`) VALUES('".$rs['id']."', '".$testc[$t]."', '".$unique_link[$t]."', '".$unique_code."', '".date('Y-m-d')."', '1')");


    }

    //$link_response_link[]=$unique_link[$t]. ',' .$unique_code;
    $link_response_link[]=$unique_link[$t];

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
"secretCode=107b4d42ab435980e40d22bdd1e175a1&testCode=".$testc[$t]."&uniqueCandidateId=".$rs['id']."&title=".$rs['title'].".&firstName=".$rs['first_name']."&lastName=".$rs['last_name']."&email=".$rs['email']."&gender=".$rs['gender']."",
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


    $exist_sql="SELECT * FROM test_link WHERE test_code='".$testc[$t]."' AND user_id='".$rs['id']."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $row=mysqli_num_rows($exist_query);
    
    if($row<=0) {
        

      $sql=mysqli_query($con,"INSERT INTO `test_link`(`user_id`, `test_code`, `test_link`, `invite_code`, `date`, `status`) VALUES('".$rs['id']."', '".$testc[$t]."', '".$link_response_data['testLink']."', '".$link_response_data['inviteCode']."', '".date('Y-m-d')."', '1')");


    }


$link_response_link[]=$link_response_data['testLink']; 
 //$link_response_link[]=$link_response_data['testLink']. ',' .$link_response_data['inviteCode']; 


}
}
 //print_r($link_response_link);
 echo implode(' , ',$link_response_link);

?>