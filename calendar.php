<?php require 'includes/app.php';
require_role(ROLES);
page_start('Calendar');
$filters=list_filters();
$month=substr($filters['date']?:$filters['from'],0,7)?:input('month',$_GET);
if(!preg_match('/^[1-9]\d{3}-(0[1-9]|1[012])$/D',$month))$month=date('Y-m');
$first=strtotime($month.'-01');
$rows=[];$days=[];
foreach(get_bookings($filters) as $b){
    if(!in_array($b['final_status'],['Approved','Pending'])||substr($b['event_date'],0,7)!==$month)continue;
    $days[(int)substr($b['event_date'],8)][]=$b;
    $rows[]=$b;
}
$url=fn($offset)=>h('?'.http_build_query(array_diff_key($filters,['date'=>1,'from'=>1,'to'=>1])+['month'=>date('Y-m',strtotime($offset,$first))]));
filters(['Pending','Submitted','Under Review','Awaiting Facility Approval','Approved']);
?>
<div class="heading"><a href="<?=$url('-1 month')?>">← Prev</a><h2><?=date('F Y',$first)?></h2><a href="<?=$url('+1 month')?>">Next →</a></div>
<div class="month">
<?php foreach(explode(' ','Mon Tue Wed Thu Fri Sat Sun') as $d)echo "<strong>$d</strong>";
for($i=1;$i<date('N',$first);$i++)echo '<div></div>';
for($d=1;$d<=date('t',$first);$d++){
    echo '<div>'.$d;
    foreach($days[$d]??[] as $e)echo '<a href="request.php?id='.$e['booking_id'].'"><small class="'.($e['final_status']==='Approved'?'green':'gold').'">'.h(substr($e['start_time'],0,5).' '.$e['title'].' · '.$e['facility_name']).'</small></a>';
    echo '</div>';
}?>
</div><h2 class="mb-3">Pending and approved events</h2>
<?php cards($rows); page_end();?>
