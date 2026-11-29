
<?php

class Router
{
    private array $routes = [];

    public function get(string $uri, callable $callback): void
    {
        $this->addRoute('GET', $uri, $callback);
    }

    public function post(string $uri, callable $callback): void
    {
        $this->addRoute('POST', $uri, $callback);
    }

    private function addRoute(
        string $method,
        string $uri,
        callable $callback
    ): void {
        $uri = $this->normalizeUri($uri);

        $this->routes[$method][$uri] = $callback;
    }

    public function dispatch(string $uri, string $method): void
    {
        $uri = parse_url($uri, PHP_URL_PATH) ?? '/';

        // Remove the AIS folder prefix
        if (str_starts_with($uri, '/AIS')) {
            $uri = substr($uri, 4);
        }

        // Treat index.php as the home route
        if ($uri === '/index.php' || $uri === '') {
            $uri = '/';
        }

        $uri = $this->normalizeUri($uri);
        $method = strtoupper($method);

        if (isset($this->routes[$method][$uri])) {
            call_user_func($this->routes[$method][$uri]);
            return;
        }

        http_response_code(404);
        echo "404 - Page Not Found";
    }

    private function normalizeUri(string $uri): string
    {
        $uri = '/' . trim($uri, '/');

        return $uri === '/' ? '/' : $uri;
    }
}
