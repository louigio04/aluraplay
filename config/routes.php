<?php

declare(strict_types=1);

return [
    'GET|/' => Louigio04\aluraplay\Controller\VideoListController::class,
    'GET|/novo-video' => Louigio04\aluraplay\Controller\VideoFormController::class,
    'POST|/novo-video' => Louigio04\aluraplay\Controller\NewVideoController::class,
    'GET|/editar-video' => Louigio04\aluraplay\Controller\VideoFormController::class,
    'POST|/editar-video' => Louigio04\aluraplay\Controller\EditVideoController::class,
    'GET|/remover-video' => Louigio04\aluraplay\Controller\DeleteVideoController::class,
    'GET|/login' => Louigio04\aluraplay\Controller\LoginFormController::class,
    'POST|/login' => Louigio04\aluraplay\Controller\LoginController::class,
    'GET|/logout' => Louigio04\aluraplay\Controller\LogoutController::class,
    'GET|/videos-json' => Louigio04\aluraplay\Controller\JsonVideoListController::class,
    'POST|/videos' => Louigio04\aluraplay\Controller\NewJsonVideoController::class,
];