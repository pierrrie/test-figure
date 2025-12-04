<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arParams["SHAPE"] = isset($arParams["SHAPE"]) ? $arParams["SHAPE"] : "CIRCLE";

$shape = ($arParams["SHAPE"] == "SQUARE") ? "square" : "circle";

$this->arResult['SHAPE'] = $shape;

$this->includeComponentTemplate();
