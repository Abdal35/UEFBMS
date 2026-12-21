<?php
$mark=is_file(__DIR__.'/../assets/logo.png')?'assets/logo.png':'assets/mark.svg';
$logo='<img class="crest" src="'.$mark.'" alt="The Islamia University of Bahawalpur">UEFBMS';
function icon($name){
    $paths=[
        'request-form'=>'M12 4v16M4 12h16',
        'calendar'=>'M4 5h16v16H4z M4 10h16M8 3v4M16 3v4M8 14h1m3 0h1m3 0h1M8 17h1m3 0h1',
        'clock'=>'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0M12 6v6l4 2',
        'role'=>'M16 8a4 4 0 1 1-8 0 4 4 0 1 1 8 0M4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1',
        'mail'=>'M3 5h18v14H3zM3 6l9 7 9-7',
        'lock'=>'M5 10h14v11H5zM8 10V7a4 4 0 1 1 8 0v3M12 14v3',
        'eye'=>'M2 12Q12 -3 22 12Q12 27 2 12ZM15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0',
        'arrow'=>'M3 12h17m-6-6 6 6-6 6',
        'dashboard'=>'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
        'availability'=>'M17 10a7 7 0 1 1-14 0 7 7 0 1 1 14 0M15 15l6 6',
        'reports'=>'M4 20V4m0 16h17M9 16v-5m5 5V6m5 10V9',
        'admin-facilities'=>'M2 9l10-6 10 6H2ZM6 12v6m6-6v6m6-6v6M3 21h18',
        'admin-users'=>'M12 8a4 4 0 1 1-8 0 4 4 0 1 1 8 0M2 20q0-6 6-6t6 6m2-15q6 3 0 7m1 3q5 0 5 5',
        'check'=>'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0M7 12l3 3 7-7',
        'exit'=>'M10 4H4v16h6M9 12h12m-4-4 4 4-4 4',
        'menu'=>'M3 6h18M3 12h18M3 18h18',
        'queue'=>'M4 4h16v17H4zM8 9h8m-8 4h8m-8 4h5'
    ];
    return '<svg class="ico" aria-hidden="true" viewBox="0 0 24 24"><path d="'.($paths[$name]??$paths['queue']).'"/></svg>';
}
function page_start($title){
    global $logo,$old,$mark;
    $old=$_SESSION['old']??[];
    $error=$_SESSION['error']??'';
    unset($_SESSION['old'],$_SESSION['error']);
    $u=current_user();
    ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="<?=$mark?>"><title><?=h($title)?> | UEFBMS</title><link rel="stylesheet" href="assets/bootstrap.min.css"><link rel="stylesheet" href="assets/style.css?v=compact1"><script defer src="assets/app.js?v=compact1"></script></head><body class="<?=$u?'workspace':'visitor'?>">
<?php if($u):
    $sections=['Workspace'=>['dashboard'=>'Dashboard','availability'=>'Availability','calendar'=>'Calendar']];
    if(owner_role())$sections['Workspace']['request-form']='New request';
    $tools=match($u['role']){
        'Coordinator'=>['coordinator-queue'=>'Review queue'],
        'Facility Manager'=>['manager-queue'=>'Facility queue'],
        'Admin'=>['admin-facilities'=>'Facilities','admin-users'=>'Users','reports'=>'Reports'],
        default=>[]
    };
    if($tools)$sections['Management']=$tools;
    $current=basename($_SERVER['SCRIPT_NAME'],'.php');
?>
<header class="mobile-bar"><button class="menu" type="button" aria-label="Open navigation" aria-controls="drawer" aria-expanded="false"><?=icon('menu')?></button><a class="brand" href="dashboard.php"><?=$logo?></a></header>
<dialog id="drawer" aria-label="Navigation"></dialog>
<aside class="sidebar">
<div class="side-head"><a class="brand" href="dashboard.php"><?=$logo?></a><button class="close-menu" aria-label="Close navigation" type="button">×</button></div>
<nav id="navigation" aria-label="Main navigation">
<?php foreach($sections as $group=>$links):?>
<div class="section-name"><?=$group?></div>
<?php foreach($links as $key=>$label):?>
<a <?=$current===$key?'class="current" aria-current="page"':''?> href="<?=$key?>.php"><?=icon($key)?><?=$label?></a>
<?php endforeach;endforeach;?>
</nav>
<div class="side-user">
<div class="identity"><?=icon('role')?><div><strong><?=h($u['full_name'])?></strong><small><?=h($u['role'])?></small></div></div>
<form action="actions/logout.php" method="post"><?php csrf_field();?><button class="logout"><?=icon('exit')?> Sign out</button></form>
</div></aside>
<main class="container py-4 py-md-5"><div class="heading"><div><div class="eyebrow"><?=h($u['role'])?> portal</div><h1><?=h($title)?></h1></div>
<?php if($current==='reports'):?><button type="button" id="print-report" class="btn btn-primary">Print report</button>
<?php elseif(owner_role() && $current!=='request-form'):?><a href="request-form.php" class="btn btn-primary">＋ New request</a><?php endif;?></div>
<?php else:?>
<header class="login-bar"><div class="container top">
<div class="brand"><?=$logo?></div>
<div class="today"><?=icon('calendar')?> <span><?=date('l, j F Y')?></span><i></i><?=icon('clock')?> <time id="pkt"><?=date('g:i A')?> PKT</time></div>
</div></header>
<main class="login container">
<section class="art">
<div class="intro"><div class="eyebrow">Campus portal</div>
<h1>University Event &amp;<br>Facility Booking</h1>
<p>Find available spaces, book facilities and track your event requests.</p></div>
<div class="scene"><img src="assets/campus.png" alt="" fetchpriority="high"></div>
</section>
<section class="entry"><div class="entry-inner">
<div class="ornament" aria-hidden="true">✦</div>
<h2>Welcome back</h2><p>Sign in to your university account.</p>
<?php endif;
    if($error)echo '<div role="alert" class="alert alert-danger">'.h($error).'</div>';
    if($msg=flash())echo '<div class="alert alert-success">'.h($msg).'</div>';
}
function page_end(){
    unset($_SESSION["fields"]);
    if(!current_user())echo '</div></section>';
    echo '</main><footer><div class="container"><span>UEFBMS &nbsp; · &nbsp; University Event &amp; Facility Booking System</span><span>Pakistan Standard Time (UTC+5)</span></div></footer></body></html>';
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
    foreach(get_status_counts() as $label=>$count)echo '<div>'.icon(match($label){'Approved'=>'check','Upcoming'=>'calendar','Pending','Awaiting Facility Approval'=>'clock','Under Review'=>'availability','Submitted'=>'arrow','Rejected','Cancelled'=>'exit',default=>'queue'}).'<span>'.h($label).'</span><b>'.(int)$count.'</b></div>';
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
