<?php



session_start();



ini_set ('display_errors', 'Off');



date_default_timezone_set("Australia/Melbourne");


define ('ROOT_PATH', '');



$page_title = 'Report List';



$module_name = 'report_list_psyco';


include ROOT_PATH . 'includes/config.php';



$mod = (isset($_GET['mod'])) ? $_GET['mod'] : $_POST['mod'];







if($app->is_logged_in() !== true) 



{



	if($mod == 'Ajax') 



	{



			echo "session_timed_out";



			exit;



	}



	else



	{



		header('Location: index.php');



		exit;



	}	



}











/**



 * Get values from js



 **/



$pval = $_POST['pval'];



$uval['id'] = (isset($_GET['id'])) ? $_GET['id'] : $_POST['id'];



$type = (isset($_GET['type'])) ? $_GET['type'] : $_POST['type'];



$page_no =  (isset($_GET['page_no'])) ? $_GET['page_no'] : $_POST['page_no'];







$change_status_array['status'] =  (isset($_GET['status'])) ? $_GET['status'] : $_POST['status'];



if($page_no <= 0) 



{



	$page_no = 1;



}





class main



{



   function explode_fun($date)  



	{



		return explode('-',$date);



	}

	function user_group()
	{
		$app = $GLOBALS['app'];
		$query="SELECT * FROM ".USERS." WHERE group_id!='0' GROUP BY group_id ";
		return $app->getrows($query);
	}

	function settings()

	{

		$app = $GLOBALS['app'];

		$app->access_table = GENERAL_SETTINGS;;

		return $data = $app->find(array('*'), array('conditions' => array('id  = ' =>1)));	

	}



	function listview()

	{


		$app = $GLOBALS['app'];	

if($_GET['search_term']!="" || $_GET['user_group']!="") {

	if($_GET['search_term']!="") {

  $query_user = "SELECT * FROM ".USERS." WHERE (first_name LIKE '%".trim($_GET['search_term'])."%' OR last_name LIKE '%".trim($_GET['search_term'])."%' OR email LIKE '%".trim($_GET['search_term'])."%' OR email ='".$_GET['search_term']."') ORDER BY id DESC "; 
} else if($_GET['user_group']!=""){
$query_user = "SELECT * FROM ".USERS." WHERE group_id='".$_GET['user_group']."' ORDER BY id DESC "; 	
} else if($_GET['search_term']!="" && $_GET['user_group']!=""){
$query_user = "SELECT * FROM ".USERS." WHERE (first_name LIKE '%".trim($_GET['search_term'])."%' OR last_name LIKE '%".trim($_GET['search_term'])."%' OR email LIKE '%".trim($_GET['search_term'])."%' OR email ='".$_GET['search_term']."') OR group_id='".$_GET['user_group']."' ORDER BY id DESC ";	
}  else {
	$query_user = "SELECT * FROM ".USERS." WHERE (first_name LIKE '%".trim($_GET['search_term'])."%' OR last_name LIKE '%".trim($_GET['search_term'])."%' OR email LIKE '%".trim($_GET['search_term'])."%' OR email ='".$_GET['search_term']."') ORDER BY id DESC "; 
}

   $data_cnt_user =$app->getrows($query_user);
   foreach ($data_cnt_user as $key => $item) {
   	$usid[]=$item['id'];
   	}
		$uid=implode(',', $usid);
		if($uid=="") {
			$uid='NULL';
		} else {
			$uid=$uid;
		}

		/*if($_GET['approve_all']!="") {

  $status_sql="UPDATE ".TESTLINKS." SET test_status='".$_GET['approve_all']."' WHERE  user_id in(".$uid.") ";
      $app->execute($status_sql);
  }*/

  if($_GET['approve_all']!="") {
			$teststatus="AND test_status='".$_GET['approve_all']."' ";
		} else {
			$teststatus="AND 1=1";
		}

		if($_GET['test_code']!="") {
			$testcodestatus="AND test_code='".$_GET['test_code']."' ";
		} else {
			$testcodestatus="AND 1=1";
		}

   $query = "SELECT *FROM ".TESTLINKS." WHERE (test_code!='MII' AND test_code!='VAK' AND test_code!='VAK-ADULT' AND test_code!='HM' AND test_code!='KLS'AND test_code!='DR' AND test_code!='INJ'AND test_code!='LP' AND test_code!='EGO' AND test_code!='IN' AND test_code!='IP' AND test_code!='AP' AND test_code!='CO' AND test_code!='CD' AND test_code!='CP1') AND user_id in(".$uid.") ".$teststatus." ".$testcodestatus."   ORDER BY id DESC "; 

   
} else {

	if($_GET['approve_all']!="") {
			$teststatus="test_status='".$_GET['approve_all']."' ";
		} else {
			$teststatus="1=1";
		}

		if($_GET['test_code']!="") {
			$testcodestatus="test_code='".$_GET['test_code']."' ";
		} else {
			$testcodestatus="1=1";
		}

		 $query = "SELECT *	FROM ".TESTLINKS." WHERE (test_code!='MII' AND test_code!='VAK' AND test_code!='VAK-ADULT' AND test_code!='HM' AND test_code!='KLS'AND test_code!='DR' AND test_code!='INJ'AND test_code!='LP' AND test_code!='EGO' AND test_code!='IN' AND test_code!='IP' AND test_code!='AP' AND test_code!='CO' AND test_code!='CD' AND test_code!='CP1') AND ".$teststatus." AND ".$testcodestatus."  ORDER BY id DESC  ";
 } 



		$data_cnt = $app->getrows($query);



		$count = count($data_cnt);					



		if ($count > 0) 



		 {



				Paging::set_max( $count );



				Paging::calc();



				$query1 = $query.' '.Paging::get_sql_limit();



				return $app->getrows($query1);



		 }



		/*return $app->getrows($query);*/



	}



