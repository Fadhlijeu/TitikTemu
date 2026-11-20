<?php

namespace App\Core;

class View
{
    private static array $sections = [];
    private static ?string $currentSection = null;
    private static ?string $layout = null;

    public static function render(string $view, array $data = [], ?string $layout = 'layouts/main'): string
    {
        extract($data);

        $viewPath = dirname(__DIR__) . '/Views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewPath)) {
            throw new \RuntimeException("View file not found: {$viewPath}");
        }

        self::$layout = $layout;
        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        if (self::$layout !== null) {
            $layoutPath = dirname(__DIR__) . '/Views/' . str_replace('.', '/', self::$layout) . '.php';
            if (file_exists($layoutPath)) {
                ob_start();
                require $layoutPath;
                return ob_get_clean();
            }
        }

        return $content;
    }

    public static function setLayout(?string $layout): void
    {
        self::$layout = $layout;
    }

    public static function startSection(string $name): void
    {
        self::$currentSection = $name;
        ob_start();
    }

    public static function endSection(): void
    {
        if (self::$currentSection === null) {
            throw new \RuntimeException('No section started.');
        }
        self::$sections[self::$currentSection] = ob_get_clean();
        self::$currentSection = null;
    }

    public static function yieldSection(string $name, string $default = ''): string
    {
        return self::$sections[$name] ?? $default;
    }
}
