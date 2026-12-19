<?php

declare(strict_types=1);

namespace App\Core;

use Throwable;

final class App
{
    public static function boot(): void
    {
        $configFile = BASE_DIR . '/config/config.php';
        /** @var array<string, mixed> $config */
        $config = require $configFile;
        Config::load($config);

        date_default_timezone_set((string) Config::get('app.timezone', 'UTC'));

        $debug = (bool) Config::get('app.debug', false);
        ini_set('display_errors', $debug ? '1' : '0');
        ini_set('log_errors', '1');
        $logDir = BASE_DIR . '/storage/logs';
        if (is_dir($logDir) && is_writable($logDir)) {
            ini_set('error_log', $logDir . '/app.log');
        }
        error_reporting(E_ALL);

        set_exception_handler(static function (Throwable $e): void {
            self::handleException($e);
        });

        Session::start();
    }

    public static function run(): void
    {
        $request = Request::capture();

        try {
            // CSRF protection for every state-changing request. API writes use a
            // bearer token instead, so they are exempt from the session token.
            if (!$request->isRead() && !str_starts_with($request->path(), '/api/v1/')) {
                $token = $request->post('_token');
                if (!is_string($token) || !Csrf::verify($token)) {
                    throw new HttpException(419, 'Your session token has expired. Please refresh the page and try again.');
                }
            }

            $router = new Router();
            $register = require BASE_DIR . '/routes/web.php';
            if (is_callable($register)) {
                $register($router);
            }

            $response = $router->dispatch($request);
        } catch (HttpException $e) {
            $response = self::errorResponse($request, $e->status(), $e->getMessage());
        } catch (Throwable $e) {
            self::logException($e);
            $response = self::errorResponse($request, 500, (bool) Config::get('app.debug', false) ? $e->getMessage() : 'An unexpected error occurred.');
        }

        $response->send();
    }

    private static function handleException(Throwable $e): void
    {
        self::logException($e);
        $debug = (bool) Config::get('app.debug', false);
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/html; charset=UTF-8');
        }
        echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Server Error</title></head><body><h1>Server Error</h1><p>'
            . ($debug ? htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') : 'An unexpected error occurred.')
            . '</p></body></html>';
    }

    private static function logException(Throwable $e): void
    {
        error_log(sprintf(
            "[%s] %s: %s in %s:%d\n%s\n",
            date('c'),
            get_class($e),
            $e->getMessage(),
            $e->getFile(),
            $e->getLine(),
            $e->getTraceAsString()
        ));
    }

    private static function errorResponse(Request $request, int $status, string $message): Response
    {
        $wantsJson = str_starts_with($request->path(), '/api/')
            || str_contains($request->header('Accept'), 'application/json');

        if ($wantsJson) {
            return Response::json(['error' => $message], $status);
        }

        $templates = [
            404 => 'public/errors/404',
            419 => 'public/errors/419',
        ];

        try {
            $body = View::render($templates[$status] ?? 'public/errors/500', [
                'status' => $status,
                'message' => $message,
                'pageTitle' => (string) $status,
            ]);
            return Response::html($body, $status);
        } catch (Throwable) {
            return Response::html('<!doctype html><html lang="en"><head><meta charset="utf-8"><title>' . $status . '</title></head><body><h1>' . $status . '</h1><p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p></body></html>', $status);
        }
    }
}
