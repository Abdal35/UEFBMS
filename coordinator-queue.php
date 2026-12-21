<?php require 'includes/app.php';
require_role(['Coordinator']);
page_start('Coordinator queue');
$states=['Submitted','Under Review'];
filters($states);
cards(array_filter(get_bookings(list_filters()),fn($b)=>in_array($b['status_label'],$states)));
page_end();
