<?php

namespace My\Disk\Controller\Web;

use Arhitector\Yandex\Disk;
use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Engine\ActionFilter\Authentication;
use Bitrix\Main\Engine\ActionFilter\HttpMethod;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Error;
use Bitrix\Main\Loader;
use My\Disk\Services\YandexDiskService;

final class DiskController extends Controller
{
    protected function getDefaultPreFilters(): array
    {
        return [
            new Authentication(),
            new HttpMethod([HttpMethod::METHOD_GET, HttpMethod::METHOD_POST]),
        ];
    }

    public function getAutoWiredParameters(): array
    {
        return [];
    }

    public function indexAction()
    {
        return $this->renderComponent('my.disk:disk.crud', '', [

        ]);
    }
}