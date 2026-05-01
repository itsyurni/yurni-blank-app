<?php

require __DIR__ . '/../vendor/autoload.php';

use yurni\Application;
use App\Controllers\HomeController;

$app = new Application();

/**
 * Routes
 */
$app->get('/', [HomeController::class, 'index']);

$app->run();