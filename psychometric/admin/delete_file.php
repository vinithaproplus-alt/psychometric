<?
date_default_timezone_set("Australia/Melbourne");

define ('ROOT_PATH', '');
include ROOT_PATH . 'includes/config.php';
$uval['id'] = (isset($_GET['id'])) ? $_GET['id'] : $_POST['id'];
$getfile =(isset($_GET['file'])) ? $_GET['file'] : $_POST['file'];
//$getfile.',';
class main
{
function delfile()
	{
		$app = $GLOBALS['app'];
		$query="SELECT * FROM ".STOCK_LIST." WHERE id='".$_GET[id]."'";
		return $app->getrows($query);
	}
}
$file = main::delfile();
//print_r($file);


$filename = explode(",", $file[0]['product_pdf']);
//print_r($filename);
$del_file = explode(",", $getfile);
//print_r($del_file);

$filename = array_diff($filename,$del_file);
/*if(($key = array_search($del_file, $filename)) !== false) {
    unset($filename[$key]);
}*/

echo count($filename);

if(count($filename)>1) {
$filename=implode(",",$filename);
$pval['product_pdf']=$filename;
} else {
$pval['product_pdf']=$filename[0];

}

/*print_r($filename);

exit;*/

//print_r($filename);


//echo $filename; exit;
$app->access_table = STOCK_LIST;
$app->save($pval, array('id = ' => $uval['id'])); 
$alert = ucfirst(str_replace('_',' ',$module_name))." Details Updated Successfully";
header('Location: ' . $_SERVER['HTTP_REFERER']);
?>