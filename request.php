<?php require 'includes/app.php';
require_role(ROLES);
$id=(int)input('id',$_GET);
$role=current_user()['role'];
if($role==='Coordinator')mark_under_review($id);
$b=get_booking($id);
page_start($b['request_code']);
?>
<div class="row g-4"><div class="col-lg-7"><section class="panel">
<?=badge($b['status_label'])?>
<h2 class="my-3"><?=h($b['title'])?></h2><p><?=nl2br(h($b['description']))?></p>
<dl class="row">
<?php foreach(['requester_name','department','category','event_date','expected_attendance','facility_name','location','capacity','contact_name','contact_phone','contact_email','created_at','coordinator_status','facility_status'] as $k):?>
<dt class="col-sm-5"><?=ucfirst(str_replace('_',' ',$k))?></dt><dd class="col-sm-7"><?=h($b[$k])?></dd>
<?php endforeach;?><dt class="col-sm-5">Time</dt><dd class="col-sm-7"><?=times($b)?></dd></dl>
<?php if($b['final_status']==='Pending'):
if(owner_role()):?>
<a class="btn btn-primary" href="request-form.php?id=<?=$id?>">Edit request</a>
<form method="post" action="actions/cancel-request.php" class="d-inline cancel"><?php csrf_field();booking_inputs($b);?><button class="btn btn-outline-danger">Cancel request</button></form>
<?php elseif(($role==='Coordinator'&&$b['coordinator_status']==='Under Review')||($role==='Facility Manager'&&$b['coordinator_status']==='Approved')):
$ok=$b['active']&&$b['capacity']>=$b['expected_attendance']&&!has_conflict($b['facility_id'],$b['event_date'],$b['start_time'],$b['end_time'],$id);?>
<p id="slots"><?=$ok?'Facility available for this request':'Facility unavailable or over capacity'?></p>
<form method="post" action="actions/<?=$role==='Coordinator'?'coordinator':'facility'?>-decision.php">
<?php csrf_field();booking_inputs($b);field('note','Note (required for rejection)','textarea','',[],false,12);?>
<div class="mt-3"><button class="btn btn-primary" name="decision" value="approve"><?=$role==='Coordinator'?'Approve for facility review':'Approve'?></button>
<button class="btn btn-outline-danger" name="decision" value="reject">Reject</button></div></form>
<?php endif;endif;?></section></div>
<div class="col-lg-5"><section class="panel"><h2>Approval history</h2>
<?php foreach(get_history($id) as $log):?>
<hr><strong><?=h($log['action'].' · '.$log['actor_name'])?></strong>
<div><?=h($log['old_status']??'New')?> → <?=h($log['new_status'])?></div>
<small><?=h($log['action_time'])?></small><div><?=nl2br(h($log['note']))?></div>
<?php endforeach;?></section></div></div>
<?php page_end();?>
