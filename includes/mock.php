<?php
// Standalone contract fixtures for offline interface development only.
if(PHP_SAPI!=='cli')exit;
function current_user(){return ['user_id'=>1,'full_name'=>'Demo Student','email'=>'student@campus.test','role'=>'Student','department'=>'Engineering','active'=>1];}
function require_login(){}
function require_role(array $roles){if(!in_array(current_user()['role'],$roles))throw new RuntimeException('Role denied');}
function csrf_field(){}
function flash(){return '';}
function get_users(){return [current_user()];}
function get_facilities(bool $activeOnly=true){return [['facility_id'=>2,'name'=>'Seminar Hall A','location'=>'Block A','capacity'=>150,'active'=>1]];}
function find_available_facilities($date,$start,$end,$attendance){return $attendance<=150?get_facilities():[];}
function get_booking($id){return ['booking_id'=>$id,'event_id'=>1,'requester_id'=>1,'request_code'=>'EVT-0001','title'=>'Design seminar','category'=>'Seminar','department'=>'Engineering','event_date'=>date('Y-m-d'),'start_time'=>'09:00','end_time'=>'11:00','facility_id'=>2,'facility_name'=>'Seminar Hall A','location'=>'Block A','capacity'=>150,'active'=>1,'requester_name'=>'Demo Student','description'=>'Design review','contact_name'=>'Demo Student','contact_phone'=>'03001234567','contact_email'=>'student@campus.test','expected_attendance'=>100,'status_label'=>'Submitted','final_status'=>'Pending','coordinator_status'=>'Pending','facility_status'=>'Pending','revision'=>1,'created_at'=>date('Y-m-d H:i:s')];}
function get_bookings(array $filters=[]){return [get_booking(1)];}
function get_history($id){return [['actor_name'=>'Demo Student','action'=>'Submit','old_status'=>null,'new_status'=>'Submitted','note'=>'','action_time'=>date('Y-m-d H:i:s')]];}
function get_status_counts(){return ['Submitted'=>1];}
