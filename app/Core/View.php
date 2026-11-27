<?php

namespace App\Core;

class View
{
    private static array $sections = [];
    private static ?string $currentSection = null;
    private static ?string $layout = null;

    public static function render(string $view, array $data = [], ?string $layout = 'layouts/main'): string
    {
        $__viewPath = dirname(__DIR__) . '/Views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($__viewPath)) {
            throw new \RuntimeException("View file not found: {$__viewPath}");
        }

        $__prevSections = self::$sections;
        $__prevCurrent = self::$currentSection;
        $__prevLayout = self::$layout;
        $__obLevel = ob_get_level();

        self::$sections = [];
        self::$currentSection = null;
        self::$layout = $layout;

        try {
            extract($data, EXTR_SKIP);

            ob_start();
            require $__viewPath;
            $content = ob_get_clean();

            if (self::$layout !== null) {
                $__layoutPath = dirname(__DIR__) . '/Views/' . str_replace('.', '/', self::$layout) . '.php';
                if (file_exists($__layoutPath)) {
                    ob_start();
                    require $__layoutPath;
                    return (string)ob_get_clean();
                }
            }

            return (string)$content;
        } catch (\Throwable $e) {
            while (ob_get_level() > $__obLevel) {
                ob_end_clean();
            }
            throw $e;
        } finally {
            self::$sections = $__prevSections;
            self::$currentSection = $__prevCurrent;
            self::$layout = $__prevLayout;
        }
    }

    public static function setLayout(?string $layout): void
    {
        self::$layout = $layout;
    }

    public static function startSection(string $name): void
    {
        if (self::$currentSection !== null) {
            throw new \RuntimeException('Nested sections are not supported.');
        }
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
