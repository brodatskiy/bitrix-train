<?php

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');

$APPLICATION->IncludeComponent(
    'my.disk:disk.edit',
    '',
    []
);

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php');