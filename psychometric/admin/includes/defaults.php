<?php
define('ROWS_PER_PAGE' , 10);
$date_format = array();
$date_format['%m-%d-%Y'] = 'MM-DD-YYYY';
$date_format['%d-%m-%Y'] = 'DD-MM-YYYY';

//$data_class = array('A','B','C','D','E','F','G');
$mail_methods = array('mail' => 'mail() function', 'smtp' => 'SMTP');

$status_array = array(1 => 'Enable', 0 => 'Disable');

$mail_temp_type = array(0 => 'Text', 1 => 'HTML');

?>