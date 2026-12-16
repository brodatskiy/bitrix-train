<?php

use Bitrix\Main\Context;
use Bitrix\Main\Loader;
use My\Disk\Services\YandexDiskService;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

final class MyDiskComponent extends CBitrixComponent
{
    private YandexDiskService $service;
    private string $diskPath;

    public function onPrepareComponentParams($arParams)
    {
        return $arParams;
    }

    public function executeComponent()
    {
        if (!Loader::includeModule('my.disk')) {
            throw new \RuntimeException('Модуль my.disk не установлен');
        }

        $this->service = new YandexDiskService();

        $request = Context::getCurrent()->getRequest();

        $path = $request->getQuery('path');

        $this->diskPath = YandexDiskService::getDiskPath($path);

        if ($request->isPost()) {
            if (!check_bitrix_sessid()) {
                throw new \RuntimeException('Ошибка проверки сессии');
            }

            $action = $request->getPost('action');

            switch ($action) {
                case 'upload':
                    $this->uploadFile($request);
                    break;

                case 'delete':
                    $this->deleteFile($request);
                    break;
            }

            LocalRedirect($request->getRequestUri());
        }

        $this->arResult['FILES'] = $this->service->getFiles($this->diskPath);
        $this->arResult['CURRENT_PATH'] = $this->diskPath;
        $this->arResult['PARENT_PATH'] = YandexDiskService::getParentPath($this->diskPath);

        $this->includeComponentTemplate();
    }

    private function uploadFile($request): void
    {
        $file = $request->getFile('file');

        if (
            !$file ||
            $file['error'] !== UPLOAD_ERR_OK ||
            !is_uploaded_file($file['tmp_name'])
        ) {
            throw new \RuntimeException('Ошибка загрузки файла');
        }

        $fileName = basename(str_replace('\\', '/', $file['name']));

        if ($fileName === '' || $fileName === '.' || $fileName === '..') {
            throw new \InvalidArgumentException('Некорректное имя файла');
        }

        $remotePath = rtrim($this->diskPath, '/') . '/' . $fileName;

        $this->service->uploadFile(
            $file['tmp_name'],
            $remotePath
        );
    }
    private function deleteFile($request): void
    {
        $path = $request->getPost('path');

        if (!is_string($path)) {
            throw new \InvalidArgumentException('Некорректный путь');
        }

        $path = $this->getDiskPath($path);

        $this->service->deleteFile($path);
    }


}
