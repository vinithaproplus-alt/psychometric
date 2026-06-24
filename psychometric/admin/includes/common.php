<?php
error_reporting(E_ALL ^ E_NOTICE);

/**
 * include the files required
 **/

 if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', '');
}
require_once ROOT_PATH . 'includes/constants.php';
require_once ROOT_PATH . 'includes/db.php';
require_once ROOT_PATH . 'includes/tables.php';
require_once ROOT_PATH . 'includes/autoload.php';
require_once ROOT_PATH . 'includes/global_functions.php';
require_once ROOT_PATH . 'includes/defaults.php';

?>