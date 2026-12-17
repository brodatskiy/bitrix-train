<?php

use My\Disk\Helpers\PathHelper;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
?>

<h2>Файлы Яндекс.Диска</h2>

<p>
    Текущая директория:
    <?= $arResult['CURRENT_PATH'] ?>
</p>

<!--Кнопка вернуться на директорию выше-->
<?php if ($arResult['PARENT_PATH'] !== null): ?>
    <a href="?<?= http_build_query(['path' => $arResult['PARENT_PATH']]) ?>">Назад</a>
<?php endif; ?>

<!--Загрузка файла-->
<form method="post" enctype="multipart/form-data">
    <?= bitrix_sessid_post() ?>

    <input type="hidden" name="action" value="upload">
    <input type="file" name="file" required>

    <button type="submit">Загрузить файл</button>
</form>

<!-- Создание директории -->
<form method="post">
    <?= bitrix_sessid_post() ?>

    <input type="hidden" name="action" value="create_dir">

    <input
            type="text"
            name="directory_name"
            placeholder="Название директории"
            required
    >

    <button type="submit">Создать директорию</button>
</form>


<?php if (empty($arResult['FILES'])): ?>

    <p>Директория пуста.</p>

<?php else: ?>

    <ul>
        <?php foreach ($arResult['FILES'] as $file): ?>
            <li>
                <?php if ($file['type'] === 'dir'): ?>
                    <a href="?<?= http_build_query(['path' => PathHelper::normalizePath($file['path'])]) ?>">
                        📁<?= htmlspecialcharsbx($file['name']) ?>
                    </a>

                    <form method="post" style="display:inline">
                        <?= bitrix_sessid_post() ?>

                        <input type="hidden" name="action" value="delete">

                        <input
                                type="hidden"
                                name="path"
                                value="<?= PathHelper::normalizePath($file['path']) ?>"
                        >

                        <button type="submit">Удалить</button>
                    </form>

                <?php else: ?>
                    <a href="/disk/edit/?path=<?= urlencode(
                            PathHelper::normalizePath($file['path'])
                    ) ?>">
                        📄<?= htmlspecialcharsbx($file['name']) ?>
                    </a>

                    <form method="post" style="display:inline">
                        <?= bitrix_sessid_post() ?>

                        <input type="hidden" name="action" value="delete">

                        <input
                                type="hidden"
                                name="path"
                                value="<?= PathHelper::normalizePath($file['path']) ?>"
                        >

                        <button type="submit">Удалить</button>
                    </form>

                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>

<?php endif; ?>
