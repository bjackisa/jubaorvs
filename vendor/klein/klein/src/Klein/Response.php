<?php
namespace Klein;

class Response {
    public function header($key, $value) {
        header("$key: $value");
        return $this;
    }
    
    public function status($code) {
        http_response_code($code);
        return $this;
    }
    
    public function redirect($url) {
        header("Location: $url");
        exit;
    }
    
    public function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        return $this;
    }
}
