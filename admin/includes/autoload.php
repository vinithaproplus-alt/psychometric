<?php

class AutoloadClass {

    public static function autoload($class_name) {
        include_once ROOT_PATH . 'classes/'.strtolower($class_name) . '.class.php';
    }

}

spl_autoload_register(array('AutoloadClass', 'autoload'));
?>