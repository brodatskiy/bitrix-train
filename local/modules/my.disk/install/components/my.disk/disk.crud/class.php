<?php

use My\Disk\Services\YandexDiskService;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

final class MyDiskComponent extends CBitrixComponent
{
    public function onPrepareComponentParams($arParams)
    {
        return $arParams;
    }

    public function executeComponent()
    {
        $service = new YandexDiskService();

        $this->arResult['FILES'] = $service->getFiles('app:/');

        $this->includeComponentTemplate();
    }
}