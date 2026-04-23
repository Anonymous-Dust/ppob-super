<?php
declare(strict_types=1);

namespace App\Core;

class View
{
    public static function render(string $template, array $data = []): string
    {
        $file = BASE_PATH . '/app/Views/' . str_replace('.', '/', $template) . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException("View not found: {$template}");
        }
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }

    public static function layout(string $layout, string $template, array $data = []): string
    {
        $data['_content'] = self::render($template, $data);
        return self::render('layouts.' . $layout, $data);
    }

    public static function send(string $layout, string $template, array $data = []): void
    {
        echo self::layout($layout, $template, $data);
    }

    public static function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
