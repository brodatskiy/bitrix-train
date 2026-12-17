<?php

namespace My\Disk\Services;

use Arhitector\Yandex\Disk;
use Arhitector\Yandex\Disk\Resource\Closed;
use Bitrix\Main\Config\Configuration;

class YandexDiskService
{
    private Disk $disk;

    public function __construct()
    {
        $apiToken = Configuration::getValue('yandex_disk')['access_token'];
        $this->disk = new Disk($apiToken);
    }

    /**
     * @param string $path
     * @return Closed[]
     */
    public function getFiles(string $path = 'app:/'): array
    {
        $files = [];
        $limit = 100;
        $offset = 0;

        do {
            $resource = $this->disk->getResource($path, $limit, $offset);
            $items = $resource->items->toArray();

            $files = array_merge($files, $items);
            $offset += count($items);

        } while (count($items) === $limit);

        return $files;
    }

    public function deleteFile(string $path): bool
    {
        $resource = $this->disk->getResource($path);

        return (bool)$resource->delete();
    }

    public function uploadFile(string $localPath, string $remotePath): bool
    {
        $resource = $this->disk->getResource($remotePath);

        return (bool)$resource->upload($localPath, true);
    }

    public function createDirectory(string $path): bool
    {
        $resource = $this->disk->getResource($path);

        return (bool)$resource->create();
    }

    public function getFileContent(string $path): string
    {
        $resource = $this->disk->getResource($path);

        $stream = fopen('php://temp', 'w+b');

        if (!$stream) {
            throw new \RuntimeException('Не удалось создать временный поток');
        }

        try {
            $resource->download($stream);

            rewind($stream);

            $content = stream_get_contents($stream);

            if (!$content) {
                throw new \RuntimeException('Не удалось прочитать содержимое файла');
            }

            return $content;
        } finally {
            fclose($stream);
        }
    }

    public function updateFileContent(string $path, string $content): void
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'yandex_');

        if (!$tempFile) {
            throw new \RuntimeException('Не удалось создать временный файл');
        }

        try {
            $result = file_put_contents($tempFile, $content, LOCK_EX);

            if (!$result) {
                throw new \RuntimeException('Не удалось записать содержимое файла');
            }

            $resource = $this->disk->getResource($path);

            $uploaded = $resource->upload($tempFile, true);

            if (!$uploaded) {
                throw new \RuntimeException('Не удалось обновить файл на Яндекс.Диске');
            }
        } finally {
            if (file_exists($tempFile)) {
                unlink($tempFile);
            }
        }
    }
}
