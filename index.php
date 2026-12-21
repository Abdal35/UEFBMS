<?php require 'includes/app.php';
if(current_user())redirect('dashboard.php');
page_start('Sign in');?>
<form method="post" action="actions/login.php" class="row g-3">
<?php csrf_field(); if(getenv('UE_DEMO')==='1'):?>
<div class="col-12"><label for="practice">Fill practice credentials</label><select class="form-select" id="practice">
<option value="">Choose a role</option>
<?php foreach(['student','faculty','coordinator','manager','admin'] as $i=>$name):?><option value="<?=$name?>@campus.test"><?=ROLES[$i]?></option><?php endforeach;?></select></div>
<?php endif;field('email','Email','email','',[],true,12);field('password','Password','password','',[],true,12);?>
<div><label><input type="checkbox" id="show-password" aria-controls="password"> Show password</label></div>
<div><button class="btn btn-primary w-100">Sign in →</button></div></form>
<?php page_end();?>