	function user_details($uid) {



		$app = $GLOBALS['app'];



	    $query = "SELECT *	FROM ".USERS." WHERE id=".$uid;



		return $user_details=$app->getrows($query);



	}



	function test_details($uid) {







		$app = $GLOBALS['app'];



	    $query = "SELECT *	FROM ".TESTLIST." WHERE test_code='".$uid."' ";



		return $test_details=$app->getrows($query);







	}



	function test_links() {



		$app = $GLOBALS['app'];



	    $query = "SELECT *	FROM ".TESTLINKS."  ";



		return $test_links=$app->getrows($query);




	}



	function get_report_id($tid) {







		$app = $GLOBALS['app'];



	    $query = "SELECT *	FROM ".TESTLIST." WHERE test_code='".$tid."' ";



		 $report_details=$app->getrows($query);

		 return $report_details[0]['report_id']; 







	}



	function send_sms($mobile_number,$message) {



$postUrl = "http://sms.propluslogics.com/app/smsapi/index.php";

$api_key="45B6538F23EC7E";

$campaign=1;

$routeId="20";

$type="text";

$senderId="CHALOM";

$sms_url="http://sms.propluslogics.com/app/smsapi/index.php";







            $ch = curl_init();

            curl_setopt($ch,CURLOPT_URL, $postUrl);

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

            curl_setopt($ch, CURLOPT_POST, 1);

            curl_setopt($ch, CURLOPT_POSTFIELDS,"key=".$api_key."&campaign=".$campaign."&routeid=".$routeId."&type=".$type."&contacts=".$mobile_number."&senderid=".$senderId."&msg=".$message);

            $response = json_decode(curl_exec($ch),true);







      curl_close($ch);



}







}







Paging::set_per_page(ROWS_PER_PAGE);



Paging::set_current_page($page_no);



$seriol_no = Paging::get_first_id()+1;



 



$app = $GLOBALS['app'];



$app->access_table = TESTSCORE;



switch($type)



