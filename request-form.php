<?php require 'includes/app.php';
require_role(OWNERS);
$id=(int)input('id',$_GET);
$b=$id?get_booking($id):[];
if($id)allowed($b['final_status']==='Pending');
page_start($id?'Edit request':'New request');
$u=current_user();
$values=$b+['contact_name'=>$u['full_name'],'department'=>$u['department'],'contact_email'=>$u['email']];
foreach(['event_date','start_time','end_time','expected_attendance','facility_id'] as $k)$values[$k]??=input($k,$_GET);
$options=[];
foreach(get_facilities() as $f)$options[$f['facility_id']]=$f['name'].' · '.$f['capacity'].' people';
?>
<form class="panel narrow" action="actions/save-request.php" method="post"><div class="row g-3">
<?php csrf_field(); if($id)booking_inputs($b);
field('title','Event title','text',$values['title']??'',[],true,12);
field('description','Description','textarea',$values['description']??'',[],true,12);
foreach(['category','department','contact_name','contact_phone','contact_email','expected_attendance','event_date','start_time','end_time','facility_id'] as $k)
    field($k,ucfirst(str_replace('_',' ',$k==='facility_id'?'facility':$k)),
        ['contact_phone'=>'tel','contact_email'=>'email','expected_attendance'=>'number','event_date'=>'date','start_time'=>'time','end_time'=>'time','facility_id'=>'select'][$k]??'text',$values[$k]??'',$options);
?>
<div><a href="availability.php" target="_blank" rel="noopener">Check availability ↗</a></div>
<div><button class="btn btn-primary">Submit request</button> <a href="dashboard.php">Back</a></div></div></form>
<?php page_end();?>
