<?php
\Bitrix\Main\Loader::registerAutoLoadClasses(
    'my.disk',
    [
        'My\Services\YandexDiskService' => 'lib/Services/YandexDiskService.php',
    ]
);