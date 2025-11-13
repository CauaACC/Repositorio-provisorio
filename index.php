<?php

spl_autoload_register(function ($class_name) {
    include 'controller/' . $class_name . '.php';
});

spl_autoload_register(function ($class_name) {
    include 'model/' . $class_name . '.php';
});

$route = "";
if (isset($_GET['url'])) {
    $route = $_GET['url'];
}
if ($route !== "") {
    $routeParts = explode('/', $route);
    $className = ucfirst($routeParts[0]) . 'Controller';
    $methodName = isset($routeParts[1]) ? $routeParts[1] : 'index';
    if (class_exists($className) && method_exists($className, $methodName)) {
        $controller = new $className();
        $token = $controller->$methodName();
        if ($token) {
            $_SESSION['SESSION_ID'] = $token;
        } else {
            unset($_SESSION['SESSION_ID']);
        }
    }
} else {
    if (isset($_SESSION['SESSION_ID'])) {
        $className = 'MainController';
        $methodName = 'index';
    } else {
        $className = 'MainController';
        $methodName = 'login';
    }
    if (class_exists($className) && method_exists($className, $methodName)) {
        $controller = new $className();
        $token = $controller->$methodName();
    } else {
        http_response_code(404);
        echo "Página não encontrada";
    }


}
