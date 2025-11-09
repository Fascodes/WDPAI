<?php

require_once 'src/controllers/SecurityController.php';
require_once 'src/controllers/DashboardController.php';



    class Routing{


        // W TYM PLIKU COS TAM DODAC ZAPYTAC SIE SZYMONA O CO CHODZILO
        public static $routes = [
            'login' => [
                'controller' => "SecurityController",
                'action' => 'login'
            ],
            'register' => [
                'controller' => "SecurityController",
                'action' => 'register'
            ],
            'dashboard' => [
                'controller' => "DashboardController",
                'action' => 'dashboard'
            ]

        ];


        public static function run(string $path){
            switch($path) {
                case 'register':
                    $controller = Routing::$routes[$path]['controller'];
                    $action = Routing::$routes[$path]['action'];

                    $controllerObj = new $controller;
                    $controllerObj->$action();
                    break;
                case 'dashboard':
                    $controller = new Routing::$routes[$path]['controller'];
                    $action = Routing::$routes[$path]['action'];
                    $controller->$action();
                    break;
                case 'login':
                    $controller = new Routing::$routes[$path]['controller'];
                    $action = Routing::$routes[$path]['action'];
                    $controller->$action();
                    // $controller = new SecurityController();
                    // $controller->login();
                    break;
                default:
                    include 'public/views/404.html';
                    break;
            }
        }
    }