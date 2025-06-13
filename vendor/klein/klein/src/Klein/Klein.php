<?php
namespace Klein;

class Klein {
    protected $routes = [];
    protected $request;
    protected $response;
    
    public function __construct() {
        $this->request = new Request();
        $this->response = new Response();
    }
    
    public function respond($method, $route, $callback) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'route' => $route,
            'callback' => $callback
        ];
        return $this;
    }
    
    public function get($route, $callback) {
        return $this->respond('GET', $route, $callback);
    }
    
    public function post($route, $callback) {
        return $this->respond('POST', $route, $callback);
    }
    
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $this->matchRoute($route['route'], $uri)) {
                $params = $this->extractParams($route['route'], $uri);
                $this->request->params = $params;
                call_user_func($route['callback'], $this->request, $this->response);
                return;
            }
        }
        
        // 404 handling
        http_response_code(404);
        echo "404 Not Found";
    }
    
    private function matchRoute($pattern, $uri) {
        // Escape forward slashes first
        $escaped_pattern = str_replace('/', '\/', $pattern);
        // Replace parameter placeholders
        $regex_pattern = preg_replace('/:\w+/', '([^\/]+)', $escaped_pattern);
        $full_pattern = '#^' . $regex_pattern . '$#';
        return preg_match($full_pattern, $uri);
    }
    
    private function extractParams($pattern, $uri) {
        $params = [];
        $pattern_parts = explode('/', trim($pattern, '/'));
        $uri_parts = explode('/', trim($uri, '/'));
        
        for ($i = 0; $i < count($pattern_parts); $i++) {
            if (strpos($pattern_parts[$i], ':') === 0) {
                $key = substr($pattern_parts[$i], 1);
                $params[$key] = isset($uri_parts[$i]) ? $uri_parts[$i] : null;
            }
        }
        
        return $params;
    }
}
