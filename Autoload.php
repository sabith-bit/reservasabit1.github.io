<?php
spl_Autoload_register(function($class) {
    if (file_exists('config/app/' . $class . '.php')) {
        require_once 'config/app/' . $class . '.php';
    }
});
?>
