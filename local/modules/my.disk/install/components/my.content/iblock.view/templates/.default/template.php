<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    die();
}
?>
<?php if ($arResult['IBLOCK']): ?>
    <div>
        <strong><?= htmlspecialcharsbx($arResult['IBLOCK']['NAME']) ?></strong>
        <span><?= htmlspecialcharsbx($arResult['IBLOCK']['IBLOCK_TYPE_ID']) ?></span>
    </div>
<?php endif; ?>
