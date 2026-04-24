<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/app/Core/bootstrap.php';

use App\Core\Router;
use App\Core\Request;

$router = new Router();
require BASE_PATH . '/config/routes.php';

$request = Request::capture();

try {
    $router->dispatch($request);
} catch (\Throwable $e) {
    if (env('APP_DEBUG') === 'true' || env('APP_DEBUG') === true) {
        http_response_code(500);
        echo '<pre style="padding:20px;font:14px monospace;background:#111;color:#eee;">';
        echo htmlspecialchars((string) $e);
        echo '</pre>';
    } else {
        http_response_code(500);
        require BASE_PATH . '/app/Views/errors/500.php';
    }
    error_log((string) $e);
}
