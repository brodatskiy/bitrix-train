<?php

use Bitrix\Main\Routing\RoutingConfigurator;
use My\Content\Infrastructure\Controller\Web\Iblock;

return static function (RoutingConfigurator $routes)
{
    $routes->get('/content/iblock/{id}/', [Iblock::class, 'get'])
        ->where('id', '[0-9]+');

    $routes->get('/content/export/{type}/', [Iblock::class, 'export'])
        ->where('type', '[a-z0-9_-]+');
    $routes->get('/content/photo/resize/', [Iblock::class, 'resizePhoto']);
    $routes->get('/content/photo/', [Iblock::class, 'downloadPhoto']);
    $routes->get('/content/render/view/', [Iblock::class, 'renderView']);
    $routes->get('/content/render/component/{id}/', [Iblock::class, 'renderComponent']);
    $routes->get('/content/editor/{id}/', [Iblock::class, 'renderExtension']);
    $routes->get('/content/error/{id}/', [Iblock::class, 'error']);
    $routes->get('/content/autowire/{id}/', [Iblock::class, 'autowire']);
    $routes->get('/content/service/', [Iblock::class, 'service']);
};