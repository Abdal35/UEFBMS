<?php require 'includes/app.php';
require_role(ROLES);
page_start('Dashboard');
stats();
echo '<h2 class="mb-3">'.(owner_role()?'My requests':'All requests').'</h2>';
filters();
cards(get_bookings(list_filters()));
page_end();
