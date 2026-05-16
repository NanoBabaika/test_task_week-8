<?php

declare(strict_types=1);

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/vendor/autoload.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/lib/YandexDiskService.php';

use Local\Services\YandexDiskService;

$token = 'ТУТ_ДОЛЖЕН_БЫТЬ_ТОКЕН_ДОСТУПА';
$service = new YandexDiskService($token);
$message = '';

// ---------обработчик загрузки файла (Create) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['yandex_file'])) {
    $file = $_FILES['yandex_file'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        $uploadResult = $service->uploadFile($file['tmp_name'], '/' . $file['name']);
        if ($uploadResult === true) {
            $message = "<div style='color: green; padding: 10px; background: #e2f0d9; margin-bottom: 20px;'>"
                . "<b>Успех!</b> Файл '{$file['name']}' успешно загружен через SDK.</div>";
        } else {
            $message = "<div style='color: red; padding: 10px; background: #fce4d6; margin-bottom: 20px;'>"
                . "<b>Ошибка загрузки:</b> " . ($uploadResult['error'] ?? 'Ошибка') . "</div>";
        }
    }
}

// ---------- обработчик удаления (Delete) ----------
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['path'])) {
    $deleteResult = $service->deleteFile($_GET['path']);
    if ($deleteResult === true) {
        LocalRedirect('yandex_manager.php');
    } else {
        $message = "<div style='color: red; padding: 10px; background: #fce4d6; margin-bottom: 20px;'>"
            . "<b>Ошибка удаления:</b> " . ($deleteResult['error'] ?? 'Ошибка') . "</div>";
    }
}

// ---------- обработчик редактирования (Update) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'rename') {
    $oldPath = $_POST['old_path'];
    $newName = trim($_POST['new_name']);

    if ($newName !== '') {
        $renameResult = $service->renameFile($oldPath, '/' . $newName);
        if ($renameResult === true) {
            LocalRedirect('yandex_manager.php');
        } else {
            $message = "<div style='color: red; padding: 10px; background: #fce4d6; margin-bottom: 20px;'>"
                . "<b>Ошибка переименования:</b> " . ($renameResult['error'] ?? 'Ошибка') . "</div>";
        }
    }
}

// запрашиваем актуальный список объектов Resource
$items = $service->getList('/');
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление Яндекс.Диском (Официальное SDK)</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px; background: #f9f9f9;">

    <h2>📁 Мой Яндекс.Диск (arhitector/yandex SDK)</h2>

    <?= $message ?>

    <!-- Форма загрузки -->
    <div style="background: #fff; padding: 20px; border: 1px solid #ccc; width: 660px; margin-bottom: 20px; border-radius: 5px;">
        <h3>➕ Загрузить новый файл в облако</h3>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="file" name="yandex_file" required>
            <button type="submit" style="padding: 5px 15px; background: #4CAF50; color: white; border: none; cursor: pointer;">Загрузить</button>
        </form>
    </div>

    <!-- Таблица листинга -->
    <?php if (!empty($items) && !isset($items['error'])) : ?>
        <table border="1" cellpadding="10" style="border-collapse: collapse; width: 700px; background: #fff; border: 1px solid #ccc;">
            <tr style="background: #eee; font-weight: bold;">
                <td style="width: 40px; text-align: center;">Тип</td>
                <td>Название и Управление</td>
                <td style="width: 100px;">Размер</td>
                <td style="width: 80px; text-align: center;">Действие</td>
            </tr>

            <?php foreach ($items as $resource) : ?>
                <?php
                $icon = $resource->isDir() ? '📁' : '📄';
                $filePath = $resource->getPath();
                $fileName = $resource->name;

                if ($resource->isDir()) {
                    $size = '-';
                } else {
                    $size = round($resource->size / 1024, 2) . ' Кб';
                    if ($resource->size > 1024 * 1024) {
                        $size = round($resource->size / 1024 / 1024, 2) . ' Мб';
                    }
                }
                ?>
                <tr>
                    <td style="text-align: center; font-size: 18px;"><?= $icon ?></td>
                    <td>
                        <div style="margin-bottom: 5px;"><b><?= $fileName ?></b></div>

                        <form action="" method="POST" style="display: inline-block;">
                            <input type="hidden" name="action" value="rename">
                            <input type="hidden" name="old_path" value="<?= $filePath ?>">
                            <input type="text" name="new_name" placeholder="Новое имя" style="padding: 2px; font-size: 11px; width: 180px;" required>
                            <button type="submit" style="padding: 2px 5px; font-size: 11px; background: #2196F3; color: white; border: none; cursor: pointer;">Переименовать</button>
                        </form>
                    </td>
                    <td><?= $size ?></td>
                    <td style="text-align: center;">
                        <a href="yandex_manager.php?action=delete&path=<?= urlencode($filePath) ?>"
                           onclick="return confirm('Удалить этот объект?');"
                           style="color: red; text-decoration: none; font-weight: bold; font-size: 18px;">❌</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else : ?>
        <p>Диск пуст или произошла ошибка: <?= ($items['error'] ?? 'Нет доступа') ?></p>
    <?php endif; ?>

</body>
</html>