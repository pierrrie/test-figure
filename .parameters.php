<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arComponentParameters = array(
    "PARAMETERS" => array(
        "SHAPE" => array(
            "PARENT" => "BASE",
            "NAME" => "Форма",
            "TYPE" => "LIST",
            "VALUES" => array(
                "CIRCLE" => "Круг",
                "SQUARE" => "Квадрат",
            ),
            "DEFAULT" => "CIRCLE",
        ),
    ),
);
