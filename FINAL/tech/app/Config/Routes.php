<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('home', 'Home::index');

$routes->get('article/(:num)', 'Article::show/$1');

$routes->get('categories', 'Category::index');
$routes->get('category/(:num)', 'Category::show/$1');

$routes->get('search', 'Search::index');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::login');

$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::register');

$routes->get('logout', 'Auth::logout');
$routes->get('my-articles', 'MyArticles::index');

$routes->get('admin/articles/create', 'Admin::create');
$routes->post('admin/articles/store', 'Admin::store');

$routes->get('admin/articles/edit/(:num)', 'Admin::edit/$1');
$routes->post('admin/articles/update/(:num)', 'Admin::update/$1');

$routes->post('admin/articles/delete/(:num)', 'Admin::delete/$1');