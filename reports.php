<?php require 'includes/app.php';
require_role(['Admin']);
$filters=list_filters();
$rows=get_bookings($filters);
$counts=array_fill_keys(['Pending','Approved','Rejected','Cancelled'],0);
$stages=array_fill_keys(array_slice(LABELS,0,3),0);
$groups=['Facility'=>[], 'Department'=>[]];
$upcoming=[];
foreach($rows as $row){
    $status=$row['final_status'];
    $counts[$status]++;
    if($status==='Pending')$stages[$row['status_label']]++;
    if(upcoming($row))$upcoming[]=$row;
    foreach(['Facility'=>'facility_name','Department'=>'department'] as $group=>$column){
        $name=$row[$column];
        $groups[$group][$name]??=['total'=>0,'approved'=>0,'minutes'=>0,'attendance'=>0];
        $groups[$group][$name]['total']++;
        if($status==='Approved'){
            $groups[$group][$name]['approved']++;
            $groups[$group][$name]['minutes']+=(strtotime($row['end_time'])-strtotime($row['start_time']))/60;
            $groups[$group][$name]['attendance']+=$row['expected_attendance'];
        }
    }
}
page_start('Reports');
?>
<p class="report-scope"><?=owner_role()?'Your requests':'All campus requests'?> · <?=count($rows)?> matching requests · <?=date('j M Y, g:i A')?> PKT</p>
<?php filters(['Pending',...LABELS]);?>
<p class="print-scope"><?php
$names=array_column(get_facilities(false),'name','facility_id');
foreach($filters as $k=>$v)if($v!=='')echo h(($k==='facility_id'?'Facility '.($names[$v]??'Unknown'):ucfirst($k).' '.$v).' · ');
?></p>
<div class="report-grid">
<section class="panel"><h2>Booking status</h2>
<div class="distribution">
<svg class="ring" viewBox="0 0 120 120" aria-hidden="true">
<circle cx="60" cy="60" r="50" fill="none" stroke="#edf0fa" stroke-width="13"/>
<?php $offset=0;foreach($counts as $i=>$count):
    if(!$count)continue;
    $share=100*$count/count($rows);?>
<circle class="<?=strtolower($i)?>" cx="60" cy="60" r="50" pathLength="100" fill="none" stroke-width="13" transform="rotate(-90 60 60)" stroke-dasharray="<?=$share?> <?=100-$share?>" stroke-dashoffset="<?= -$offset?>"/>
<?php $offset+=$share;endforeach;?>
<text x="60" y="60"><?=count($rows)?></text><text class="caption" x="60" y="76">Requests</text></svg>
<div class="legend"><?php foreach($counts as $label=>$count):?>
<div class="<?=strtolower($label)?>"><span><?=$label?></span><strong><?=$count?></strong></div>
<?php endforeach;?></div></div></section>
<section class="panel"><h2>Pending reviews</h2>
<?php foreach($stages as $label=>$count):?>
<div class="stage"><div><?=$label?><strong><?=$count?></strong></div><progress max="<?=max(1,$counts['Pending'])?>" value="<?=$count?>" aria-label="<?=$label?>"></progress></div>
<?php endforeach;?></section></div>
<section class="panel breakdown">
<div class="heading"><h2>Booking activity</h2><small>Hours and expected attendance cover approved events only.</small></div>
<?php foreach($groups as $group=>$items):
    arsort($items);
?>
<div class="report-table" tabindex="0" role="region" aria-label="<?=h($group)?> activity">
<table><thead><tr><th><?=$group?></th><th>Requests</th><th>Approved</th><th>Hours booked</th><th>Expected attendees</th></tr></thead>
<tbody><?php foreach($items as $name=>$data):?>
<tr><th scope="row"><?=h($name)?></th><td data-label="Requests"><?=$data['total']?></td><td data-label="Approved"><?=$data['approved']?></td><td data-label="Hours booked"><?=round($data['minutes']/60,2)?></td><td data-label="Expected attendees"><?=number_format($data['attendance'])?></td></tr>
<?php endforeach;if(!$items):?><tr><td colspan="5">No matching requests.</td></tr><?php endif;?></tbody></table></div>
<?php endforeach;?></section>
<h2 class="mb-3">Upcoming approved events (<?=count($upcoming)?>)</h2>
<?php cards($upcoming);page_end();?>
