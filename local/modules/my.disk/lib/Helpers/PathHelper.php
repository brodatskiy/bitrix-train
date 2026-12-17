<?php

namespace My\Disk\Helpers;

class PathHelper
{
    public const string APP_FULL_PATH_PREFIX = "disk:/Приложения/CRUD для я.диск/";
    public const string APP_PATH_PREFIX = "app:/";
    public static function normalizePath(string $path): string
    {
        if (str_starts_with($path, self::APP_PATH_PREFIX)) {
            $path = substr($path, 5);
        } elseif (str_starts_with($path, self::APP_FULL_PATH_PREFIX)) {
            $path = substr($path, strlen(self::APP_FULL_PATH_PREFIX));
        } elseif (str_starts_with($path, 'disk:/')) {
            throw new \InvalidArgumentException('Недопустимый путь');
        }

        return rtrim($path, '/');
    }

    public static function getParentPath(string $path): ?string
    {
        if ($path === '') {
            return null;
        }

        $parentPath = dirname($path);

        return $parentPath === '.' ? '' : $parentPath;
    }

    public static function addAppPrefixToPath(string $path): string
    {
        return self::APP_PATH_PREFIX . $path;
    }
}