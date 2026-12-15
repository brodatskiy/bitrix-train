<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
?>

    <h2>Файлы Яндекс.Диска</h2>

<?php if (empty($arResult['FILES'])): ?>

    <p>Файлов пока нет.</p>

<?php else: ?>

    <form method="post" enctype="multipart/form-data">
        <?= bitrix_sessid_post() ?>

        <input type="hidden" name="action" value="upload">

        <input type="file" name="file" required>

        <button type="submit">Загрузить файл</button>
    </form>

    <ul>
        <?php foreach ($arResult['FILES'] as $file): ?>
            <li>
                <?= htmlspecialcharsbx($file['name']) ?>

                <form method="post" style="display: inline;">
                    <?= bitrix_sessid_post() ?>

                    <input
                            type="hidden"
                            name="action"
                            value="delete"
                    >

                    <input
                            type="hidden"
                            name="path"
                            value="<?= htmlspecialcharsbx($file['path']) ?>"
                    >

                    <button type="submit">
                        Удалить
                    </button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>

<?php endif; ?>