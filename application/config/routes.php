<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/

// Default controller
$route['default_controller'] = 'visitor';

// 404 override
$route['404_override'] = 'visitor/not_found';

// Translate URI dashes
$route['translate_uri_dashes'] = FALSE;

// ========================================
// VISITOR ROUTES
// ========================================
$route['visitor'] = 'visitor/index';
$route['visitor/choose/(:any)'] = 'visitor/choose/$1';
$route['visitor/waiting_summary'] = 'visitor/waiting_summary';
$route['visitor/print_ticket/(:any)'] = 'visitor/print_ticket/$1';
$route['visitor/not_found'] = 'visitor/not_found';
$route['visitor/test_system'] = 'visitor/test_system';
$route['visitor/override_jam_operasional'] = 'visitor/override_jam_operasional';
$route['visitor/reset_jam_operasional'] = 'visitor/reset_jam_operasional';

// ========================================
// LOKET ROUTES
// ========================================
$route['loket'] = 'loket/index';
$route['loket/counter/(:any)'] = 'loket/counter/$1';

// API Routes untuk Loket
$route['loket/call_next'] = 'loket/call_next';
$route['loket/repeat_call'] = 'loket/repeat_call';
$route['loket/complete'] = 'loket/complete';
$route['loket/get_queue_data'] = 'loket/get_queue_data';
$route['loket/list_waiting'] = 'loket/list_waiting';
$route['loket/list_all_called_tickets'] = 'loket/list_all_called_tickets';

// ========================================
// DISPLAY ROUTES
// ========================================
$route['display'] = 'display/index';
$route['display/screen/(:any)'] = 'display/screen/$1';

// ========================================
// API ROUTES
// ========================================
$route['api/antrian/create'] = 'api/antrian_create';
$route['api/antrian/status'] = 'api/antrian_status';

// ========================================
// SETTINGS ROUTES
// ========================================
$route['settings'] = 'settings/index';
$route['settings/update_jumlah_loket'] = 'settings/update_jumlah_loket';
$route['settings/update_video_url'] = 'settings/update_video_url';

$route['settings/get_settings'] = 'settings/get_settings';
$route['settings/reset_to_default'] = 'settings/reset_to_default';
$route['settings/test'] = 'settings/test';
$route['settings/clean_duplicates'] = 'settings/clean_duplicates';

// ========================================
// TEST ROUTES
// ========================================
$route['test'] = 'test/index';
$route['test/simple'] = 'test/test_simple';
$route['test/create_antrian'] = 'test/test_create_antrian';
$route['test/database'] = 'test/test_database';

// ========================================
// CATCH-ALL ROUTE (harus di akhir)
// ========================================
$route['(:any)'] = 'visitor/not_found';
