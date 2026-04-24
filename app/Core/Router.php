<?php
declare(strict_types=1);

namespace App\Core;

class Router
{
    /** @var array<int, array{method:string, path:string, handler:mixed, middleware:array<int,string>}> */
    private array $routes = [];
    /** @var array<int,string> */
    private array $groupMiddleware = [];
    private string $groupPrefix = '';

    public function get(string $path, mixed $handler, array $middleware = []): void
    {
        $this->add('GET', $path, $handler, $middleware);
    }

    public function post(string $path, mixed $handler, array $middleware = []): void
    {
        $this->add('POST', $path, $handler, $middleware);
    }

    public function group(array $options, callable $callback): void
    {
        $prevPrefix = $this->groupPrefix;
        $prevMw = $this->groupMiddleware;
        $this->groupPrefix .= $options['prefix'] ?? '';
        $this->groupMiddleware = array_merge($this->groupMiddleware, $options['middleware'] ?? []);
        $callback($this);
        $this->groupPrefix = $prevPrefix;
        $this->groupMiddleware = $prevMw;
    }

    private function add(string $method, string $path, mixed $handler, array $middleware): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => rtrim($this->groupPrefix . $path, '/') ?: '/',
            'handler' => $handler,
            'middleware' => array_merge($this->groupMiddleware, $middleware),
        ];
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $uri = rtrim($request->path(), '/') ?: '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            $pattern = $this->compile($route['path']);
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                foreach ($route['middleware'] as $mw) {
                    $this->runMiddleware($mw, $request);
                }
                // CSRF check for POST (skip for API routes)
                if ($method === 'POST' && !str_starts_with($route['path'], '/api/')) {
                    $token = $request->input('_csrf');
                    if (!csrf_verify($token)) {
                        http_response_code(419);
                        echo 'CSRF token mismatch';
                        return;
                    }
                }
                $this->call($route['handler'], $matches, $request);
                return;
            }
        }

        http_response_code(404);
        if (str_starts_with($uri, '/api/')) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Not found']);
            return;
        }
        require BASE_PATH . '/app/Views/errors/404.php';
    }

    private function compile(string $path): string
    {
        $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    private function runMiddleware(string $mw, Request $request): void
    {
        $class = 'App\\Middleware\\' . $mw;
        if (!class_exists($class)) {
            return;
        }
        (new $class())->handle($request);
    }

    private function call(mixed $handler, array $params, Request $request): void
    {
        if (is_array($handler) && count($handler) === 2) {
            [$controller, $method] = $handler;
            $instance = new $controller();
            $instance->$method($request, ...array_values($params));
            return;
        }
        if (is_callable($handler)) {
            $handler($request, ...array_values($params));
            return;
        }
        throw new \RuntimeException('Invalid route handler');
    }
}
