<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
?>

    <h2>Файлы Яндекс.Диска</h2>

<?php if (empty($arResult['FILES'])): ?>

    <p>Файлов пока нет.</p>

<?php else: ?>

    <ul>
        <?php foreach ($arResult['FILES'] as $file): ?>
            <li>
                <?= htmlspecialcharsbx($file['name']) ?>
            </li>
        <?php endforeach; ?>
    </ul>

<?php endif; ?>