<?php
define('ACTION',true);
require __DIR__.'/../includes/app.php';
action('index.php',function(){
    $email=input('email');
    $pass=$_POST['password']??'';
    if(!$email||!is_string($pass)||trim($pass)==='') invalid('Enter your email and password.');
    $u=sql('SELECT * FROM users WHERE active=1 AND email=?',[$email])->fetch();
    if(!$u||!password_verify($pass,$u['password_hash'])) invalid('Incorrect email or password, or account inactive.');
    session_regenerate_id(true);
    $_SESSION=['uid'=>$u['user_id'],'version'=>$u['session_version']];
    return 'dashboard.php';
});
