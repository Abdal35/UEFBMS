<?php
if(PHP_SAPI!=='cli')exit;
require __DIR__.'/../config/db.php';
require __DIR__.'/../includes/functions.php';
db()->beginTransaction();
try{
    $uid=sql("SELECT user_id FROM users WHERE role='Student' LIMIT 1")->fetchColumn();
    $fid=sql("SELECT facility_id FROM facilities WHERE name='Seminar Hall A' FOR UPDATE")->fetchColumn();
    if(!$fid||!$uid)throw new RuntimeException('Import fresh seed data.');
    foreach([[9,11,10,12,true],[9,11,11,12,false],[13,15,12,14,true],[9,10,10,11,false]] as $i=>[$a,$b,$c,$d,$expected]){
        $day=date('Y-m-d',strtotime('+'.(3650+$i).' days'));
        sql("INSERT INTO events(title,description,category,department,organizer_id,event_date,start_time,end_time,expected_attendance,contact_name,contact_phone,contact_email)
             VALUES('Test','Test','Test','Test',?,?,?,?,120,'Test','03000000000','test@campus.test')",[$uid,$day,"$a:00","$b:00"]);
        sql('INSERT INTO bookings(event_id,requester_id,facility_id) VALUES(?,?,?)',[db()->lastInsertId(),$uid,$fid]);
        if(has_conflict($fid,$day,"$c:00","$d:00")!==$expected)throw new RuntimeException("Failed row $i");
        echo "PASS $a-$b vs $c-$d\n";
    }
}finally{db()->rollBack();}
