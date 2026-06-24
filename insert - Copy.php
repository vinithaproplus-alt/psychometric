<?php
include("includes/db.php");
session_start();


if($_POST['submit']=="Sign up") {
    
    $exist_sql="SELECT * FROM registration WHERE email='".$_POST['email']."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $row=mysqli_num_rows($exist_query);
    
    if($row>0) {
    header('Location:signup?msg=exist');    
    } else {

    	$password=base64_encode($_POST['password'] . '-' . 'n4s'); 
   
 $sql="INSERT INTO `registration`(`title`,`first_name`, `last_name`, `email`, `gender`, `password`) VALUES('".$_POST['title']."','".$_POST['first_name']."','".$_POST['last_name']."','".$_POST['email']."','".$_POST['gender']."','".$password."')";
$query=mysqli_query($con,$sql);
header('Location:index?msg=success');
}

}


if($_POST['submit']=="Update") {
    
    $exist_sql="SELECT * FROM registration WHERE id!='".$_POST['uid']."' AND email='".$_POST['email']."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $row=mysqli_num_rows($exist_query);
   
    if($row<0) {
    header('Location:signup?msg=exist');    
    } else {

    $password=base64_encode($_POST['password'] . '-' . 'n4s'); 
   
  $sql="UPDATE registration SET title='".$_POST['title']."', first_name='".$_POST['first_name']."', last_name='".$_POST['last_name']."', email='".$_POST['email']."', gender='".$_POST['gender']."', password='".$password."' WHERE id='".$_POST['uid']."' ";; 
$query=mysqli_query($con,$sql);
header('Location:signup?msg=success');
}

}

if($_POST['submit']=="Login") {

	$password=base64_encode($_POST['password'] . '-' . 'n4s'); 

     $sql="select * from registration where email='".$_POST['email']."' and password='".$password."' and status='1' ";
     $query=mysqli_query($con,$sql);
     $rs=mysqli_fetch_array($query);
       
     if(mysqli_num_rows($query)>0)
		{
		    
			$_SESSION['login'] = $rs['email'];
			$_SESSION['username'] = $rs['first_name'];
			$_SESSION['uid'] = $rs['id'];
			header('Location:dashboard');
		}
		else 
		{
			header('Location:dashboard?msg=err');
		}
		
		
}


if($_POST['send_link']=="Send Mail") {

	 $email=$_SESSION['login'];
	$link=$_POST['final_test_code'];
	$invite_code=$_POST['final_invite_code'];
	$msg="<p>Dear ".$_SESSION['username'].",<p><p>You can start your assessment by the following link.<p>";
  $msg.="<p>".$link."</p>";

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers
$headers .= 'From: <admin@upbright.com>' . "\r\n";
//$headers .= 'Cc: myboss@example.com' . "\r\n";

	mail($email,"Test Links",$msg,$headers);


	 $exist_sql="SELECT * FROM test_link WHERE test_code='".$_POST['test_code']."' AND user_id='".$_SESSION['uid']."' ";
    $exist_query=mysqli_query($con,$exist_sql);
    $row=mysqli_num_rows($exist_query);
    
    if($row<=0) {

    	$sql=mysqli_query($con,"INSERT INTO `test_link`(`user_id`, `test_code`, `test_link`, `invite_code`, `date`, `status`) VALUES('".$_SESSION['uid']."', '".$_POST['test_code']."', '".$link."', '".$invite_code."', '".date('Y-m-d')."', '1')");


    }



	 $exist_sql="UPDATE order_details SET mail='1', link='".$link."' WHERE user_id='".$_SESSION['uid']."' AND test_code='".$_POST['test_code']."' "; 
    $exist_query=mysqli_query($con,$exist_sql);

	echo "<script>alert('Link send to your mail.');</script>";
	header('Location:dashboard?msg=sent');
	}


if($_POST['question']=="Submit") {


  for($i=1;$i<count($_POST);$i++) { 

    if($_POST['q1_'.$i.''][0]!="") { 

     $sql="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('1','CP1','".$i."','".$_POST['q1_'.$i.''][0]."','1')"; 
    $query=mysqli_query($con,$sql);
  }

  }

   $_SESSION['counter']++;

header('Location:career_preference_report');
}


if($_POST['drivers_question']=="Submit") {

  for($i=1;$i<count($_POST);$i++) { 

    if($_POST['cd1_'.$i.''][0]!="") { 

    $sql="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('1','CD','".$i."','".$_POST['cd1_'.$i.''][0]."','1')"; 
    $query=mysqli_query($con,$sql);
  }

  if($_POST['cd2_'.$i.''][0]!="") { 

    $sql="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('1','CD','".$i."','".$_POST['cd2_'.$i.''][0]."','1')"; 
    $query=mysqli_query($con,$sql);
  }

  }   
header('Location:career_drivers_report');

  }



  if($_POST['orientation_question']=="Submit") {

  for($i=1;$i<count($_POST);$i++) { 

    if($_POST['co1_'.$i.''][0]!="") { 

   $sql="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('1','CO','".$i."','".$_POST['co1_'.$i.''][0]."','1')"; 
    $query=mysqli_query($con,$sql);
  }

  if($_POST['co2_'.$i.''][0]!="") { 

   $sql="INSERT INTO `test_score_pref`(`user_id`, `test_id`, `qid`, `score`, `status`) VALUES ('1','CO','".$i."','".$_POST['co2_'.$i.''][0]."','1')"; 
    $query=mysqli_query($con,$sql);
  }

  }  

header('Location:career_orientation_report');

  }


?>