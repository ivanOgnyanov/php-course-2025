<?php
/**
 * При разработка грешките се показват в браузъра, а на продуктовия сървър - само се записват в лога.
 */
function configureErrorHandling(bool $isDebug): void
{
    error_reporting(E_ALL);
    ini_set('display_errors', $isDebug ? '1' : '0');
    ini_set('log_errors', '1');
    ini_set('error_log', APP_ROOT . '/logs/php_errors.log');

    if (!$isDebug) {
        // Неуловено изключение (например липсваща връзка с базата): подробностите - в лога,
        // към потребителя - общо съобщение без пътища, SQL и имена на таблици
        set_exception_handler(function (Throwable $exception): void {
            error_log((string) $exception);
            http_response_code(500);
            echo 'Възникна грешка. Опитайте по-късно.';
        });
    }
}
