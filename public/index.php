<?php
declare(strict_types=1);

use App\Controller\DefaultController;
use App\Controller\SpotController;
use App\Controller\TrickController;
use App\Routing;
use App\Controller\GroupController;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$routing = new Routing();

$routing->get('/', DefaultController::class, 'index');
$routing->get('/tricks', TrickController::class, 'index');
$routing->get('/tricks/{id}', TrickController::class, 'show');
$routing->get('/spotfinder', SpotController::class, 'index');
$routing->post('/spotfinder/add', SpotController::class, 'store');
$routing->get('/groups', GroupController::class, 'index');
$routing->post('/groups/message', GroupController::class, 'postMessage');

$routeFound = $routing->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI']
);

if (!$routeFound) {
    (new DefaultController())->notFound();
}