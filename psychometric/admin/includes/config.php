<?php

define('ADMIN_LAYOUT_PATH', ROOT_PATH . 'layouts/default/');
define('ADMIN_IMAGE_PATH', ROOT_PATH . 'layouts/default/images/');

define ('LOGO_WIDTH', '150');
define ('LOGO_HEIGHT', '100');


require_once ROOT_PATH.'includes/common.php';

$app = new Application();

$html_root_path = find_root_path();

$ckeditor_path= "editor/ckfinder/";

$base_url = $html_root_path; // Use the root path as the base URL

?>