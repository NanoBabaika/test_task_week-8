<?php

declare(strict_types=1);

namespace Local\Services;

use Arhitector\Yandex\Disk;
use Exception;

class YandexDiskService
{
    private Disk $disk;

    public function __construct(string $token)
    {
        $this->disk = new Disk($token);
    }

    /**
     * Получить список файлов и папок в указанном пути.
     *
     * @param string $path Путь на диске (по умолчанию '/')
     * @return array
     */
    public function getList(string $path = '/'): array
    {
        try {
            $directory = $this->disk->getResource($path);

            if ($directory->has()) {
                return $directory->items->toArray();
            }

            return [];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Загрузить локальный файл в облако.
     *
     * @param string $localPath
     * @param string $remotePath
     * @return bool|array
     */
    public function uploadFile(string $localPath, string $remotePath)
    {
        try {
            $resource = $this->disk->getResource($remotePath);
            $resource->upload($localPath, true);
            return true;
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Переименовать или переместить файл/папку.
     *
     * @param string $oldPath
     * @param string $newPath
     * @return bool|array
     */
    public function renameFile(string $oldPath, string $newPath)
    {
        try {
            $resource = $this->disk->getResource($oldPath);
            $resource->move($newPath, true);
            return true;
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Удалить файл/папку навсегда (минуя корзину).
     *
     * @param string $path
     * @return bool|array
     */
    public function deleteFile(string $path)
    {
        try {
            $resource = $this->disk->getResource($path);
            $resource->delete(true);
            return true;
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
}