{



	case 'exists':



		$query = "SELECT email FROM ".TESTSCORE." WHERE id!='".$uval['id']."' AND status=1 AND email = '".$_POST['email']."'";	



		$data =  $app->getrows($query);		



		echo count($data);		



		exit;



		



	case 'edit':



		$data = $app->find(array('*'), array('conditions' => array('id = ' => $uval['id'])));



		$pval = $data[0];



	case 'create':



		include ADMIN_LAYOUT_PATH . 'forms/'.$module_name.'.html';



     break;



	

       case 'download':



$curl = curl_init();

curl_setopt_array($curl, array(

 CURLOPT_URL => "http://api.onlinepsychometrictest.com/report_pdf",

 CURLOPT_RETURNTRANSFER => true,

 CURLOPT_ENCODING => "",

 CURLOPT_MAXREDIRS => 10,

 CURLOPT_TIMEOUT => 30,

 CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

 CURLOPT_CUSTOMREQUEST => "POST",

 CURLOPT_POSTFIELDS =>

"secretCode=107b4d42ab435980e40d22bdd1e175a1&inviteCode=".$_GET[invitecode]."&reportID=".$_GET[rid]." ",



));



$destination = dirname(__FILE__) . '/pdf/file.pdf';

$file = fopen($destination, "w+");

fputs($file, $data);

fclose($file);

$filename = ''.$_GET[user_name].'_'.$_GET[testcode].'_report.pdf';



header("Cache-Control: public");

header("Content-Description: File Transfer");

header("Content-Disposition: attachment; filename=$filename");

header("Content-Type: application/pdf");

header("Content-Transfer-Encoding: binary");

$response = curl_exec($curl);

$err = curl_error($curl);

curl_close($curl);

if ($err) {

 echo "cURL Error #:" . $err;

} else {

 echo $response;

}



 //header('Location:report_list.php');



       break;



	case 'delete':



	 		 	



		$notice = $alert = ucfirst(str_replace('_',' ',$module_name))." Deleted successfully!";	



		$app->delete($uval);



			



	case 'paging':



	case 'back':



		//Get category records with pagination



		//=================================



        $data = main::Listview();



		include ADMIN_LAYOUT_PATH . $module_name.'.html';



        if($type == 'delete') echo '~~'.$notice;



        if($type == 'back') {



			echo '~~';



			include ADMIN_LAYOUT_PATH . 'common/bread_crumbs.html';



		}



        exit;



    break;

    


  	case 'change_status':



        $app->save($change_status_array, array('id = ' => $uval['id']));



        echo $change_status_array['status'];



     break;







     case 'change_status_all_field':





      $sql="UPDATE ".TESTSCORE." SET status='".$_GET['val']."' WHERE test_id='".$_GET['testcode']."' AND user_id='".$_GET['userid']."' ";



      $app->execute($sql);



    if($_GET['val']==1) { 





$sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='test_approval' AND test_code='".$_GET['testcode']."' AND user_id='".$_GET['userid']."' ";

$sms_exist_query= $app->getrows($sms_exist_sql);

$sms_row=count($sms_exist_query);

    

    if($sms_row==0) {



 $general_settings = main::settings();



$sms_settings_sql="SELECT * FROM  registration WHERE id='".$_GET['userid']."' ";

$sms_settings_rs=$app->getrows($sms_settings_sql);



  $mobile_number=$sms_settings_rs[0]['mobile_no'];

  $sms_text="Admin approved your test report on ".$general_settings[0]['website_name'].". View report on your dashboard.";

  $sms_text.="<br><br>Test Code : ".$_GET['testcode']." ";

  $message=$sms_text;

   main::send_sms($mobile_number,$message);



     $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$sms_settings_rs[0]['id']."', 'test_approval', '".$message."', '".$_GET['testcode']."', '".date('Y-m-d')."', '1')");



}



}





      header('Location:report_list_psyco.php');







     break;







      case 'change_test_status':







      $sql="UPDATE ".TESTLINKS." SET test_status='".$_GET['val']."' WHERE test_code='".$_GET['testcode']."' AND user_id='".$_GET['userid']."' "; 



      $app->execute($sql);





      if($_GET['val']==1) { 





$sms_exist_sql="SELECT * FROM sms_details WHERE sms_to='test_approval' AND test_code='".$_GET['testcode']."' AND user_id='".$_GET['userid']."' ";

$sms_exist_query= $app->getrows($sms_exist_sql);

$sms_row=count($sms_exist_query);

    

    if($sms_row==0) {



 $general_settings = main::settings();



$sms_settings_sql="SELECT * FROM  registration WHERE id='".$_GET['userid']."' ";

$sms_settings_rs=$app->getrows($sms_settings_sql);



  $mobile_number=$sms_settings_rs[0]['mobile_no'];

  $sms_text="Admin approved your test report on ".$general_settings[0]['website_name'].". View report on your dashboard.";

  $sms_text.="<br><br>Test Code : ".$_GET['testcode']." ";

  $message=$sms_text;

   main::send_sms($mobile_number,$message);



     $sms_send_sql=mysqli_query($con,"INSERT INTO `sms_details`(`user_id`, `sms_to`, `msg`, `test_code`, `date`, `status`) VALUES('".$sms_settings_rs[0]['id']."', 'test_approval', '".$message."', '".$_GET['testcode']."', '".date('Y-m-d')."', '1')");



}



}



      header('Location:report_list_psyco.php');



     break;







     case 'delete_report':



	 		 	



		$sql="DELETE FROM ".TESTSCORE." WHERE test_id='".$_GET['testcode']."' AND user_id='".$_GET['userid']."' ";



      $app->execute($sql);



      header('Location:report_list_psyco.php');



	break;		



  	default:



		$data = main::listview();



     	include ADMIN_LAYOUT_PATH . 'common/header.html';



		include ADMIN_LAYOUT_PATH . $module_name.'.html';



		include ADMIN_LAYOUT_PATH . 'common/footer.html';



        break;



}



?>