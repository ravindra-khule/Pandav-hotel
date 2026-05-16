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
|	https://codeigniter.com/user_guide/general/routing.html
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
/*$route['app'] = 'app/login';
$route['app/(:any)'] = 'app/$1';
$route['(:any)/(:any)'] = 'index/$1/$2';
$route['(:any)'] = 'index/index/$1';
$route['default_controller'] =  'index';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;*/



$route['app'] = 'app/login';
$route['app/(:any)'] = 'app/$1';

$route['gourissa/(:any)'] = 'Gourissa/index/$1';
$route['gourissa'] = 'Gourissa/index';

$route['lehar-sa-resort/(:any)'] = 'Lehar_sa_resort/index/$1';
$route['lehar-sa-resort'] = 'Lehar_sa_resort/index';

$route['pandav-greens/(:any)'] = 'Pandav_greens/index/$1';
$route['pandav-greens'] = 'Pandav_greens/index';

$route['pandav-inn/(:any)'] = 'Pandav_inn/index/$1';
$route['pandav-inn'] = 'Pandav_inn/index';

$route['pandav-residency/(:any)'] = 'Pandav_residency/index/$1';
$route['pandav-residency'] = 'Pandav_residency/index';

$route['pandav-retreat/(:any)'] = 'Pandav_retreat/index/$1';
$route['pandav-retreat'] = 'Pandav_retreat/index';

$route['index/(:any)'] = 'index/$1';
$route['(:any)/(:any)'] = 'index/$1/$2';
$route['(:any)'] = 'index/$1';
$route['(:any)'] = 'index/index/$1';
$route['default_controller'] =  'index';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
