<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
?>

<h2>
    Редактирование файла:
    <?= $arResult['FILE_NAME'] ?>
</h2>

<p>
    Путь: <?= $arResult['FILE_PATH'] ?>
</p>

<form method="post">
    <?= bitrix_sessid_post() ?>

    <textarea name="content" rows="10"><?= htmlspecialcharsbx($arResult['CONTENT']) ?></textarea>

    <br><br>

    <button type="submit">Сохранить</button>

    <!--Кнопка вернуться назад-->
    <?php if ($arResult['PARENT_PATH'] !== null): ?>
        <a href="/disk/?<?= http_build_query(['path' => $arResult['PARENT_PATH']]) ?>">Назад</a>
    <?php endif; ?>
</form>