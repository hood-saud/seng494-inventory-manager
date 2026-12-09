<?php

require __DIR__.'/core/bootstrap.php';
$routes = [
    'login' => [AuthController::class, 'login', ['GET', 'POST'], 'guest'],
    'logout' => [AuthController::class, 'logout', ['POST'], 'user'],
];
foreach (['products' => ProductController::class, 'suppliers' => SupplierController::class] as $resource => $controller) {
    foreach (['index' => 'GET', 'create' => 'GET', 'store' => 'POST', 'edit' => 'GET', 'update' => 'POST', 'confirmDelete' => 'GET', 'delete' => 'POST'] as $action => $method) {
        $routes[$resource.'.'.$action] = [$controller, $action, [$method], $action === 'index' ? 'user' : 'admin'];
    }
}
$route = $_GET['route'] ?? 'products.index';
if (! is_string($route) || ! isset($routes[$route])) {
    fail(404, 'Page not found.');
}
[$class,$action,$methods,$access] = $routes[$route];
if (! in_array($_SERVER['REQUEST_METHOD'], $methods, true)) {
    header('Allow: '.implode(', ', $methods));
    fail(405, 'Method not allowed.');
}
if ($access === 'admin') {
    require_admin();
} elseif ($access === 'user') {
    require_login();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
}
try {
    foreach (['Product', 'Supplier', 'User'] as $model) {
        require __DIR__.'/models/'.$model.'.php';
    }
    foreach (['ProductController', 'SupplierController', 'AuthController'] as $controller) {
        require __DIR__.'/controllers/'.$controller.'.php';
    }
    (new $class(Database::connect()))->$action();
} catch (Throwable $exception) {
    error_log('Inventory MVC: '.$exception->getMessage());
    fail(500, 'The request could not be completed. Check the local setup or try again.');
}
