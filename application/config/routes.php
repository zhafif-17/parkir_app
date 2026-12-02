<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'auth';
$route['login'] = 'auth/index';
$route['logout'] = 'auth/logout';

$route['dashboard'] = 'dashboard/index';
$route['dashboard/chart_data'] = 'dashboard/chart_data';

$route['users'] = 'users/index';
$route['users/create'] = 'users/create';
$route['users/edit/(:num)'] = 'users/edit/$1';
$route['users/toggle_status/(:num)'] = 'users/toggle_status/$1';
$route['users/delete/(:num)'] = 'users/delete/$1';

$route['vehicle-types'] = 'vehicle_types/index';
$route['vehicle-types/create'] = 'vehicle_types/create';
$route['vehicle-types/edit/(:num)'] = 'vehicle_types/edit/$1';
$route['vehicle-types/toggle_status/(:num)'] = 'vehicle_types/toggle_status/$1';

$route['vehicle-in'] = 'vehicle_in/index';
$route['vehicle-in/store'] = 'vehicle_in/store';

$route['vehicle-out'] = 'vehicle_out/index';
$route['vehicle-out/search'] = 'vehicle_out/search';
$route['vehicle-out/process/(:num)'] = 'vehicle_out/process/$1';
$route['vehicle-out/pay/(:num)'] = 'vehicle_out/pay/$1';
$route['vehicle-out/receipt/(:num)'] = 'vehicle_out/receipt/$1';

$route['transactions'] = 'transactions/index';
$route['transactions/detail/(:num)'] = 'transactions/detail/$1';

$route['reports'] = 'reports/index';
$route['reports/export'] = 'reports/export';

$route['audit-log'] = 'audit_log/index';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
