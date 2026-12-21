<?php
define('ACTION',true);
require __DIR__.'/../includes/app.php';
require_role(['Admin']);
$id=(int)input('facility_id');
action('admin-facilities.php?'.($id?'id='.$id:'new=1'),function()use($id){
    $d=required_fields('name location capacity');
    if(!whole($d['capacity']))invalid('Capacity must be a positive whole number.','capacity');
    $values=[...array_values($d),(int)(input('active')==='1')];
    if($id){
        allowed(sql('SELECT facility_id FROM facilities WHERE facility_id=? FOR UPDATE',[$id])->fetch());
        sql('UPDATE facilities SET name=?,location=?,capacity=?,active=? WHERE facility_id=?',[...$values,$id]);
    }else sql('INSERT INTO facilities(name,location,capacity,active) VALUES(?,?,?,?)',$values);
    flash('Facility saved.');
    return 'admin-facilities.php';
});
