<?php

declare(strict_types=1);


error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('log_errors', '1');


require_once __DIR__ . '/autoload.php';

use App\Core\Database;
use App\Core\Router;
use App\Core\Session;

$config = require __DIR__ . '/config.php';

date_default_timezone_set($config['app']['timezone']);


Session::start($config['session']);


Database::getInstance($config['db']);

$router = new Router();

$router->get('/',                         'HomeController', 'index');
$router->get('/zvierata',                 'HomeController', 'animals');
$router->get('/zviera/:id',               'HomeController', 'animalDetail');
$router->get('/zviera/:id/adopcia',       'HomeController', 'adoptionForm');
$router->post('/zviera/:id/adopcia',      'HomeController', 'adoptionSubmit');
$router->get('/novinky',                  'HomeController', 'news');
$router->get('/novinky/:slug',            'HomeController', 'newsDetail');
$router->get('/kontakt',                  'HomeController', 'contact');
$router->post('/kontakt',                 'HomeController', 'contactSubmit');

$router->get('/admin/login',              'AdminController', 'loginForm');
$router->post('/admin/login',             'AdminController', 'loginSubmit');
$router->get('/admin/logout',             'AdminController', 'logout');

$router->get('/admin',                    'AdminController', 'dashboard',       true);

$router->get('/admin/zvierata',           'AnimalController', 'index',          true);
$router->get('/admin/zvierata/pridat',    'AnimalController', 'create',         true);
$router->post('/admin/zvierata/pridat',   'AnimalController', 'store',          true);
$router->get('/admin/zvierata/:id/edit',  'AnimalController', 'edit',           true);
$router->post('/admin/zvierata/:id/edit', 'AnimalController', 'update',         true);
$router->post('/admin/zvierata/:id/delete', 'AnimalController', 'delete',       true);

$router->get('/admin/adopcie',            'AdoptionController', 'index',        true);
$router->get('/admin/adopcie/:id',        'AdoptionController', 'show',         true);
$router->post('/admin/adopcie/:id/status','AdoptionController', 'updateStatus', true);
$router->post('/admin/adopcie/:id/delete','AdoptionController', 'delete',       true);

$router->get('/admin/novinky',            'PostController', 'index',            true);
$router->get('/admin/novinky/pridat',     'PostController', 'create',           true);
$router->post('/admin/novinky/pridat',    'PostController', 'store',            true);
$router->get('/admin/novinky/:id/edit',   'PostController', 'edit',             true);
$router->post('/admin/novinky/:id/edit',  'PostController', 'update',           true);
$router->post('/admin/novinky/:id/delete','PostController', 'delete',           true);

$uri    = $_SERVER['REQUEST_URI'];
$base   = '/PROJEKT_PHP';
if (str_starts_with($uri, $base)) {
    $uri = substr($uri, strlen($base));
}
$uri = $uri ?: '/';

$router->dispatch($_SERVER['REQUEST_METHOD'], $uri);