<?php

use CodeIgniter\Router\RouteCollection;
use Config\Services;

/**
 * @var RouteCollection $routes
 */
$routes = Services::routes();

/*
|--------------------------------------------------------------------------
| Homepage
|--------------------------------------------------------------------------
*/
$routes->get('/', 'Pages::index');

/*
|--------------------------------------------------------------------------
| Pages
|--------------------------------------------------------------------------
*/
$routes->get('portfolio', 'Pages::portfolio');
$routes->get('contact', 'Pages::contact');

/*
|--------------------------------------------------------------------------
| Services
|--------------------------------------------------------------------------
*/
$routes->get('services/residentialInteriors', 'Pages::residentialInteriors');
$routes->get('services/officeInteriors', 'Pages::officeInteriors');
$routes->get('services/commercialInterior', 'Pages::commercialInterior');
$routes->get('services/turnkeySolutions', 'Pages::turnkeySolutions');
$routes->get('about', 'Pages::about');


