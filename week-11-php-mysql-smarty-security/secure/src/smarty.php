<?php
// Обектът Smarty с настройките на проекта
require_once APP_ROOT . '/vendor/autoload.php';

use Smarty\Smarty;

function createSmarty(): Smarty
{
    $smarty = new Smarty();
    $smarty->setTemplateDir(APP_ROOT . '/templates/');
    $smarty->setCompileDir(APP_ROOT . '/templates_c/');
    $smarty->setCacheDir(APP_ROOT . '/cache/');
    $smarty->setEscapeHtml(true);   // автоматично екраниране - защита от XSS

    $smarty->assign('csrfToken', csrfToken());   // за формите във всички шаблони (напр. бутона „Изход“)

    return $smarty;
}
