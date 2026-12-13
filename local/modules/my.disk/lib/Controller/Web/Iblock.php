<?php

namespace My\Disk\Controller\Web;

use Arhitector\Yandex\Disk;
use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Engine\ActionFilter\Authentication;
use Bitrix\Main\Engine\ActionFilter\HttpMethod;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Error;
use Bitrix\Main\Loader;

final class Iblock extends Controller
{
    protected function getDefaultPreFilters(): array
    {
        return [
            new Authentication(),
            new HttpMethod([HttpMethod::METHOD_GET]),
        ];
    }

    public function getAutoWiredParameters(): array
    {
        return [];
    }

    public function getAction(int $id = 0): ?array
    {
        if (!Loader::includeModule('iblock'))
        {
            $this->addError(new Error('Iblock module is not installed', 'IBLOCK_MODULE_NOT_INSTALLED'));

            return null;
        }


        $query =
            IblockTable::query()
                ->setSelect(['ID', 'NAME', 'IBLOCK_TYPE_ID'])
                ->setLimit(1)
        ;

        if ($id > 0)
        {
            $query->where('ID', $id);
        }

        $iblock = $query->fetch();
        if (!$iblock)
        {
            $this->addError(new Error('Iblock not found', 'IBLOCK_NOT_FOUND'));

            return null;
        }

        return $iblock;
    }

    public function diskAction(int $id = 0): ?array
    {
        $disk = new Disk('Token');

        return $disk->getFileInfo($id);
    }
}