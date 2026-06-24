<?php

error_reporting(E_ALL);

session_start();

ini_set('display_errors', 1);

date_default_timezone_set("Australia/Melbourne");



define ('ROOT_PATH', '');

$page_title = 'Home';

$module_name = 'index';



include ROOT_PATH . 'includes/config.php';

$mod = isset($_GET['mod']) ? $_GET['mod'] : (isset($_POST['mod']) ? $_POST['mod'] : '');


/*if($app->is_logged_in() !== true)

{

	if($mod == 'Ajax')

	{

			echo "session_timed_out";

			exit;

	}

}

*/



$pval = isset($_POST['pval']) ? $_POST['pval'] : '';

$type = (isset($_GET['type'])) ? $_GET['type'] : $_POST['type'];

class Login {

	public $check_required = array('username','password');

	static $check_required_text = '<div class="alert alert-info">

						Please Enter Your Username And Password Below.

					</div>';



	function settings()

	{

		$app = $GLOBALS['app'];

		$app->access_table = GENERAL_SETTINGS;

		return $data = $app->find(array('*'), array('conditions' => array('id  = ' =>1)));

	}
	function test_links() {



		$app = $GLOBALS['app'];



	    $query = "SELECT *	FROM ".TESTLINKS."  ";



		return $test_links=$app->getrows($query);




	}

	function listview()

	{

	$app = $GLOBALS['app'];

	if($_SESSION['admin_logged_id']=="1") {

  $query_user = "SELECT * FROM ".USERS." ORDER BY id DESC ";
} else {
	 $query_user = "SELECT * FROM ".USERS." WHERE client_id='".$_SESSION['admin_logged_id']."' ORDER BY id DESC ";
}


   $data_cnt_user =$app->getrows($query_user);
   foreach ($data_cnt_user as $key => $item) {

		$usid[]=$item['id'];
		}
		$uid=implode(',', $usid);

    if($uid!='') {

		$query = "SELECT *	FROM ".ORDERDETAILS." WHERE user_id in(".$uid.") ORDER BY id DESC ";
	}

		//$data_cnt = $app->getrows($query);

		return $app->getrows($query);

	}

	function total_test()

	{

		$app = $GLOBALS['app'];

		$query = "SELECT *	FROM ".TESTSCORE." GROUP BY user_id,test_id ORDER BY id DESC ";

		return $app->getrows($query);



	}
	function test_details($uid) {


		$app = $GLOBALS['app'];

	    $query = "SELECT *	FROM ".TESTLIST." WHERE test_code='".$uid."' ";

		return $test_details=$app->getrows($query);

	}

}

class main



{



   function explode_fun($date)



	{



		return explode('-',$date);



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



		$query = "SELECT *	FROM ".TESTSCORE." GROUP BY user_id,test_id ORDER BY id DESC ";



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

$title_array = getGeneralSettings('website_name');

$title=$title_array[0]['website_name'];


$login = new Login();
$settings = $login->settings();

if(isset($_SESSION['admin_logged_id']) && $_SESSION['admin_logged_id']!="") {
	$data = $login->listview();
	}

$app->access_table = ADMIN;

/*

 *  AJAX validations for correct username / password

 */

//echo $type; exit;

if($type == 'login') {

    /*

     * Checking for required fields

     */

	if($app->login($_POST['username'], $_POST['password']) != true) {

		echo '<div class="alert alert-error show">

				<button class="close" data-dismiss="alert"></button>

				<span>You Have Entered Invalid Username or Password</span>

			</div>';

		exit;

	}



	$sval = array();

	$sval['last_login'] = date('Y-m-d H:i:s');

	$app->save($sval, array('id = ' => $_SESSION['admin_logged_id']));

	die();

}





if($app->is_logged_in() !== true) {

	include ADMIN_LAYOUT_PATH . 'common/index_header.html';

	include ADMIN_LAYOUT_PATH . 'admin_index.html';

	include ADMIN_LAYOUT_PATH . 'common/index_footer.html';

	die();

}

if($_SESSION['admin_logged_id']!='') {

	include ADMIN_LAYOUT_PATH . 'common/header.html';

	include ADMIN_LAYOUT_PATH . 'admin_home.html';

	include ADMIN_LAYOUT_PATH . 'common/footer.html';

}

?>