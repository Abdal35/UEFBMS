<?php require 'includes/app.php';
require_role(ROLES);
page_start('Find a facility');
$keys=['event_date'=>'date','start_time'=>'time','end_time'=>'time','expected_attendance'=>'number'];
?>
<form class="panel mb-4"><div class="row g-3">
<?php foreach($keys as $k=>$type)field($k,ucfirst(str_replace('_',' ',$k)),$type,input($k,$_GET),[],true,3);?>
<div><button class="btn btn-primary">Search availability</button> <a href="availability.php">Clear</a></div></div></form>
<?php
if($_GET){
    $errors=check_inputs($_GET);
    if($errors)echo '<p class="alert alert-danger">'.h(implode(' ',$errors)).'</p>';
    else{
        $params=[];
        foreach($keys as $k=>$type)$params[$k]=input($k,$_GET);
        $free=find_available_facilities(...array_values($params));
        echo '<h2 class="mb-3">'.count($free).' available</h2><div class="row g-3">';
        foreach($free as $f):?>
        <div class="col-md-6 col-lg-4"><div class="panel"><h3><?=h($f['name'])?></h3><p><?=h($f['location'])?> · <?=$f['capacity']?> people</p>
        <?php if(owner_role()):?><a href="request-form.php?<?=h(http_build_query($params+['facility_id'=>$f['facility_id']]))?>">Request facility →</a><?php endif;?></div></div>
        <?php endforeach;echo '</div>';
    }
}
page_end();
