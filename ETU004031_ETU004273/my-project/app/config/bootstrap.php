<?php
ini_set("display_errors",1);
error_reporting(E_ALL);

use Flight;

$ds = DIRECTORY_SEPARATOR;
require(__DIR__ . $ds . '..' . $ds . '..' . $ds . 'vendor' . $ds . 'autoload.php');
if(file_exists(__DIR__. $ds . 'config.php') === false) {
	Flight::halt(500, 'Config file not found. Please create a config.php file in the app/config directory to get started.');
}

$app = Flight::app();

$config = require('config.php');


Flight::register('db', 'PDO', [
    'mysql:host=' . $config['database']['host'] .
    ';dbname=' . $config['database']['dbname'] .
    ';charset=utf8',
    $config['database']['user'],
    $config['database']['password']
], function ($db) {
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
});

require('services.php');

$router = $app->router();

require('routes.php');

$app->start();
