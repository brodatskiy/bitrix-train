<?php

use Bitrix\Main\Context;
use Bitrix\Main\Loader;
use My\Disk\Helpers\PathHelper;
use My\Disk\Services\YandexDiskService;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

final class MyDiskEditComponent extends CBitrixComponent
{
    private YandexDiskService $service;

    private const string APP_PATH_PREFIX = 'app:/';
    private string $path;

    public function executeComponent(): void
    {
        if (!Loader::includeModule('my.disk')) {
            throw new \RuntimeException('Модуль my.disk не установлен');
        }

        $this->service = new YandexDiskService();

        $request = Context::getCurrent()->getRequest();
        $path = trim((string)$request->get('path'));
        $this->path = PathHelper::normalizePath($path);

        if ($request->isPost()) {
            if (!check_bitrix_sessid()) {
                throw new \RuntimeException('Ошибка проверки сессии');
            }

            $content = (string)$request->getPost('content');

            $this->service->updateFileContent(
                self::APP_PATH_PREFIX . $this->path,
                $content
            );

            LocalRedirect($request->getRequestUri());
        }

        $this->arResult['FILE_PATH'] = $this->path;
        $this->arResult['FILE_NAME'] = basename($this->path);
        $this->arResult['PARENT_PATH'] = PathHelper::getParentPath($this->path);

        $this->arResult['CONTENT'] = $this->service->getFileContent(
            self::APP_PATH_PREFIX . $this->path
        );

        $this->includeComponentTemplate();
    }
}