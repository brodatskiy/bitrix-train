<?php

use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Loader;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    die();
}

final class MyContentIblockViewComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        $iblockId = (int)($this->arParams['IBLOCK_ID'] ?? 0);
        $this->arResult = [
            'IBLOCK' => null,
        ];

        if ($iblockId > 0 && Loader::includeModule('iblock'))
        {
            $this->arResult['IBLOCK'] = IblockTable::getRow([
                'select' => ['ID', 'NAME', 'IBLOCK_TYPE_ID'],
                'filter' => ['=ID' => $iblockId],
            ]);
        }

        $this->includeComponentTemplate();
    }
}
