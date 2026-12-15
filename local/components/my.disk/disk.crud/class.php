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
        $this->diskPath = 'app:/' . $path;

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

        $this->includeComponentTemplate();
    }

    private function uploadFile($request): void
    {
        $file = $request->getFile('file');
//        dd($file);
//        if (
//            !$file ||
//            $file['error'] !== UPLOAD_ERR_OK ||
//            !is_uploaded_file($file['tmp_name'])
//        ) {
//            throw new \RuntimeException('Ошибка загрузки файла');
//        }

//        $fileName = basename(str_replace('\\', '/', $file['name']));

//        if ($fileName === '' || $fileName === '.' || $fileName === '..') {
//            throw new \InvalidArgumentException('Некорректное имя файла');
//        }

        $this->service->uploadFile(
            $file['tmp_name'],
            $this->diskPath . $file['name'],
        );
    }

    private function deleteFile($request): void
    {
        $path = $request->getPost('path');

//        if (
//            !is_string($path) ||
//            !str_starts_with($path, 'app:/') ||
//            in_array('..', explode('/', substr($path, 5)), true)
//        ) {
//            throw new \InvalidArgumentException('Некорректный путь');
//        }

        $this->service->deleteFile($path);
    }
}
