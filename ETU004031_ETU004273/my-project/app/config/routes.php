<?php
ini_set("display_errors",1);
error_reporting(E_ALL);

use app\controllers\ApiExampleController;
use app\controllers\LivraisonController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

$router->group('', function(Router $router) use ($app) {
    
    // Page d'accueil
    $router->get('/', function() use ($app) {
        $app->render('welcome', ['message' => 'You are gonna do great things!']);
    });
    
    // Formulaire d'ajout de livraison
	$router->group('/livraison', function() use ($router) {
        $router->get('/form', [LivraisonController::class, 'form']);
        $router->post('/save', [LivraisonController::class, 'save']);
    });
    

    
}, [SecurityHeadersMiddleware::class]);