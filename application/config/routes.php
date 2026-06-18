<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth
$route['logout'] = 'auth/logout';

// dashboard
$route['default_controller'] = 'dashboard';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Categories
$route['categories'] = 'Categories/index';
$route['categories/create'] = 'Categories/create';
$route['categories/store'] = 'Categories/store';
$route['categories/edit/(:num)'] = 'Categories/edit/$1';
$route['categories/update/(:num)'] = 'Categories/update/$1';
$route['categories/delete/(:num)'] = 'Categories/delete/$1';

// Restaurants
$route['restaurants'] = 'Restaurants/index';
$route['restaurants/create'] = 'Restaurants/create';
$route['restaurants/store'] = 'Restaurants/store';
$route['restaurants/edit/(:num)'] = 'Restaurants/edit/$1';
$route['restaurants/update/(:num)'] = 'Restaurants/update/$1';
$route['restaurants/delete/(:num)'] = 'Restaurants/delete/$1';

// Foods
$route['foods'] = 'Foods/index';
$route['foods/create'] = 'Foods/create';
$route['foods/store'] = 'Foods/store';
$route['foods/edit/(:num)'] = 'Foods/edit/$1';
$route['foods/update/(:num)'] = 'Foods/update/$1';
$route['foods/delete/(:num)'] = 'Foods/delete/$1';

// Orders
$route['orders'] = 'Orders/index';
$route['orders/view/(:num)'] = 'Orders/view/$1';

// Users
$route['users'] = 'Users/index';
$route['users/create'] = 'Users/create';
$route['users/store'] = 'Users/store';
$route['users/edit/(:num)'] = 'Users/edit/$1';
$route['users/update/(:num)'] = 'Users/update/$1';
$route['users/delete/(:num)'] = 'Users/delete/$1';