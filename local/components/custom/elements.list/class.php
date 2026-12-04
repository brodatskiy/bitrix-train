<?php

use Bitrix\Iblock\Component\Tools;
use Bitrix\Iblock\IblockTable;
use Bitrix\Iblock\InheritedProperty\SectionValues;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

class MyComponent extends CBitrixComponent
{

    private array $iBlocks;

    public function onPrepareComponentParams($arParams)
    {
        $arParams['CACHE_TIME'] = (int)($arParams['CACHE_TIME'] ?? 3600);

        $arParams['IBLOCK_TYPE'] = trim($arParams['IBLOCK_TYPE'] ?? '');
        $arParams['IBLOCK_ID'] = trim($arParams['IBLOCK_ID'] ?? '');

        $this->prepareFilterParams($arParams);

        return $arParams;
    }

    public function executeComponent()
    {
        try {
            if ($this->startResultCache()) {
                $this->checkParams();

                $this->iBlocks = $this->getIBlocks();
                $this->initResult();
                $this->includeComponentTemplate();
            }
        } catch (\Exception $e) {
            ShowError($e->getMessage());
        }
    }

    private function initResult(): void
    {
        $this->getItems();
    }

    private function getItems()
    {
        //SELECT
        $arSelect = array(
            "ID",
            "IBLOCK_ID",
            "IBLOCK_SECTION_ID",
            "NAME",
            "ACTIVE_FROM",
            "TIMESTAMP_X",
            "DETAIL_PAGE_URL",
            "LIST_PAGE_URL",
            "DETAIL_TEXT",
            "DETAIL_TEXT_TYPE",
            "PREVIEW_TEXT",
            "PREVIEW_TEXT_TYPE",
            "PREVIEW_PICTURE",
        );

        //ORDER BY
        $arSort['ID'] = 'DESC';

        $this->arResult["ITEMS"] = [];
        $this->arResult["ELEMENTS"] = [];

        $rsElement = CIBlockElement::GetList($arSort, $this->getArFilter(), false, false, $arSelect);

        while ($row = $rsElement->Fetch()) {
            $id = (int)$row['ID'];
            $iblockId = (int)$row['IBLOCK_ID'];

            // Компонент должен группировать элементы в $arResult['ITEMS'] по ID инфоблоков, из которых они были получены
            $this->arResult["ITEMS"][$iblockId]["ELEMENTS"][$id] = $row;
            $this->arResult["ITEMS"][$iblockId]["IBLOCK_INFO"] = $this->iBlocks[$iblockId] ?? [];

            $this->arResult["ELEMENTS"][] = $id;
        }
    }

    private function getArFilter(): array
    {
        $arFilter = array(
            "IBLOCK_ID" => array_keys($this->iBlocks),
            "IBLOCK_LID" => SITE_ID,
            "ACTIVE" => "Y",
            "CHECK_PERMISSIONS" => $this->arParams['CHECK_PERMISSIONS'] ? "Y" : "N",
        );

        return array_merge(
            $this->arParams['FILTER'],
            $arFilter
        );
    }

    private function getIBlocks(): array
    {
        $arIBlocks = [];

        $arFilter = [
            '=ACTIVE' => 'Y',
        ];
        // Если ID инфоблока передан, компонент получает элементы только этого инфоблока(по сути, обычный news.list)
        if (!empty($this->arParams["IBLOCK_ID"])) {
            $arFilter['=ID'] = (int)$this->arParams["IBLOCK_ID"];
        } else {
            // Компонент должен уметь получать все злементы только по типу инфоблока(без ID конкретного инфоблока)
            $arFilter['=IBLOCK_TYPE_ID'] = $this->arParams["IBLOCK_TYPE"];
        }

        $rsIBlock = IblockTable::getList(['filter' => $arFilter]);

        while ($arIBlock = $rsIBlock->fetch()) {
            $iblockId = (int)$arIBlock['ID'];

            $arIBlocks[$iblockId] = [
                'ID' => $iblockId,
                'NAME' => $arIBlock['NAME'],
            ];
        }

        return $arIBlocks;
    }

    // (Дополнительно) Добавить проверку вводимых параметров и вывод ошибок через ShowError.
    private function checkParams(): void
    {
        if (empty($this->arParams['IBLOCK_TYPE'])) {
            throw new \Exception('Не указан тип инфоблока');
        }
    }

    // (Дополнительно) Добавить поддержку фильтрации по полям.
    private function prepareFilterParams(&$arParams): void
    {
        $arParams['FILTER_NAME'] = trim($arParams['FILTER_NAME'] ?? '');
        $arParams["FILTER_ACTIVE"] = ($arParams["FILTER_ACTIVE"] ?? '') === 'N' ? 'N' : 'Y';

        $arParams["FILTER"] = [
            '%NAME' => $arParams['FILTER_NAME'],
            '=ACTIVE'=>$arParams['FILTER_ACTIVE'],
        ];
    }
}