<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

$APPLICATION->SetTitle("Диск");

?><? $APPLICATION->IncludeComponent(
    "my.disk:disk.crud",
    "",
    []
); ?>