<?php
define('ACTION',true);
require __DIR__.'/../includes/app.php';
require_role(['Admin']);
$id=(int)input('user_id');
action('admin-users.php?'.($id?'id='.$id:'new=1'),function()use($id){
    $d=required_fields('full_name email role department');
    if(!filter_var($d['email'],FILTER_VALIDATE_EMAIL))invalid('Enter a valid email.','email');
    if(!in_array($d['role'],ROLES,true))invalid('Choose a valid role.','role');
    $active=(int)(input('active')==='1');
    $pass=$_POST['password']??'';
    if(!is_string($pass)||((!$id||$pass!=='')&&(strlen(trim($pass))<8||strlen($pass)>72||str_contains($pass,"\0"))))
        invalid('Choose a password of 8–72 bytes.','password');
    if($id===current_user()['user_id']&&(!$active||$d['role']!=='Admin'))invalid('Keep your own administrator account active.');
    $values=[...array_values($d),$active];
    if($pass!=='')$values[]=password_hash($pass,PASSWORD_DEFAULT);
    if($id){
        allowed(sql('SELECT user_id FROM users WHERE user_id=? FOR UPDATE',[$id])->fetch());
        $extra=$pass!==''?',password_hash=?':'';
        sql("UPDATE users SET full_name=?,email=?,role=?,department=?,active=?,session_version=session_version+1 $extra WHERE user_id=?",[...$values,$id]);
        if($id===current_user()['user_id'])$_SESSION['version']++;
    }else sql('INSERT INTO users(full_name,email,role,department,active,password_hash) VALUES(?,?,?,?,?,?)',$values);
    flash('User saved.');
    return 'admin-users.php';
});
