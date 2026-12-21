<?php
$logo='<svg width="36" height="36" viewBox="0 0 36 36" fill="none" aria-hidden="true"><rect width="36" height="36" rx="10" fill="#9de8cc"/><path d="M6 15L18 8L30 15H6ZM8 27H28M11 18V24M18 18V24M25 18V24" stroke="#123936" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg> UEFBMS';
function page_start($title){
    global $logo,$old;
    $old=$_SESSION['old']??[];
    $error=$_SESSION['error']??'';
    unset($_SESSION['old'],$_SESSION['error']);
    $u=current_user();
    ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="assets/mark.svg"><title><?=h($title)?> | UEFBMS</title><link rel="stylesheet" href="assets/bootstrap.min.css"><link rel="stylesheet" href="assets/style.css?v=5"><script defer src="assets/app.js?v=5"></script></head><body>
<?php if($u):
    $nav=['dashboard'=>'Dashboard','availability'=>'Availability','calendar'=>'Calendar','reports'=>'Reports'];
    $nav+=match($u['role']){
        'Coordinator'=>['coordinator-queue'=>'Review queue'],
        'Facility Manager'=>['manager-queue'=>'Facility queue'],
        'Admin'=>['admin-facilities'=>'Facilities','admin-users'=>'Users'],
        default=>[]
    };?>
<header><div class="container top"><a class="brand" href="dashboard.php"><?=$logo?></a><nav>
<?php foreach($nav as $key=>$label):?><a class="<?=basename($_SERVER['SCRIPT_NAME'])===$key.'.php'?'current':''?>" href="<?=$key?>.php"><?=$label?></a><?php endforeach;?>
</nav><form action="actions/logout.php" method="post"><?php csrf_field();?><button class="logout">Sign out ↗</button></form></div></header>
<main class="container py-4 py-md-5"><div class="heading"><div><div class="eyebrow"><?=h($u['role'].' / '.$u['full_name'])?></div><h1><?=h($title)?></h1></div>
<?php if(owner_role() && basename($_SERVER['SCRIPT_NAME'])!=='request-form.php'):?><a href="request-form.php" class="btn btn-primary">＋ New request</a><?php endif;?></div>
<?php else:?>
<main class="login"><section class="art"><div class="brand"><?=$logo?></div><div class="intro"><span class="eyebrow">UNIVERSITY EVENT &amp; FACILITY BOOKING SYSTEM</span><h1>Campus events<br>and facilities<span>.</span></h1></div></section>
<section class="entry"><div class="entry-inner"><h1>Welcome back</h1><p>Sign in to manage campus bookings.</p>
<?php endif;
    if($error)echo '<div role="alert" class="alert alert-danger">'.h($error).'</div>';
    if($msg=flash())echo '<div class="alert alert-success">'.h($msg).'</div>';
}
function page_end(){
    unset($_SESSION["fields"]);
    if(!current_user())echo '</div></section>';
    echo '</main><footer class="text-center small py-3">UEFBMS · All times in Pakistan Standard Time (UTC+5)</footer></body></html>';
}
function field($key,$label,$type='text',$default='',$choices=[],$required=true,$width=6){
    global $old;
    $v=input($key,$old);
    if(!isset($old[$key]))$v=$default;
    if($type==='time')$v=substr($v,0,5);
    $attrs=' name="'.$key.'" id="'.$key.'"'.($required?' required':'');
    echo '<div class="col-md-'.$width.'"><label for="'.$key.'">'.h($label).'</label>';
    if($type==='select'){
        echo '<select class="form-select"'.$attrs.'><option value="">Select…</option>';
        foreach($choices as $k=>$name)echo '<option value="'.h($k).'"'.((string)$k===(string)$v?' selected':'').'>'.h($name).'</option>';
        echo '</select>';
    }elseif($type==='textarea')echo '<textarea class="form-control" maxlength="6000" rows="3"'.$attrs.'>'.h($v).'</textarea>';
    else{
        $attrs.=match($type){
            'number'=>' min="1" step="1"','date'=>' min="'.date('Y-m-d').'"',
            'tel'=>' maxlength="30" pattern="[+0-9 \(\)\\-]{7,30}" title="Enter a phone number"',
            'password'=>' maxlength="72"','email'=>' maxlength="180"',default=>' maxlength="150"'};
        echo '<input class="form-control" type="'.$type.'"'.$attrs.' value="'.h($v).'">';
    }
    echo '<div class="invalid-feedback d-block">'.h($_SESSION['fields'][$key]??'').'</div></div>';
}
function badge($label){
    $color=match($label){'Active','Approved'=>'green','Rejected','Cancelled','Inactive'=>'red','Awaiting Facility Approval'=>'blue',default=>'gold'};
    return '<span class="pill '.$color.'">'.h($label).'</span>';
}
function times($b){return h(substr($b['start_time'],0,5).' – '.substr($b['end_time'],0,5));}
function cards($rows){
    if(!$rows)echo '<div class="empty">No matching events.</div>';
    foreach($rows as $b):?>
    <article class="event"><div class="day"><?=date('d',strtotime($b['event_date']))?><small><?=date('M',strtotime($b['event_date']))?></small></div>
    <div><small><?=h($b['request_code'].' · '.$b['event_date'])?></small><h3><a href="request.php?id=<?=$b['booking_id']?>"><?=h($b['title'])?></a></h3>
    <?=h($b['requester_name'].' · '.$b['department'])?></div>
    <div><strong><?=h($b['facility_name'])?></strong><br><?=times($b)?> · <?=(int)$b['expected_attendance']?> people</div>
    <div><?=badge($b['status_label'])?></div></article>
    <?php endforeach;
}
function stats(){
    echo '<div class="stats">';
    foreach(get_status_counts() as $label=>$count)echo '<div><span>'.h($label).'</span><b>'.(int)$count.'</b></div>';
    echo '</div>';
}
function filters($statuses=LABELS){
    $options=['facility_id'=>['Facility',array_column(get_facilities(false),'name','facility_id')],'status'=>['Status',array_combine($statuses,$statuses)]];
    echo '<form class="panel filters mb-4">';
    if(basename($_SERVER['SCRIPT_NAME'])==='calendar.php')echo '<input type="hidden" name="month" value="'.h($GLOBALS['month']).'">';
    foreach(['title','date','from','to','department'] as $key)
        echo '<label>'.ucfirst($key).'<input class="form-control" type="'.(in_array($key,['title','department'])?'text':'date').'" name="'.$key.'" value="'.h(input($key,$_GET)).'"></label>';
    foreach($options as $key=>[$title,$list]){
        echo '<label>'.$title.'<select class="form-select" name="'.$key.'"><option value="">All</option>';
        foreach($list as $k=>$name)echo '<option value="'.h($k).'"'.(input($key,$_GET)==$k?' selected':'').'>'.h($name).'</option>';
        echo '</select></label>';
    }
    echo '<button class="btn btn-primary">Filter</button><a href="?">Clear</a></form>';
}
function booking_inputs($b){
    echo '<input type="hidden" name="booking_id" value="'.(int)$b['booking_id'].'"><input type="hidden" name="revision" value="'.(int)$b['revision'].'">';
}
function admin_list($users){
    global $old;
    $kind=$users?'user':'facility';
    $key=$kind.'_id';
    $id=(int)input('id',$_GET);
    $all=array_column($users?get_users():get_facilities(false),null,$key);
    allowed(!$id||isset($all[$id]));
    page_start($users?'Users':'Facilities');
    if($id||isset($_GET['new'])){
        $r=$all[$id]??[];
        ?>
        <form class="panel narrow" method="post" action="actions/save-<?=$kind?>.php">
        <h2 class="mb-3"><?=$id?'Edit':'Add'?> <?=$kind?></h2><div class="row g-3">
        <?php csrf_field();?>
        <input type="hidden" name="<?=$key?>" value="<?=$id?>">
        <?php if($users){
            field('full_name','Full name','text',$r['full_name']??'');
            field('email','Email','email',$r['email']??'');
            field('role','Role','select',$r['role']??'',array_combine(ROLES,ROLES));
            field('department','Department','text',$r['department']??'');
            field('password',$id?'New password (leave blank to keep)':'Password (8–72 bytes)','password','',[],!$id,12);
        }else{
            field('name','Name','text',$r['name']??'');
            field('location','Location','text',$r['location']??'');
            field('capacity','Capacity','number',$r['capacity']??'');
        }?>
        <div><input type="hidden" name="active" value="0"><label><input type="checkbox" name="active" value="1" <?=($old['active']??$r['active']??1)?'checked':''?>> Active</label></div>
        <div><button class="btn btn-primary">Save <?=$kind?></button> <a href="?">Back</a></div></div></form>
    <?php }else{?>
        <a class="btn btn-primary mb-4" href="?new=1">＋ Add <?=$kind?></a><div class="row g-3">
        <?php foreach($all as $r):?>
        <div class="col-md-6 col-lg-4"><section class="panel h-100">
        <div class="heading"><small><?=h($r[$users?'role':'category'])?></small><?=badge($r['active']?'Active':'Inactive')?></div>
        <h2><?=h($r[$users?'full_name':'name'])?></h2>
        <p><?=h($users?$r['email'].' · '.$r['department']:$r['location'].' · '.$r['capacity'].' people')?></p>
        <a href="?id=<?=$r[$key]?>">Edit <?=$kind?> →</a></section></div>
        <?php endforeach;?></div>
    <?php }
    page_end();
}
