<?php
declare(strict_types=1);

/**
 * PHP Template Renderer
 */
class View
{
    public static function render(string $viewPath, array $data = [], ?string $layout = null): void
    {
        $viewFile = VIEWS_PATH . '/' . ltrim($viewPath, '/') . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(500);
            echo "View not found: {$viewPath}";
            return;
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout !== null) {
            $layoutFile = VIEWS_PATH . '/layouts/' . $layout . '.php';
            if (file_exists($layoutFile)) {
                require $layoutFile;
                return;
            }
        }

        echo $content;
    }
}
