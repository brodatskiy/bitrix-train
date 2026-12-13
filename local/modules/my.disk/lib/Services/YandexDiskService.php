<?php

namespace My\Disk\Services;

use Arhitector\Yandex\Disk;

class YandexDiskService
{
    private Disk $disk;

    public function __construct()
    {
        $apiToken = Configuration::getValue('yandex_disk')['access_token'];
        ddebug($apiToken);
        $this->disk = new Disk($apiToken);
    }

    public function getFiles(string $path = '/'): array
    {
        // Получение файлов и папок
    }

    public function uploadFile(
        string $localPath,
        string $diskPath
    ): bool {
        // Загрузка файла
    }

    public function deleteFile(string $path): bool
    {
        // Удаление файла
    }
}