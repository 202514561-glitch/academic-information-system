
<?php

class BaseController
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);

        $viewPath = BASE_PATH . '/resources/views/' . $view . '.php';
        $layoutPath = BASE_PATH . '/resources/views/layouts/main.php';

        if (!file_exists($viewPath)) {
            http_response_code(404);
            echo "View not found: " . htmlspecialchars($view);
            return;
        }

        // Capture the view content
        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        // Load the main layout
        require $layoutPath;
    }
}
