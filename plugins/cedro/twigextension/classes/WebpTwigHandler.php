<?php

namespace Cedro\TwigExtension\Classes;

use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use SplFileInfo;
use Throwable;

/**
 * Класс, который обеспечивает бэкенд для кастомного Twig фильтра |webp
 */
class WebpTwigHandler
{
    /**
     * @var string имя storage папки
     */
    private string $storageDirName;

    /**
     * Конструктор класса
     *
     * @param string $storagePath полный путь к storage папке
     * @param int $outputQuality качество с которой будет сгенерирована новая WebP, значение в диапазоне 1-100
     */
    public function __construct(private string $storagePath, public int $outputQuality = 85)
    {
        $this->storageDirName = $this->getStorageDirName($this->storagePath);
    }

    /**
     * Возвращает предполагаемый путь к WebP версии файла (в той же директории, но имеет расширение .webp)
     *
     * @param string $originalFilePath полный путь к оригинальному файлу
     * @return string
     */
    private function constructExpectedWebpFullPath(string $originalFilePath): string
    {
        return $this->replaceExtensionToWebp($originalFilePath);
    }

    /**
     * Генерирует новое WebP изображение при помощи пакета Intervention Image
     * @url https://intervention.io/
     *
     * @param string $originalFilePath полный путь к файлу, который будет конвертирован в WebP
     * @param string $webpSavePath путь по которому будет сохранен новый WebP файл (сохранять в ту же директорию, что и
     * оригинал!)
     * @return string|null полный путь к новому WebP файлу или null в случае неудачи
     */
    private function generateWebp(string $originalFilePath, string $webpSavePath): ?string
    {
        try {
            $imageManager = new ImageManager(new Driver());
            $image = $imageManager->read($originalFilePath);
            $image->toWebp($this->outputQuality)->save($webpSavePath);
            return $webpSavePath;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Возвращает путь (path) из URI
     *
     * @param string $uri ссылка
     * @return string путь (path)
     */
    private function getPathFromUri(string $uri): string
    {
        $path = parse_url($uri, PHP_URL_PATH);
        return (is_string($path)) ? $path : '';
    }

    /**
     * Вычленяет имя Storage папки из её полного пути
     *
     * @param string $storagePath полный путь к Storage папке
     * @return string имя storage папки
     */
    private function getStorageDirName(string $storagePath): string
    {
        if ($storagePath === '') {
            return '';
        }

        $storagePath = trim($storagePath, '/');
        $pathParts = explode('/', $storagePath);
        return $pathParts[array_key_last($pathParts)];
    }

    /**
     * Возвращает полный путь к storage файлу на основании переданной ссылки, если он существует
     *
     * @param string $uri публичная ссылка на оригинальный файл
     * @return string путь к файлу, если файл не существует, то пустая строка
     */
    private function getStorageFileFullPath(string $uri): string
    {
        if (!$this->isStorageFile($uri)) {
            return '';
        }

        $filePath = $this->storageFileFullPathFromUri($uri);

        return file_exists($filePath) ? $filePath : '';
    }

    /**
     * Возвращает путь к WebP версии файла, если файл не существует (предполагается, что находится в том же каталоге,
     * но имеет расширение .webp, то производится попытка сгенерировать WebP изображение.
     *
     * @param string $originalFileUri публичная ссылка на оригинальный файл в storage папке
     * @return string|null путь к WebP версии или null, если путь некорректный, не получилось создать, и т.п.
     */
    public function getWebpPath(string $originalFileUri): ?string
    {
        if ($originalFileUri === '') {
            return null;
        }

        $originalFilePath = $this->getStorageFileFullPath($originalFileUri);

        if ($originalFilePath === '') {
            return null;
        }

        $expectedWebpFullPath = $this->constructExpectedWebpFullPath($originalFilePath);

        if (file_exists($expectedWebpFullPath)) {
            return $this->replaceExtensionToWebp($originalFileUri);
        }

        return $this->generateWebp($originalFilePath, $expectedWebpFullPath);
    }

    /**
     * Проверка, что ссылка передана на файл в storage папке
     *
     * @param string $originalFileUri публичная ссылка на оригинальный файл
     * @return bool
     */
    private function isStorageFile(string $originalFileUri): bool
    {
        $path = $this->getPathFromUri($originalFileUri);

        if ($path === '') {
            return false;
        }

        if (str_starts_with($path, "/{$this->storageDirName}")) {
            return true;
        }

        return false;
    }

    /**
     * Заменяет в переданному пути расширение файла на webp
     *
     * @param string $originalFilePath путь к файлу
     * @return string
     */
    function replaceExtensionToWebp(string $originalFilePath): string
    {
        $fileInfo = new SplFileInfo($originalFilePath);
        $extension = $fileInfo->getExtension();

        if ($extension === 'webp') {
            return $originalFilePath;
        }

        $path = $fileInfo->getPath();
        $fileName = $fileInfo->getBasename(".$extension");

        return "$path/$fileName.webp";
    }

    /**
     * Возвращает предполагаемый полный путь к файлу директории storage на основании переданной ссылки
     *
     * @param string $uri
     * @return string
     */
    private function storageFileFullPathFromUri(string $uri): string
    {
        $path = $this->getPathFromUri($uri);
        $path = str_replace("/{$this->storageDirName}", '', $path);
        return "{$this->storagePath}$path";
    }

    /**
     * Проверка на то, что WebP файл уже существует, если нет, то производится попытка его сгенерировать
     *
     * @param string $uri публичная ссылка на оригинальный файл
     * @return bool
     */
    public function tryWebp(string $uri): bool
    {
        $webpPath = $this->getWebpPath($uri);
        return (is_string($webpPath) && $webpPath !== '');
    }
}
