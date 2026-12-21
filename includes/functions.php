<?php
function get_facilities(bool $activeOnly=true){
    return sql('SELECT * FROM facilities'.($activeOnly?' WHERE active=1':'').' ORDER BY name')->fetchAll();
}
function get_users(){
    require_role(['Admin']);
    return sql('SELECT user_id,full_name,email,department,role,active FROM users ORDER BY full_name')->fetchAll();
}
const LABELS=['Submitted','Under Review','Awaiting Facility Approval','Approved','Rejected','Cancelled'];
function status_label($row){
    if(in_array($row['final_status'],['Cancelled','Rejected','Approved']))return $row['final_status'];
    return match($row['coordinator_status']){
        'Approved'=>'Awaiting Facility Approval','Under Review'=>'Under Review',default=>'Submitted'};
}
function list_filters(){
    $result=[];
    foreach(['status','date','facility_id','title','department','from','to'] as $key)$result[$key]=input($key,$_GET);
    return $result;
}
function get_bookings(array $filters=[]){
    require_login();
    if(owner_role())$filters['requester_id']=current_user()['user_id'];
    $where=['1=1'];$args=[];
    foreach(['date'=>'event_date=?','from'=>'event_date>=?','to'=>'event_date<=?','facility_id'=>'facility_id=?',
        'title'=>'LOCATE(?,title)>0','department'=>'LOCATE(?,department)>0','requester_id'=>'requester_id=?'] as $k=>$expr){
        if(($filters[$k]??'')==='')continue;
        $where[]=$expr;
        $args[]=$filters[$k];
    }
    $result=[];
    foreach(sql('SELECT * FROM vw_booking_details WHERE '.implode(' AND ',$where).' ORDER BY event_date,start_time,booking_id',$args) as $b){
        $b['status_label']=status_label($b);
        $status=$filters['status']??'';
        if($status===''||$status===$b['status_label']||$status===$b['final_status'])$result[]=$b;
    }
    return $result;
}
function get_booking($id,$lock=false){
    require_login();
    if($lock)sql('SELECT booking_id FROM bookings WHERE booking_id=? FOR UPDATE',[$id])->fetch();
    $b=sql('SELECT * FROM vw_booking_details WHERE booking_id=?',[$id])->fetch();
    allowed($b && (!owner_role() || $b['requester_id']===current_user()['user_id']));
    $b['status_label']=status_label($b);
    return $b;
}
function get_history($id){
    get_booking($id);
    return sql('SELECT h.*,u.full_name actor_name FROM approval_history h JOIN users u ON h.actor_id=u.user_id WHERE booking_id=? ORDER BY history_id',[$id])->fetchAll();
}
function record_change($id,$action,$old,$new,$note=''){
    sql('INSERT INTO approval_history(booking_id,actor_id,action,old_status,new_status,note) VALUES(?,?,?,?,?,?)',
        [$id,current_user()['user_id'],$action,$old,$new,$note]);
}
function whole($v){return filter_var($v,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>2147483647]]);}
function check_inputs($src){
    $d=input('event_date',$src);
    $s=input('start_time',$src);
    $e=input('end_time',$src);
    $n=input('expected_attendance',$src);
    $errors=[];
    if(!preg_match('/^[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/D',$d)||!checkdate((int)substr($d,5,2),(int)substr($d,8),(int)substr($d,0,4))||$d<date('Y-m-d'))
        $errors['event_date']='Enter a valid date from today onward.';
    foreach(['start_time'=>$s,'end_time'=>$e] as $key=>$time)
        if(!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/D',$time))$errors[$key]='Enter a valid time.';
    if($s>=$e)$errors['end_time']='End time must follow start time.';
    if(!whole($n))$errors['expected_attendance']='Enter a positive whole number.';
    return $errors;
}
// Both searches and writes use half-open intervals.
const OCCUPIED="SELECT 1 FROM bookings b JOIN events e USING(event_id)
 WHERE b.final_status IN ('Pending','Approved') AND e.event_date=? AND e.start_time<? AND e.end_time>?";
function has_conflict($facility,$date,$start,$end,$exclude=0){
    return (bool)sql(OCCUPIED.' AND b.facility_id=? AND b.booking_id<>? LIMIT 1',[$date,$end,$start,$facility,$exclude])->fetchColumn();
}
function find_available_facilities($date,$start,$end,$attendance){
    return sql('SELECT f.* FROM facilities f WHERE active=1 AND capacity>=? AND NOT EXISTS ('.OCCUPIED.' AND b.facility_id=f.facility_id) ORDER BY capacity',
        [$attendance,$date,$end,$start])->fetchAll();
}
function check_reservation($b,$id){
    $f=sql('SELECT * FROM facilities WHERE facility_id=? FOR UPDATE',[$b['facility_id']])->fetch();
    if(!$f||!$f['active'])invalid('Choose an active facility.','facility_id');
    if($b['expected_attendance']>$f['capacity'])invalid('Capacity is '.$f['capacity'].'. Choose a larger facility.','expected_attendance');
    if($b['event_date']<date('Y-m-d'))invalid('The event date has passed.','event_date');
    if(has_conflict($b['facility_id'],$b['event_date'],$b['start_time'],$b['end_time'],$id))
        invalid('This time overlaps an existing reservation.','start_time');
}
function pending_booking($id){
    $b=get_booking($id,true);
    allowed($b['final_status']==='Pending');
    if(input('revision')!=='' && (string)$b['revision']!==input('revision'))invalid('Request changed. Review it again.');
    return $b;
}
function required_fields($keys){
    $data=[];
    foreach(explode(' ',$keys) as $k){
        $v=input($k);
        if(!preg_match('/\S/u',$v))invalid('Complete the required field.',$k);
        $limit=match($k){'description'=>6000,'contact_phone'=>30,'email','contact_email'=>180,default=>150};
        if(strlen($v)>$limit)invalid('Please shorten this entry.',$k);
        $data[$k]=$v;
    }
    return $data;
}
function get_status_counts(){
    $counts=array_fill_keys(['Pending',...LABELS,'Upcoming'],0);
    foreach(get_bookings() as $b){
        $counts[$b['status_label']]++;
        if($b['final_status']==='Pending')$counts['Pending']++;
        if(upcoming($b))$counts['Upcoming']++;
    }
    return $counts;
}
function upcoming($b){
    return $b['final_status']==='Approved' && $b['event_date'].' '.$b['start_time']>=date('Y-m-d H:i:s');
}
function mark_under_review($id){
    require_role(['Coordinator']);
    db()->beginTransaction();
    $b=get_booking($id,true);
    if($b['status_label']==='Submitted'){
        sql("UPDATE bookings SET coordinator_status='Under Review',revision=revision+1 WHERE booking_id=?",[$id]);
        record_change($id,'Open for review','Submitted','Under Review');
    }
    db()->commit();
}
function decide($coordinator){
    require_role([$coordinator?'Coordinator':'Facility Manager']);
    $id=(int)input('booking_id');
    action('request.php?id='.$id,function()use($id,$coordinator){
        $b=pending_booking($id);
        allowed($b['status_label']===($coordinator?'Under Review':'Awaiting Facility Approval'));
        $note=input('note');
        $decision=input('decision');
        if(!in_array($decision,['approve','reject']))invalid('Choose a decision.');
        if(strlen($note)>6000)invalid('Shorten the note.','note');
        if($decision==='reject'&&!preg_match('/\S/u',$note))invalid('A rejection reason is required.','note');
        if($decision==='approve')check_reservation($b,$id);
        $column=$coordinator?'coordinator_status':'facility_status';
        $b[$column]=$decision==='approve'?'Approved':'Rejected';
        $b['final_status']=$coordinator && $decision==='approve'?'Pending':$b[$column];
        sql("UPDATE bookings SET $column=?,final_status=?,revision=revision+1 WHERE booking_id=?",[$b[$column],$b['final_status'],$id]);
        record_change($id,ucfirst($decision),$b['status_label'],status_label($b),$note);
        flash('Decision saved.');
        return 'request.php?id='.$id;
    });
}
