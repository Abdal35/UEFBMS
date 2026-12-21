<?php
define('ACTION',true);
require __DIR__.'/../includes/app.php';
require_role(OWNERS);
$id=(int)input('booking_id');
action('request.php?id='.$id,function()use($id){
    $b=pending_booking($id);
    sql("UPDATE bookings SET final_status='Cancelled', revision=revision+1 WHERE booking_id=?",[$id]);
    record_change($id,'Cancel',$b['status_label'],'Cancelled');
    flash('Request cancelled. The time is available again.');
    return 'request.php?id='.$id;
});
