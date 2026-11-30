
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
        // Get URL path only
        $uri = parse_url($uri, PHP_URL_PATH) ?? '/';

        // Strip project folder / public dir / front controller from the URL
        foreach (['/AIS/public/index.php', '/AIS/public', '/AIS/index.php', '/AIS', '/public/index.php', '/public'] as $prefix) {
            if ($uri === $prefix || str_starts_with($uri, $prefix . '/')) {
                $uri = substr($uri, strlen($prefix));
                break;
            }
        }

        // Treat index.php as home route
        if ($uri === '/index.php' || $uri === '') {
            $uri = '/';
        }

        // Normalize request
        $uri = $this->normalizeUri($uri);
        $method = strtoupper($method);

        // Check registered route
        if (isset($this->routes[$method][$uri])) {
            call_user_func($this->routes[$method][$uri]);
            return;
        }

        // Temporary diagnostic
        http_response_code(404);

        echo "<h2>Route Not Found</h2>";

        echo "<p>Requested Method: "
            . htmlspecialchars($method)
            . "</p>";

        echo "<p>Requested URI: "
            . htmlspecialchars($uri)
            . "</p>";

        echo "<h3>Registered Routes:</h3>";

        echo "<ul>";

        foreach ($this->routes as $routeMethod => $routes) {
            foreach ($routes as $routeUri => $callback) {
                echo "<li>"
                    . htmlspecialchars($routeMethod . ' ' . $routeUri)
                    . "</li>";
            }
        }

        echo "</ul>";
    }

    private function normalizeUri(string $uri): string
    {
        $uri = '/' . trim($uri, '/');

        return $uri === '/' ? '/' : $uri;
    }
}
