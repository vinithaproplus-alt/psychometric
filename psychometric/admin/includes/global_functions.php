<?php

function build_get_select($data,$field,$selected = '') {
	if(count($data) > 0) {
		for($i=0; $i<count($data); $i++) {
			$selected_option = ($selected == $data[$i]['id']) ? 'selected' : '';
			echo '<option value="'.$data[$i]['id'].'" '.$selected_option.'>'.$data[$i][$field].'</option>';
		}
	}
}


function build_select_options($data, $selected = '') {

	if(count($data) > 0) {
		$j=0;
		foreach($data as $key => $val) {
			$selected_option = '';
			if($selected != ""){
			 $selected_option = ($selected == $key) ? 'selected' : '';
			}
			if($j == 0){
			 $selected_option = "selected='selected'";
			}
			echo '<option value="'.$key.'" '.$selected_option.'>'.$val.'</option>';
			$j++;
		}
	}
}


function find_root_path() {

  $path_parts = pathinfo($_SERVER['PHP_SELF']);
  $is_val = isSSL();
  $server_name =  $_SERVER['HTTP_HOST'];

  if($is_val === TRUE){
    $url_value = 'https://' . $server_name;
  }	else {
	$url_value = 'http://' . $server_name;
  }
  return $url_value . $path_parts['dirname'] . '/';

}


function isSSL(){
	if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 1) /* Apache */ {
	   return TRUE;
	} elseif (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') /* IIS */ {
	   return TRUE;
	} elseif (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) /* others */ {
	   return TRUE;
	} else {
	return FALSE; /* just using http */
	}
}
function mainrootpath(){

	$hostURL = "http://".$_SERVER['HTTP_HOST'].rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
	$dir = explode("/", $hostURL);
	array_pop($dir);
	$rootpath = implode( "/", $dir );
    return $rootpath;
}
function display_top_alert($content,$color){
?>
  <script language='javascript'>
		show_productStatus('<?php echo $content?>','<?php echo $color ?>');
  </script>
<?php

}

//============================End================================================//

function upload_files($upload_path,$tmp_name,$img_name,$id)
{

	$arrimg = array();
	$arrimg = preg_split("/\./",$img_name);
	$imgextn=$arrimg[count($arrimg)-1];
	$imgname=$id.".".$imgextn;
	$imgnames=preg_replace("/ /","_",$imgname);

	if(is_readable($tmp_name)) {

	$imgcontent1 = file_get_contents($tmp_name);

	$file_location=$upload_path.$imgnames;

	$ffimg2 = file_put_contents($file_location,$imgcontent1);

	return $imgnames;
}

}






/**
 * Generate string of random characters
 *
 * @param integer $length  Length of the string to generate
 * @param integer $lower   Include lower case characters
 * @param integer $upper   Include uppercase characters
 * @param integer $nums    Include numbers
 * @param integer $special Include special characters
 * @return string
 */



function findexts ($filename)
 {
 $filename = strtolower($filename) ;
 $exts = split("[/\\.]", $filename) ;
 $n = count($exts)-1;
 $exts = $exts[$n];
 return $exts;
 }


 function getGeneralSettings($field){

 	$app = $GLOBALS['app'];
	$app->access_table = GENERAL_SETTINGS;
	return $data_settings = $app->find(array($field), array('conditions' => array('id = ' => 1)));

 }

 function display_top_notify($data,$type=0,$friends_array="")
{
    if($type == '0')
    {

        $tablecont.="<table width=\"100%\" align=\"center\" cellpadding=\"0\" cellspacing=\"0\" bgcolor=\"#FFFFFF\" class=\"alert_border\">
	<tr class=\"table_cont black\">
		<td class=\"green_alert\">&nbsp;$data</td>
	</tr>
        </table>";

    }
    else if($type == '1')
    {

        $tablecont.="<table width=\"100%\" align=\"center\" cellpadding=\"0\" cellspacing=\"0\" bgcolor=\"#FFFFFF\" class=\"alert_border\" border=\"0\">
	        <tr class=\"table_cont black\">
		        <td class=\"red_alert\">&nbsp;&nbsp;$data</td>
        	</tr>
        </table>";

    }
    return $tablecont;
}

