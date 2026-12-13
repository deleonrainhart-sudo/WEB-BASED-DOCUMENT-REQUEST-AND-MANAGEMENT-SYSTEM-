<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Renders a PHP template from app/Views inside a layout.
 */
final class View
{
    /** Page title, set by a template and read by the layout (templates run in separate scopes). */
    private static string $title = '';

    public static function setTitle(string $title): void
    {
        self::$title = $title;
    }

    public static function title(): string
    {
        return self::$title;
    }

    /**
     * @param string      $template e.g. "resident/dashboard"
     * @param array       $data     variables made available to the template
     * @param string|null $layout   layout template, or null for none (print pages)
     */
    public static function render(string $template, array $data = [], ?string $layout = 'layouts/main'): void
    {
        $content = self::capture($template, $data);
        if ($layout === null) {
            echo $content;
            return;
        }
        $data['content'] = $content;
        echo self::capture($layout, $data);
    }

    /** Render a partial (used inside other templates). */
    public static function partial(string $template, array $data = []): void
    {
        echo self::capture('partials/' . $template, $data);
    }

    private static function capture(string $template, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require ROOT_PATH . '/app/Views/' . $template . '.php';
        return (string) ob_get_clean();
    }
}
