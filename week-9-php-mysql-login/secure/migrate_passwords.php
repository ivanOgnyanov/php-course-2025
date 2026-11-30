<?php
// ЕДНОКРАТЕН скрипт: хешира паролите на съществуващите потребители (от наивната версия),
// за да могат да влизат и в secure/. Изпълнява се веднъж и след това се ИЗТРИВА.
//   php migrate_passwords.php      или      http://localhost/.../secure/migrate_passwords.php
require_once __DIR__ . '/db.php';

$users = $mysqli->execute_query(
    'SELECT id, uname, upass FROM users WHERE password_hash IS NULL AND upass IS NOT NULL'
);

foreach ($users as $user) {
    $mysqli->execute_query(
        'UPDATE users SET password_hash = ? WHERE id = ?',
        [password_hash($user['upass'], PASSWORD_DEFAULT), $user['id']]
    );
    echo 'Хеширана парола за: ' . htmlspecialchars($user['uname']) . "<br>\n";
}

echo 'Готово. Обработени потребители: ' . $users->num_rows . "<br>\n";
// В реално приложение след това колоната с паролите в явен вид се изтрива:
//   ALTER TABLE users DROP COLUMN upass, DROP COLUMN upassenc;
// Тук не я трием, защото наивните версии (procedural/, oop/, pdo/) все още я използват.
