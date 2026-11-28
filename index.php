<?php

$pathInfo = $_SERVER['PATH_INFO'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$route = match ("$method $pathInfo") {
    'GET /' => 'listagem-videos.php',
    'GET /novo-video', 'GET /editar-video' => 'formulario.php',
    'POST /novo-video' => 'novo-video.php',
    'POST /editar-video' => 'editar-video.php',
    'GET /remover-video' => 'remover-video.php',
    default => null,
};

if ($route === null) {
    http_response_code(404);
    require_once '404.php'; // or exit('Not Found');
    exit;
}

require_once $route;