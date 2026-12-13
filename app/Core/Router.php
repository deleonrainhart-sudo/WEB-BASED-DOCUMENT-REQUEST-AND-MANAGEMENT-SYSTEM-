<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Minimal router: maps "METHOD + path pattern" to a Controller method.
 *
 * Patterns may contain {id}; it matches digits and is passed to the controller as int.
 * $roles controls role-based access control (RBAC):
 *   null          -> public page
 *   ['*']         -> any logged-in user
 *   ['staff', ..] -> only those roles
 */
final class Router
{
    private array $routes = [];

    public function get(string $pattern, array $handler, ?array $roles = null): void
    {
        $this->add('GET', $pattern, $handler, $roles);
    }

    public function post(string $pattern, array $handler, ?array $roles = null): void
    {
        $this->add('POST', $pattern, $handler, $roles);
    }

    private function add(string $method, string $pattern, array $handler, ?array $roles): void
    {
        $regex = '#^' . preg_replace('#\{[a-z_]+\}#', '(\d+)', $pattern) . '$#';
        $this->routes[] = compact('method', 'regex', 'handler', 'roles');
    }

    /** Find the matching route, enforce CSRF + RBAC, then call the controller. */
    public function dispatch(string $method, string $uri): void
    {
        $path = '/' . trim(substr($uri, strlen(base_path())), '/');

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method || !preg_match($route['regex'], $path, $m)) {
                continue;
            }

            if ($method === 'POST' && empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
                Flash::add('error', 'The files you uploaded are too large. Please upload smaller files (2 MB each).');
                header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? url('/')));
                exit;
            }

            if ($method === 'POST' && !Csrf::verify($_POST['_token'] ?? null)) {
                http_response_code(419);
                View::render('errors/419');
                return;
            }

            if ($route['roles'] !== null) {
                if (!Auth::check()) {
                    Flash::add('info', 'Please log in to continue.');
                    redirect('login');
                }
                if ($route['roles'] !== ['*'] && !in_array(Auth::role(), $route['roles'], true)) {
                    http_response_code(403);
                    View::render('errors/403');
                    return;
                }
            }

            array_shift($m);
            $params = array_map(static fn(string $v) => ctype_digit($v) ? (int) $v : $v, $m);
            [$class, $action] = $route['handler'];
            (new $class())->$action(...$params);
            return;
        }

        http_response_code(404);
        View::render('errors/404');
    }
}
