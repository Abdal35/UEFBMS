<?php
define('ACTION',true);
require __DIR__.'/../includes/app.php';
allowed($_SERVER['REQUEST_METHOD']==='POST' && isset($_SESSION['token']) && hash_equals($_SESSION['token'],input('csrf')));
$_SESSION=[];
session_destroy();
redirect('index.php');
