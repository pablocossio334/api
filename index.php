<?php
ini_set('display_errors',1);
ini_set('log_errors',1);
ini_set('error_log','php_error_log');

require_once "controllers/routesController.php";
$index=new RoutesController();
$index->index();
?>