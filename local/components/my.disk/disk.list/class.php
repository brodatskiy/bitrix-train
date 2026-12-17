<?php

use Bitrix\Main\Context;
use Bitrix\Main\Loader;
use My\Disk\Helpers\PathHelper;
use My\Disk\Services\YandexDiskService;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

final class MyDiskListComponent extends CBitrixComponent
{
    private YandexDiskService $service;
    private string $path;

    public function onPrepareComponentParams($arParams): array
    {
        return $arParams;
    }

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

            $action = $request->getPost('action');

            switch ($action) {
                case 'upload':
                    $this->uploadFile($this->validateUploadForm($request));
                    break;
                case 'delete':
                    $this->deleteFile($this->validateDeleteForm($request));
                    break;
                case 'create_dir':
                    $this->createDirectory($this->validateCreateDirectoryForm($request));
                    break;
            }

            LocalRedirect($request->getRequestUri());
        }
        $this->arResult['FILES'] = $this->service->getFiles(PathHelper::addAppPrefixToPath($this->path));
        $this->arResult['CURRENT_PATH'] = PathHelper::addAppPrefixToPath($this->path);
        $this->arResult['PARENT_PATH'] = PathHelper::getParentPath($this->path);

        $this->includeComponentTemplate();
    }

    private function uploadFile(array $formResult): void
    {
        $filePath = $this->joinPath($this->path, $formResult['file_name']);

        $this->service->uploadFile(
            $formResult['local_path'],
            PathHelper::addAppPrefixToPath($filePath)
        );
    }

    private function deleteFile(array $formResult): void
    {
        $this->service->deleteFile(PathHelper::addAppPrefixToPath($formResult['path']));
    }


    private function createDirectory(array $formResult): void
    {
        $remotePath = $this->path . $formResult['directory_name'];

        $this->service->createDirectory(PathHelper::addAppPrefixToPath($remotePath));
    }

    private function validateDeleteForm(\Bitrix\Main\HttpRequest $request): array
    {
        $result['path'] = trim((string)$request->getPost('path'));

        return $result;
    }

    private function validateCreateDirectoryForm(\Bitrix\Main\HttpRequest $request): array
    {
        $directoryName = trim((string)$request->getPost('directory_name'));

        if ($directoryName === '' || $directoryName === '.' || $directoryName === '..') {
            throw new \InvalidArgumentException('Некорректное имя директории');
        }

        if (str_contains($directoryName, '/')) {
            throw new \InvalidArgumentException('Имя директории не должно содержать разделители');
        }

        $result['directory_name'] = $directoryName;

        return $result;
    }

    private function validateUploadForm(\Bitrix\Main\HttpRequest $request): array
    {
        $file = $request->getFile('file');

        if (!$file || $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new \RuntimeException('Ошибка загрузки файла');
        }

        $fileName = basename(str_replace('\\', '/', $file['name']));

        if ($fileName === '' || $fileName === '.' || $fileName === '..') {
            throw new \InvalidArgumentException('Некорректное имя файла');
        }

        return [
            'file_name' => $fileName,
            'local_path' => $file['tmp_name'],
        ];
    }

    private function joinPath(string $path, string $name): string
    {
        return $path === '' ? $name : $path . '/' . $name;
    }
}
