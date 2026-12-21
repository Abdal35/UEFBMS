<?php
define('ACTION',true);
require __DIR__.'/../includes/app.php';
require_role(OWNERS);
$id=(int)input('booking_id');
action('request-form.php'.($id?'?id='.$id:''),function()use($id){
    $b=$id?pending_booking($id):null;
    $d=required_fields('title description category department event_date start_time end_time expected_attendance contact_name contact_phone contact_email');
    foreach(check_inputs($_POST) as $key=>$message)invalid($message,$key);
    if(!filter_var($d['contact_email'],FILTER_VALIDATE_EMAIL))invalid('Enter a valid contact email.','contact_email');
    if(!preg_match('/^\+?[0-9 ()-]+$/D',$d['contact_phone'])||!preg_match('/^[0-9]{7,15}$/D',preg_replace('/\D/','',$d['contact_phone'])))
        invalid('Enter a phone number with 7 to 15 digits.','contact_phone');
    $fid=whole(input('facility_id'));
    if(!$fid)invalid('Choose a facility.','facility_id');
    check_reservation($d+['facility_id'=>$fid],$id);
    $uid=current_user()['user_id'];
    // Column names come exclusively from the fixed list above.
    $assign=implode('=?,',array_keys($d)).'=?';
    if($id){
        sql("UPDATE events SET $assign WHERE event_id=?",[...array_values($d),$b['event_id']]);
        sql("UPDATE bookings SET facility_id=?,revision=revision+1,coordinator_status='Pending',facility_status='Pending' WHERE booking_id=?",[$fid,$id]);
    }else{
        sql("INSERT INTO events SET $assign,organizer_id=?",[...array_values($d),$uid]);
        $eid=db()->lastInsertId();
        sql('UPDATE events SET request_code=? WHERE event_id=?',['EVT-'.str_pad($eid,4,'0',STR_PAD_LEFT),$eid]);
        sql('INSERT INTO bookings(event_id,facility_id,requester_id) VALUES(?,?,?)',[$eid,$fid,$uid]);
        $id=db()->lastInsertId();
    }
    record_change($id,$b?'Resubmit':'Submit',$b['status_label']??null,'Submitted');
    flash('Request submitted.');
    return 'request.php?id='.$id;
});
