<?php
// Политика за пароли според NIST SP 800-63B-4: дължина и черен списък,
// без изисквания за главни букви, цифри и специални знаци и без периодична смяна
const MIN_PASSWORD_LENGTH = 15;
const MAX_PASSWORD_LENGTH = 64;   // bcrypt използва първите 72 байта; кирилските букви са по 2 байта

/**
 * Връща списък с грешките в новата парола (празен масив, ако паролата е приемлива).
 */
function validateNewPassword(string $password, string $username): array
{
    $errors = [];
    $length = mb_strlen($password);

    if ($length < MIN_PASSWORD_LENGTH) {
        $errors[] = 'Паролата трябва да е поне ' . MIN_PASSWORD_LENGTH . ' символа. Използвайте фраза от няколко думи.';
    }
    if ($length > MAX_PASSWORD_LENGTH) {
        $errors[] = 'Паролата трябва да е най-много ' . MAX_PASSWORD_LENGTH . ' символа.';
    }
    if ($username !== '' && mb_stripos($password, $username) !== false) {
        $errors[] = 'Паролата не трябва да съдържа потребителското име.';
    }
    if (isCommonPassword($password)) {
        $errors[] = 'Тази парола е в списъка с често използвани пароли.';
    }

    return $errors;
}

/**
 * Проверка в черния списък data/common-passwords.txt.
 * В реален проект: по-голям списък или услугата Pwned Passwords на haveibeenpwned.com.
 */
function isCommonPassword(string $password): bool
{
    $commonPasswords = file(APP_ROOT . '/data/common-passwords.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    return in_array(mb_strtolower($password), $commonPasswords, true);
}
