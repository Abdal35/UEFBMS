<?php require 'includes/app.php';
require_role(['Facility Manager']);
page_start('Facility queue');
filters(['Awaiting Facility Approval']);
cards(array_filter(get_bookings(list_filters()),fn($b)=>$b['status_label']==='Awaiting Facility Approval'));
page_end();
