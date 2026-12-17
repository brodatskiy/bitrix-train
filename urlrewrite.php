<?php
$arUrlRewrite = [
    [
        'CONDITION' => '#^/services/#',
        'RULE' => '',
        'ID' => 'bitrix:catalog',
        'PATH' => '/services/index.php',
        'SORT' => 100,
    ],
    [
        'CONDITION' => '#^/products/#',
        'RULE' => '',
        'ID' => 'bitrix:catalog',
        'PATH' => '/products/index.php',
        'SORT' => 100,
    ],
    [
        'CONDITION' => '#^/disk/edit/?$#',
        'RULE' => '',
        'ID' => '',
        'PATH' => '/disk/edit/index.php',
        'SORT' => 99,
    ],
    [
        'CONDITION' => '#^/disk/(.*)#',
        'RULE' => 'path=$1',
        'ID' => '',
        'PATH' => '/disk/index.php',
    ],
];
