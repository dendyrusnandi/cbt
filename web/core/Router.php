<?php

class RouteDefinition
{
    public string $method;
    public string $uri;
    public $action;
    public ?string $middleware = null;
    public ?string $name = null;
    public string $regex;
    public array $params = [];

    public function __construct(string $method, string $uri, $action)
    {
        $this->method = strtoupper($method);
        $this->uri = '/' . trim($uri, '/');
        $this->action = $action;
        $this->compile();
    }

    private function compile(): void
    {
        $params = [];
        $pattern = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)(?::([a-zA-Z_][a-zA-Z0-9_]*))?\}/', function ($m) use (&$params) {
            $params[] = [
                'name' => $m[1],
                'field' => $m[2] ?? null,
            ];
            return '([^/]+)';
        }, $this->uri);

        $this->params = $params;
        $this->regex = '#^' . $pattern . '$#';
    }

    public function middleware(string $mw): self
    {
        $this->middleware = $mw;
        return $this;
    }

    public function name(string $name): self
    {
        $this->name = $name;
        Router::registerNamedRoute($name, $this->uri);
        return $this;
    }
}

class Router
{
    /** @var RouteDefinition[] */
    private static array $routes = [];
    private static array $namedRoutes = [];

    public static function registerNamedRoute(string $name, string $uri): void
    {
        self::$namedRoutes[$name] = $uri;
    }

    public static function getNamedRoute(string $name, array $params = []): string
    {
        $uri = self::$namedRoutes[$name] ?? '/';
        foreach ($params as $k => $v) {
            $uri = preg_replace('/\{' . preg_quote((string) $k, '/') . '(?::[^}]+)?\}/', (string) $v, $uri);
        }
        return url($uri);
    }

    public static function add(string $method, string $uri, $action): RouteDefinition
    {
        $route = new RouteDefinition($method, $uri, $action);
        self::$routes[] = $route;
        return $route;
    }

    public static function get(string $uri, $action): RouteDefinition
    {
        return self::add('GET', $uri, $action);
    }

    public static function post(string $uri, $action): RouteDefinition
    {
        return self::add('POST', $uri, $action);
    }

    public static function put(string $uri, $action): RouteDefinition
    {
        return self::add('PUT', $uri, $action);
    }

    public static function delete(string $uri, $action): RouteDefinition
    {
        return self::add('DELETE', $uri, $action);
    }

    public static function resource(string $prefix, string $controller, ?string $middleware = null): void
    {
        $prefix = '/' . trim($prefix, '/');
        $defs = [
            self::get($prefix, [$controller, 'index']),
            self::get($prefix . '/create', [$controller, 'create']),
            self::post($prefix, [$controller, 'store']),
            self::get($prefix . '/{id}', [$controller, 'show']),
            self::get($prefix . '/{id}/edit', [$controller, 'edit']),
            self::put($prefix . '/{id}', [$controller, 'update']),
            self::delete($prefix . '/{id}', [$controller, 'destroy']),
        ];
        if ($middleware) {
            foreach ($defs as $d) {
                $d->middleware($middleware);
            }
        }
    }

    public static function dispatch(Request $request): void
    {
        $method = $request->method();
        $path = $request->path();

        foreach (self::$routes as $route) {
            if ($route->method !== $method) {
                continue;
            }
            if (!preg_match($route->regex, $path, $matches)) {
                continue;
            }
            array_shift($matches);

            // Middleware check
            if ($route->middleware !== null) {
                $role = $_SESSION['role'] ?? null;
                if ($route->middleware === 'is_admin' && $role !== 1) {
                    redirect('/')->send();
                }
                if ($route->middleware === 'is_guru' && $role !== 2) {
                    redirect('/')->send();
                }
                if ($route->middleware === 'is_siswa' && $role !== 3) {
                    redirect('/')->send();
                }
            }

            [$controllerClass, $methodName] = $route->action;
            $controller = new $controllerClass();
            $refMethod = new ReflectionMethod($controller, $methodName);
            $callArgs = [];
            $paramIdx = 0;

            foreach ($refMethod->getParameters() as $refParam) {
                $type = $refParam->getType();
                $typeName = ($type instanceof ReflectionNamedType && !$type->isBuiltin()) ? $type->getName() : null;

                if ($typeName === Request::class) {
                    $callArgs[] = $request;
                    continue;
                }

                $rawVal = isset($matches[$paramIdx]) ? urldecode($matches[$paramIdx]) : null;
                $field = $route->params[$paramIdx]['field'] ?? null;
                $paramIdx++;

                if ($typeName !== null && is_subclass_of($typeName, Model::class)) {
                    $callArgs[] = $typeName::resolveBinding($rawVal, $field);
                } else {
                    $callArgs[] = $rawVal;
                }
            }

            $result = $refMethod->invokeArgs($controller, $callArgs);

            if ($result instanceof RedirectResponse || $result instanceof JsonResponse || $result instanceof DownloadResponse) {
                $result->send();
            } elseif (is_string($result)) {
                echo $result;
            }
            return;
        }

        abort(404);
    }
}
