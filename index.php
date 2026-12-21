<?php require 'includes/app.php';
if(current_user())redirect('dashboard.php');
page_start('Sign in');?>
<form method="post" action="actions/login.php">
<?php csrf_field(); if(getenv('UE_DEMO')==='1'):?>
<label for="practice">Demo role</label>
<div class="control"><?=icon('role')?><select class="form-select" id="practice">
<option value="">Select a role to autofill</option>
<?php foreach(['student','faculty','coordinator','manager','admin'] as $i=>$name):?><option value="<?=$name?>@campus.test"><?=ROLES[$i]?></option><?php endforeach;?></select></div>
<?php endif;?>
<label for="email">Email address</label>
<div class="control"><?=icon('mail')?><input type="email" name="email" id="email" autocomplete="username" required class="form-control" value="<?=h(input('email',$old))?>" placeholder="you@university.edu"></div>
<label for="password">Password</label>
<div class="control"><?=icon('lock')?><input type="password" name="password" id="password" required class="form-control" autocomplete="current-password" placeholder="Enter your password">
<label class="eye" title="Show password"><input type="checkbox" id="show-password" aria-label="Show password" aria-controls="password"><?=icon('eye')?></label></div>
<button class="btn btn-primary w-100">Sign in <?=icon('arrow')?></button></form>
<?php page_end();?>
