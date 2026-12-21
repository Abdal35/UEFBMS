<?php
const ROLES=['Student','Faculty','Coordinator','Facility Manager','Admin'];
const OWNERS=['Student','Faculty'];
session_name('UEFBMS');
session_start(['use_strict_mode'=>1,'cookie_httponly'=>1,'cookie_samesite'=>'Lax','cookie_secure'=>($_SERVER['HTTPS']??'')==='on']);
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function input($k,$src=null){
    $v=($src??$_POST)[$k]??'';
    return is_string($v)?trim($v):'';
}
function allowed($ok){
    if(!$ok){http_response_code(403);exit('Access denied. Reload the page or check your role.');}
}
function redirect($page){
    header('Location: '.(defined('ACTION')?'../':'').$page,true,303);
    exit;
}
function current_user(){
    static $user;
    if(!isset($_SESSION['uid'])) return null;
    return $user??=sql('SELECT user_id,full_name,email,role,department FROM users WHERE user_id=? AND active=1 AND session_version=?',
        [$_SESSION['uid'],$_SESSION['version']])->fetch()?:null;
}
function require_login(){if(!current_user())redirect('index.php');}
function require_role(array $roles){
    require_login();
    allowed(in_array(current_user()['role'],$roles,true));
}
function owner_role(){return in_array(current_user()['role'],OWNERS,true);}
function csrf_field(){
    $_SESSION['token']??=bin2hex(random_bytes(32));
    echo '<input type="hidden" name="csrf" value="'.$_SESSION['token'].'">';
}
function flash($message=null){
    if($message!==null){$_SESSION['flash']=$message;return;}
    $msg=$_SESSION['flash']??'';
    unset($_SESSION['flash']);
    return $msg;
}
function invalid($message,$field='general'){
    $_SESSION['fields']=[$field=>$message];
    throw new DomainException($message);
}
function action($back,$callback){
    allowed($_SERVER['REQUEST_METHOD']==='POST' && isset($_SESSION['token']) && hash_equals($_SESSION['token'],input('csrf')));
    try {
        db()->beginTransaction();
        $target=$callback();
        db()->commit();
        unset($_SESSION['old'],$_SESSION['error']);
        redirect($target);
    }catch(Throwable $e){
        if(db()->inTransaction())db()->rollBack();
        if($e instanceof DomainException) $msg=$e->getMessage();
        else {
            error_log($e->getMessage());
            $msg=($e->errorInfo[1]??0)==1062?'Email or facility name already in use.':'Unable to save changes. Reload and retry.';
        }
        $_SESSION['error']=$msg;
        $_SESSION['old']=array_diff_key($_POST,array_flip(['password','csrf']));
        redirect($back);
    }
}
