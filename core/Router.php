<?php
/**
 * Router Class
 * Handles URL routing to appropriate controllers and methods
 */

class Router
{
    private $controller = 'HomeController';
    private $method = 'index';
    private $params = [];
    
    public function __construct()
    {
        $this->parseUrl();
    }
    
    /**
     * Parse URL and set controller, method, and params
     */
    private function parseUrl()
    {
        if (isset($_GET['url'])) {
            // Explode the route by / and remove empty values.
            // Do not sanitize with FILTER_SANITIZE_URL here because it strips
            // spaces and special characters like & from category names.
            $rawUrl = trim((string) $_GET['url'], '/');
            $url = explode('/', $rawUrl);
            
            // First segment is controller
            if (!empty($url[0])) {
                $this->controller = ucwords($url[0]) . 'Controller';
            }
            
            // Second segment is method
            if (isset($url[1]) && !empty($url[1])) {
                $this->method = $this->normalizeMethodName($url[1]);
            }
            
            // Remove first two values from array (controller and method)
            $this->params = array_values(array_slice($url, 2));
        }
    }

    /**
     * Normalize URL method segment to PHP method name.
     * Example: forgot-password => forgotPassword
     */
    private function normalizeMethodName($rawMethod)
    {
        $normalized = str_replace(' ', '', ucwords(str_replace('-', ' ', $rawMethod)));
        return lcfirst($normalized);
    }
    
    /**
     * Load and instantiate controller, call method
     */
    public function dispatch()
    {
        $controllerPath = CONTROLLERS_PATH . '/' . $this->controller . '.php';
        
        if (file_exists($controllerPath)) {
            require_once $controllerPath;
            
            $controller = new $this->controller();
            
            // Check if method exists
            if (method_exists($controller, $this->method)) {
                // Call method with or without params
                if (!empty($this->params)) {
                    call_user_func_array([$controller, $this->method], $this->params);
                } else {
                    $controller->{$this->method}();
                }
            } else {
                die('Method ' . $this->method . ' not found in ' . $this->controller);
            }
        } else {
            die('Controller ' . $this->controller . ' not found.');
        }
    }
}
?>
