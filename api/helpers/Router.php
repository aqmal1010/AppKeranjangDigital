<?php

class Router
{
    private $method;
    private $path;
    private $routes;

    public function __construct($routes)
    {
        $this->routes = $routes;
        $this->method = $_SERVER['REQUEST_METHOD'];
        $this->path = $this->getPath();
    }

    private function getPath()
    {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $apiPos = strpos($path, '/api/');
        if ($apiPos !== false) {
            $path = substr($path, $apiPos + strlen('/api/'));
        } else {
            $path = str_replace('/api/', '', $path);
        }

        return trim($path, '/');
    }

    public function dispatch()
    {
        $input = $this->getInput();

        $routeKey = "{$this->method}:{$this->path}";
        if (isset($this->routes[$routeKey])) {
            return $this->execute($this->routes[$routeKey], [], $input);
        }

        foreach ($this->routes as $route => $target) {
            $pattern = $this->routeToPattern($route);
            if (preg_match($pattern, $routeKey, $matches)) {
                $params = $this->extractParams($route, $this->path);
                return $this->execute($target, $params, $input);
            }
        }


        http_response_code(404);
        echo json_encode([
            "status" => false,
            "message" => "Route tidak ditemukan"
        ]);
    }

    private function routeToPattern($route)
    {
        $parts = explode(':', $route, 2);
        if (count($parts) !== 2) {
            return "#^$route$#i";
        }
        $method = preg_quote($parts[0], '#');
        $routePath = $parts[1];

        $routeRegex = preg_replace('#\{[a-zA-Z0-9_]+\}#', '([^/]+)', $routePath);
        $routeRegex = str_replace('/', '\/', $routeRegex);

        return "#^{$method}:{$routeRegex}$#i";
    }

    private function extractParams($routePattern, $path)
    {
        preg_match_all('/\{([a-z_]*)\}/', $routePattern, $paramNames);
        $paramNames = $paramNames[1];

        $routeParts = explode('/', str_replace(':', '/', $routePattern));
        $pathParts = explode('/', "{$this->method}:{$path}");

        $params = [];
        foreach ($paramNames as $i => $name) {
            foreach ($routeParts as $j => $part) {
                if (strpos($part, '{' . $name . '}') !== false && isset($pathParts[$j])) {
                    $params[$name] = $pathParts[$j];
                    break;
                }
            }
        }

        return $params;
    }

    private function getInput()
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        if (strpos($contentType, 'application/json') !== false) {
            return json_decode(file_get_contents('php://input'), true) ?? [];
        }

        if ($this->method === 'GET') {
            return $_GET;
        }

        return $_POST ?? [];
    }

    private function execute($target, $params, $input)
    {
        [$controller, $method] = explode('@', $target);

        require_once "./controllers/{$controller}.php";

        $controllerClass = new $controller();
        $args = array_values($params);
        if (in_array($this->method, ['POST', 'PUT'])) {
            $args[] = $input;
        }

        ob_start();
        $result = call_user_func_array([$controllerClass, $method], $args);
        $buffer = ob_get_clean();

        $combined = '';
        if (!empty($buffer)) $combined .= $buffer;
        if (!empty($result)) $combined .= $result;

        if (!headers_sent()) header('Content-Type: application/json');

        $decoded = json_decode($combined, true);
        if (json_last_error() === JSON_ERROR_NONE && $decoded !== null) {
            echo $combined;
        } else {
            $debug = $combined;
            if (strlen($debug) > 4000) $debug = substr($debug, 0, 4000) . '...';
            echo json_encode([
                'status' => false,
                'message' => 'Server returned non-JSON response',
                'debug' => $debug
            ]);
        }
    }
}