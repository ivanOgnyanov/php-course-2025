<?php
// Обектът Smarty с настройките на проекта
require_once __DIR__ . '/vendor/autoload.php';

use Smarty\Smarty;

function createSmarty(): Smarty
{
    $smarty = new Smarty();
    $smarty->setTemplateDir(__DIR__ . '/templates/');
    $smarty->setCompileDir(__DIR__ . '/templates_c/');
    $smarty->setCacheDir(__DIR__ . '/cache/');
    $smarty->setConfigDir(__DIR__ . '/configs/');
    $smarty->setEscapeHtml(true); // автоматично екраниране

    return $smarty;
}
