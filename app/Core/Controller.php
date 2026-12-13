<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Base class for all controllers: small helpers for rendering,
 * redirecting and reading form input.
 */
abstract class Controller
{
    /** Render a view inside the main layout. */
    protected function view(string $template, array $data = []): void
    {
        View::render($template, $data);
    }

    protected function redirect(string $path): void
    {
        redirect($path);
    }

    /** Trimmed string from $_POST. */
    protected function post(string $key, string $default = ''): string
    {
        return trim((string) ($_POST[$key] ?? $default));
    }

    /** Trimmed string from $_GET. */
    protected function query(string $key, string $default = ''): string
    {
        return trim((string) ($_GET[$key] ?? $default));
    }

    /** Flash an error, keep the typed values, go back to a form. */
    protected function back(string $path, string $message): void
    {
        Flash::add('error', $message);
        Flash::old($_POST);
        redirect($path);
    }

    /** Show the 404 page. */
    protected function notFound(): void
    {
        http_response_code(404);
        View::render('errors/404');
    }

    /** Show the 403 page. */
    protected function forbidden(): void
    {
        http_response_code(403);
        View::render('errors/403');
    }
}
