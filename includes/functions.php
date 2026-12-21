<?php
function get_facilities(bool $activeOnly=true){
    return sql('SELECT * FROM facilities'.($activeOnly?' WHERE active=1':'').' ORDER BY name')->fetchAll();
}
function get_users(){
    require_role(['Admin']);
    return sql('SELECT user_id,full_name,email,department,role,active FROM users ORDER BY full_name')->fetchAll();
}
