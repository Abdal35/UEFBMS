<?php require 'includes/app.php';
require_role(ROLES);
page_start('Reports');
stats();
echo '<h2 class="mb-3">Upcoming approved events</h2>';
filters(['Approved']);
cards(array_filter(get_bookings(list_filters()),'upcoming'));
page_end();