function alert_type ($alert_type)
{
	global $alert_txt;
	// include alerts
	include_once 'system_alerts.php';
	if (is_array($alert_type))
	{
		$alert_bold = $alert_type[0];
		$alert_action = $alert_type[1];
	}
	else
	{
		$alert_bold = $alert_txt['default'][0];
		if ($alert_txt[$alert_type][0] != '')
		{
			$alert_bold = $alert_txt[$alert_type][0];
		}
		$alert_action = $alert_txt['default'][1];
		if ($alert_txt[$alert_type][1] != '')
		{
			$alert_action = $alert_txt[$alert_type][1];
		}
	}
	$alert_message = "<span class=\"alert\">" . $alert_bold . "</span><br>" . $alert_action . "<br>";
	return $alert_message;
}

function addtocart($cid,$amount,$pid,$q,$upload_type){

	//echo $cid; exit;

		if($cid<1 or $q<1 or $amount<1) return;

		if(is_array($_SESSION['cart'])){
			//if(product_exists($cid)) return;
			$max=count($_SESSION['cart']);
			$_SESSION['cart'][$max]['documentid']=$cid;
			$_SESSION['cart'][$max]['qty']=$q;
			$_SESSION['cart'][$max]['amount']=$amount;
			$_SESSION['cart'][$max]['plan_id']=$pid;
			$_SESSION['cart'][$max]['upload_type']=$upload_type;


		}
		else{
			$_SESSION['cart']=array();
			$_SESSION['cart'][0]['documentid']=$cid;
			$_SESSION['cart'][0]['qty']=$q;
			$_SESSION['cart'][0]['amount']=$amount;
			$_SESSION['cart'][0]['plan_id']=$pid;
			$_SESSION['cart'][0]['upload_type']=$upload_type;
		}
	}

function title()
{
	$app = $GLOBALS['app'];
	$query="SELECT * FROM ".GENERAL_SETTINGS." WHERE id=1";
	$data = $app->getrows($query);
	return $data[0]['website_name'];
}

function user_details($id)
{
	$app = $GLOBALS['app'];
	$app->access_table = USERS;
	$sql="SELECT * FROM ".USERS." WHERE id='".$id."' ";
	return $data = $app->getrows($sql);
}


function star_rating_display($avg_stars)
{

		 // Calculate the width of the yellow stars
	   $star_image_width = 0.92; // 1em; Could change to 16 for image of a star that is 16 pixels wide
	   $grey_star = '&#9733;'; // HTML entity of a star used for blank stars in ratings
	   $star_width_type = 'em'; // Change to 'px' for pixels if using an image instead of HTML entity
	   $yellow_star = '&#9733;'; // HTML entity of a star
	   $yellow = "#ff6633"; // Color used for HTML star entity
	   $grey = "#999999"; // Color used for remainder of stars not in the rating value
	   $avg_stars_width = $star_image_width * $avg_stars;
		// Put 5 grey stars in relative span
	   $stars_display="";
	   $stars_display .= "<span style='position: relative; display:inline-block; color:".$grey."'>".
							$grey_star.$grey_star.$grey_star.$grey_star.$grey_star;
		// Overlay 5 yellow stars on top of the grey stars
		$stars_display .= "<span style='position: absolute; top: 0; left: 0; color: $yellow; overflow:hidden; width: ".$avg_stars_width.$star_width_type." '>".
							$yellow_star.$yellow_star.$yellow_star.$yellow_star.$yellow_star."</span>";
		// Close relative span
		echo $stars_display .= "</span>";

}
function update_avg_rating($company_id )
{
$app = $GLOBALS['app'];
  $rating_query = "SELECT ROUND( AVG( rating_vote ) , 1 ) AS avg_votes, COUNT( * ) AS total_votes
								FROM equity_rating
								WHERE company_id =$company_id ";
								$rating_result = $app->getrows($rating_query);
								if (count($rating_result))
										{
								 $total_votes = $rating_result[0]['total_votes'];
								 $avg_stars = $rating_result[0]['avg_votes'];
							    $mysql_query="UPDATE company set rating='".$avg_stars."' where id=$company_id";
								$app->execute($mysql_query);
                                         }
}
function check_rating($cid)
	{
		$app = $GLOBALS['app'];
		$app->access_table = COMPANY;
		$avg_sql="SELECT * FROM ".COMPANY." WHERE id='".$cid."' ";
		return $data = $app->getrows($avg_sql);
	}


function howManyDays($startDate,$endDate) {

    $date1  = strtotime($startDate." 0:00:00");
    $date2  = strtotime($endDate." 23:59:59");
    $res    =  (int)(($date2-$date1)/86400);

return $res;
}

?>