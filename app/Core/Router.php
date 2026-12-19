<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<int, array{method: string, path: string, regex: string, handler: array{0: class-string, 1: string}, middleware: array<int, class-string>}> */
    private array $routes = [];

    /**
     * @param array{0: class-string, 1: string} $handler
     * @param array<int, class-string> $middleware
     */
    public function add(string $method, string $path, array $handler, array $middleware = []): void
    {
        $normalized = '/' . trim($path, '/');
        if ($normalized !== '/') {
            $normalized = rtrim($normalized, '/');
        }
        $regex = preg_replace_callback(
            '/\{([A-Za-z_][A-Za-z0-9_]*)\}/',
            static fn (array $m): string => '(?P<' . $m[1] . '>[^/]+)',
            $normalized
        );
        $regex = '#^' . $regex . '$#';

        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $normalized,
            'regex' => (string) $regex,
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    /**
     * @param array{0: class-string, 1: string} $handler
     * @param array<int, class-string> $middleware
     */
    public function get(string $path, array $handler, array $middleware = []): void
    {
        $this->add('GET', $path, $handler, $middleware);
    }

    /**
     * @param array{0: class-string, 1: string} $handler
     * @param array<int, class-string> $middleware
     */
    public function post(string $path, array $handler, array $middleware = []): void
    {
        $this->add('POST', $path, $handler, $middleware);
    }

    public function dispatch(Request $request): Response
    {
        $method = $request->method();
        $path = $request->path();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }

            $params = [];
            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $params[$key] = rawurldecode((string) $value);
                }
            }
            $request->setRouteParams($params);

            foreach ($route['middleware'] as $middlewareClass) {
                /** @var object $middleware */
                $middleware = new $middlewareClass();
                if (method_exists($middleware, 'handle')) {
                    $result = $middleware->handle($request);
                    if ($result instanceof Response) {
                        return $result;
                    }
                }
            }

            [$controllerClass, $action] = $route['handler'];
            /** @var object $controller */
            $controller = new $controllerClass();
            if (!method_exists($controller, $action)) {
                throw new HttpException(500, 'Controller action not found.');
            }

            // Pass the Request first, then named route parameters in order.
            $result = $controller->$action($request, ...array_values($params));
            if ($result instanceof Response) {
                return $result;
            }
            return Response::html((string) $result);
        }

        throw new HttpException(404, 'Page not found.');
    }
}
