<?php

namespace My\Disk\Services;

use Arhitector\Yandex\Disk;
use Arhitector\Yandex\Disk\Resource\Closed;
use Bitrix\Main\Config\Configuration;

class YandexDiskService
{
    private Disk $disk;
    private const string PATH_PREFIX = "disk:/Приложения/CRUD для я.диск/";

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

    public static function getDiskPath($path): string
    {
        if (str_starts_with($path, 'app:/')){
            return $path;
        }

        if (str_starts_with($path, self::PATH_PREFIX) ){
            $path = substr($path, strlen(self::PATH_PREFIX));
        }

        return 'app:/' . $path;
    }

    public static function getParentPath($path): ?string
    {
        if ($path === 'app:/') {
            return null;
        }

        $parent = dirname(substr($path, 5));

        return $parent === '.' ? 'app:/' : 'app:/' . $parent;
    }
}
