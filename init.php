<?php

declare(strict_types=1);

spl_autoload_register(function ($class): void {
    $prefix = 'Arhitector\\Yandex\\';
    $baseDir = $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/vendor/arhitector-yandex/src/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Глобальный автозагрузчик Composer (нужен для Guzzle)
$composerAutoload = $_SERVER['DOCUMENT_ROOT'] . '/vendor/autoload.php';
if (file_exists($composerAutoload)) {
    require_once $composerAutoload;
}

// Подключаем сервис Яндекс.Диска
$serviceFile = $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/lib/YandexDiskService.php';
if (file_exists($serviceFile)) {
    require_once $serviceFile;
}