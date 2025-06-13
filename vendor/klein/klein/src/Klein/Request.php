<?php
namespace Klein;

class Request {
    public $params = [];
    
    public function param($key, $default = null) {
        return isset($this->params[$key]) ? $this->params[$key] : $default;
    }
    
    public function method() {
        return $_SERVER['REQUEST_METHOD'];
    }
    
    public function uri() {
        return $_SERVER['REQUEST_URI'];
    }
    
    public function post($key = null, $default = null) {
        if ($key === null) {
            return $_POST;
        }
        return isset($_POST[$key]) ? $_POST[$key] : $default;
    }
    
    public function get($key = null, $default = null) {
        if ($key === null) {
            return $_GET;
        }
        return isset($_GET[$key]) ? $_GET[$key] : $default;
    }
}
