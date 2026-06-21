<?php

/**
 * This is the central route handler of the application.
 * It uses FastRoute to map URLs to controller methods.
 * 
 * See the documentation for FastRoute for more information: https://github.com/nikic/FastRoute
 */

// CORS headers for localhost requests
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (preg_match('/^https?:\/\/(localhost|127\.0\.0\.1|::1)(:\d+)?$/', $origin)) {
    header('Access-Control-Allow-Origin: ' . $origin);
    // Specifies which HTTP methods are allowed when accessing the resource from the origin
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    // Specifies which HTTP headers can be used when making the actual request
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    // Allows cookies and authentication credentials to be sent with cross-origin requests
    header('Access-Control-Allow-Credentials: true');
    // Specifies how long (in seconds) the browser can cache the preflight response (24 hours)
    header('Access-Control-Max-Age: 86400');
}

// Handle preflight OPTIONS requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require __DIR__ . '/../vendor/autoload.php';

use FastRoute\RouteCollector;
use function FastRoute\simpleDispatcher;

/**
 * Define the routes for the application.
 */
$dispatcher = simpleDispatcher(function (RouteCollector $r) {
    // Auth routes
    $r->addRoute('POST', '/auth/login',    ['App\Controllers\AuthController', 'login']);
    $r->addRoute('POST', '/auth/register', ['App\Controllers\AuthController', 'register']);
    $r->addRoute('GET',  '/auth/me',       ['App\Controllers\AuthController', 'currentUser']);

    // Campaign routes — GET is public, POST/PUT/DELETE require admin
    $r->addRoute('GET',    '/campaigns',       ['App\Controllers\CampaignController', 'getAll']);
    $r->addRoute('GET',    '/campaigns/{id}',  ['App\Controllers\CampaignController', 'getById']);
    $r->addRoute('POST',   '/campaigns',       ['App\Controllers\CampaignController', 'create']);
    $r->addRoute('PUT',    '/campaigns/{id}',  ['App\Controllers\CampaignController', 'update']);
    $r->addRoute('DELETE', '/campaigns/{id}',  ['App\Controllers\CampaignController', 'delete']);

    // Donation routes — GET donations per campaign is public, POST is public, DELETE requires admin
    $r->addRoute('GET',    '/campaigns/{id}/donations', ['App\Controllers\DonationController', 'getByCampaign']);
    $r->addRoute('POST',   '/campaigns/{id}/donations', ['App\Controllers\DonationController', 'create']);
    $r->addRoute('GET',    '/donations',                ['App\Controllers\DonationController', 'getAll']);
    $r->addRoute('GET',    '/donations/my',             ['App\Controllers\DonationController', 'getMy']);
    $r->addRoute('DELETE', '/donations/{id}',           ['App\Controllers\DonationController', 'delete']);

    // Image upload route — upload a campaign image from the admin's computer
    $r->addRoute('POST',   '/images/upload',            ['App\Controllers\ImageController', 'upload']);
});


/**
 * Get the request method and URI from the server variables and invoke the dispatcher.
 */
$httpMethod = $_SERVER['REQUEST_METHOD'];
$uri = strtok($_SERVER['REQUEST_URI'], '?');
$routeInfo = $dispatcher->dispatch($httpMethod, $uri);

/**
 * Switch on the dispatcher result and call the appropriate controller method if found.
 */
switch ($routeInfo[0]) {
    // Handle not found routes
    case FastRoute\Dispatcher::NOT_FOUND:
        http_response_code(404);
        echo 'Not Found';
        break;
    // Handle routes that were invoked with the wrong HTTP method
    case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
        http_response_code(405);
        echo 'Method Not Allowed';
        break;
    // Handle found routes
    case FastRoute\Dispatcher::FOUND:
        $class = $routeInfo[1][0];
        $method = $routeInfo[1][1];
        $controller = new $class();
        $vars = $routeInfo[2];
        $controller->$method($vars);
        break;
}