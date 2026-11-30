# Анализ на сигурността и проектирането на приложението

## Цел на упражнението
Това упражнение демонстрира три различни подхода за работа с MySQL база данни в PHP:
1. **Процедурен подход** (`procedural/`) - използва `mysqli_*` функции
2. **ООП подход** (`oop/`) - използва MySQLi обектно-ориентиран стил
3. **PDO подход** (`pdo/`) - използва PDO (PHP Data Objects)

Трите папки съдържат **наивния** вариант, който се разглежда в лекцията. Решенията на критичните проблеми по-долу са реализирани в папката **`secure/`** (вж. `secure/README.md`).

---

## КРИТИЧНИ ПРОБЛЕМИ СЪС СИГУРНОСТТА

### 1. MD5 за хеширане на пароли (КРИТИЧНО)
**Местоположение:** Всички три версии - `check_login.php`

**Проблем:**
```php
// Редове 14-16 в check_login.php
SELECT id, MD5(upass) AS pass_hash, MD5(uname) AS uname_hash
FROM users
WHERE uname = ? AND upass = ?
```

**Защо е проблем:**
- MD5 е **криптографски счупен** алгоритъм от 2004 година
- Може да бъде атакуван с rainbow tables
- Изчислява се много бързо, което позволява brute force атаки

**Правилно решение:**
```php
// При регистрация:
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

// При login:
SELECT id, upass_hash FROM users WHERE uname = ?
// После проверка в PHP:
if (password_verify($password, $row['upass_hash'])) {
    // Login успешен
}
```

---

### 2. Паролите се съхраняват в plain text в базата данни (КРИТИЧНО)
**Местоположение:** Всички версии

**Проблем:**
- Заявката `WHERE uname = ? AND upass = ?` показва, че паролата се съхранява в чист текст
- При компрометиране на базата данни, всички пароли са достъпни
- Нарушава GDPR и други регулации за защита на данни

**Правилно решение:**
- Съхранявайте само хеширани пароли с `password_hash()`
- Никога не съхранявайте пароли в обратима форма

---

### 3. MD5 в cookies за "Remember me" функционалността (КРИТИЧНО)
**Местоположение:** Всички версии - `check_login.php` (редове 28-31)

**Проблем:**
```php
setcookie('username', $row['uname_hash'], time() + 60*60*24*7, '', '', false, true);
setcookie('password', $row['pass_hash'], time() + 60*60*24*7, '', '', false, true);
```

**Защо е критично:**
- MD5 хешът на потребителското име е предвидим
- MD5 хешът на паролата може да бъде атакуван
- Атакуващ може да създаде валидни cookies без да знае паролата
- Липсва защита срещу session fixation

**Правилно решение** (реализирано в `secure/remember.php` и `secure/auth.php`):
```php
// Генериране на случаен token
$token = bin2hex(random_bytes(32));
// В базата се пази SHA-256 хеш на токена
$token_hash = hash('sha256', $token);
// В бисквитката - самият токен
setcookie('remember_token', $token, [
    'expires' => time() + 60 * 60 * 24 * 30, 'path' => '/',
    'secure' => true, 'httponly' => true, 'samesite' => 'Lax',
]);
```

**Защо SHA-256, а не `password_hash()`:** `password_hash()` добавя случайна сол и дава различен хеш при всяко извикване. Затова при автоматичен вход редът в базата не може да бъде намерен по хеша на токена от бисквитката (`WHERE token_hash = ?`). Бавният алгоритъм е нужен за пароли, които хората избират и могат да бъдат отгатнати. Случайният 256-битов токен не може да бъде отгатнат, затова бързият SHA-256 е достатъчен.

---

### 4. Файлове се качват с chmod 777 (КРИТИЧНО)
**Местоположение:** Всички версии - `add_img.php` (ред 87/85/83)

**Проблем:**
```php
chmod("$upfile", 0777); // Дава пълни права за достъп до файла
```

**Защо е опасно:**
- 0777 означава rwxrwxrwx (всички могат да четат, пишат и изпълняват)
- Злонамерен потребител може да качи PHP shell и да го изпълни
- Позволява модификация на файловете от всеки процес

**Правилно решение:**
```php
chmod("$upfile", 0644); // rw-r--r-- (owner може да пише, другите само четат)
// Или дори по-добре - не позволявайте изпълнение:
chmod("$upfile", 0444); // r--r--r-- (само четене)
```

---

### 5. Валидация на файлове само по MIME type (КРИТИЧНО)
**Местоположение:** Всички версии - `add_img.php` (редове 58-64)

**Проблем:**
```php
if ($userfile_type != 'image/jpeg' && $userfile_type != 'image/pjpeg'
    && $userfile_type != 'image/x-png' && $userfile_type != 'image/png'
    && $userfile_type != 'image/gif') {
    echo "Разрешено е качването само на снимки ";
    exit;
}
```

**Защо е уязвимо:**
- MIME type идва от браузъра и може лесно да бъде подправен
- Атакуващ може да качи `shell.php` с MIME type `image/jpeg`
- Липсва проверка на реалното съдържание на файла

**Правилно решение:**
```php
// 1. Проверка на file extension
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
$file_extension = strtolower(pathinfo($userfile_name, PATHINFO_EXTENSION));
if (!in_array($file_extension, $allowed_extensions)) {
    die("Неразрешено разширение на файла");
}

// 2. Проверка на реалното съдържание с getimagesize()
$image_info = getimagesize($userfile);
if ($image_info === false) {
    die("Файлът не е валидна снимка");
}

// 3. Преименуване на файла с безопасно име
$safe_filename = bin2hex(random_bytes(16)) . '.' . $file_extension;
$upfile = "pics/$safe_filename";
```

---

### 6. Име на файла, избрано от потребителя
**Местоположение:** Всички версии - `add_img.php` (редове 66-69)

**Проблем:**
```php
$userfile_name = str_replace(" ", "_", $userfile_name);
$upfile = "pics/$today$userfile_name";
```

**Защо е проблем:**
- Path traversal (`../../`) тук **не е възможен** - PHP сам премахва пътя от `$_FILES['...']['name']` и оставя само името на файла
- Но разширението се определя от потребителя - файл `shell.php`, изпратен с MIME type `image/jpeg`, се записва като `.php` в публичната папка `pics/` и може да бъде изпълнен (вж. т. 5)
- Името може да съдържа символи като `'` и `<`, които водят до XSS при извеждане (вж. т. 7)

**Правилно решение:**
```php
// Използвайте само безопасно име, генерирано от сървъра
$safe_filename = bin2hex(random_bytes(16)) . '.' . $file_extension;
$upfile = "pics/$safe_filename";
// Или поне използвайте basename()
$userfile_name = basename($userfile_name);
```

---

### 7. XSS (Cross-Site Scripting) уязвимости
**Местоположение:**
- `list_pics.php` (ред 26/26/23 във всички версии)
- `add_img.php` (ред 85/83/81 във всички версии)

**Проблем:**
```php
// В list_pics.php
echo "<img src='{$row["pic_src"]}' style='width:250px;border-radius:10%;'/> <br> \n";

// В add_img.php
echo "Файлът  <img src='$upfile' />$userfile_name беше качен успешно";
```

**Защо е опасно:**
- Данните от базата данни се извеждат директно без escaping
- Потребителското име на файла се извежда без escaping
- Атакуващ може да инжектира JavaScript код

**Примерна атака:**
```
Име на файл: test.jpg' onerror='alert(document.cookie)
Резултат: <img src='pics/123test.jpg' onerror='alert(document.cookie)' />
```

**Правилно решение:**
```php
// Използвайте htmlspecialchars() за всички изходни данни
echo "<img src='" . htmlspecialchars($row["pic_src"], ENT_QUOTES, 'UTF-8') . "' style='width:250px;border-radius:10%;'/> <br> \n";

echo "Файлът " . htmlspecialchars($userfile_name, ENT_QUOTES, 'UTF-8') . " беше качен успешно";
```

---

### 8. Session Fixation уязвимост
**Местоположение:** Всички версии - `check_login.php` (редове 3-7)

**Проблем:**
```php
function set_session($username,$id_user){
    session_start();
    $_SESSION['valid_user'] = $username;
    $_SESSION['valid_user_id'] = $id_user;
}
```

**Защо е опасно:**
- Session ID не се регенерира след login
- Атакуващ може да фиксира session ID преди login
- След като жертвата се логне, атакуващият има достъп

**Правилно решение:**
```php
function set_session($username, $id_user){
    session_start();
    // Регенериране на session ID след успешен login
    session_regenerate_id(true);
    $_SESSION['valid_user'] = $username;
    $_SESSION['valid_user_id'] = $id_user;
}
```

---

### 9. HTTP вместо HTTPS в redirect-ите
**Местоположение:** Всички версии - `check_login.php` (редове 78, 87, 97)

**Проблем:**
```php
header("Location: http://$host$uri/$extra");
```

**Защо е опасно:**
- Session cookies могат да бъдат прихванати по мрежата
- Man-in-the-middle атаки са възможни
- Липсва Secure флаг на cookies

**Правилно решение:**
```php
// Използвайте относителни URL-и
header("Location: $extra");

// Или форсирайте HTTPS
$protocol = isset($_SERVER['HTTPS']) ? 'https' : 'http';
header("Location: $protocol://$host$uri/$extra");

// И задайте Secure флаг на cookies
setcookie('name', 'value', time() + 3600, '', '', true, true);
//                                               ^^^^^ Secure flag
```

---

### 10. Липса на CSRF защита
**Местоположение:** Всички версии - `add_img.php`, `login_forma.php`

**Проблем:**
- Няма CSRF tokens във формите
- Атакуващ може да създаде злонамерена страница, която качва файлове от името на жертвата

**Правилно решение:**
```php
// При генериране на форма:
$csrf_token = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrf_token;
echo '<input type="hidden" name="csrf_token" value="' . $csrf_token . '">';

// При обработка на форма:
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('CSRF token validation failed');
}
```

---

### 11. Липса на Rate Limiting
**Местоположение:** `check_login.php` във всички версии

**Проблем:**
- Няма ограничение за брой опити за login
- Позволява brute force атаки на пароли

**Правилно решение:**
- Имплементирайте rate limiting (например, 5 опита на 15 минути)
- Използвайте CAPTCHA след няколко неуспешни опита
- Логвайте неуспешни опити за login

---

### 12. Credentials в код (ВИСОКО НИВО)
**Местоположение:** Всички версии - `db.php` (редове 2-5)

**Проблем:**
```php
$sql_host = 'localhost';
$sql_user = 'root';
$sql_pass = '';
$sql_db = 'lekcii';
```

**Защо е проблем:**
- Credentials са hardcoded в кода
- При споделяне на кода в GitHub, credentials стават публични
- Root достъп без парола е изключително опасно

**Правилно решение:**
```php
// Използвайте .env файл (с библиотека като vlucas/phpdotenv)
$sql_host = getenv('DB_HOST');
$sql_user = getenv('DB_USER');
$sql_pass = getenv('DB_PASS');
$sql_db = getenv('DB_NAME');

// И добавете .env в .gitignore
```

---

## ПРОБЛЕМИ С ПРОЕКТИРАНЕТО

### 1. Липса на разделяне на отговорностите (Separation of Concerns)
**Проблем:**
- HTML, PHP логика и database queries са смесени в един файл
- Трудно тестване и поддръжка
- Дублиран код (например, redirect логиката се повтаря)

**Препоръка:**
- Използвайте MVC или подобен pattern
- Разделете логиката на слоеве: presentation, business logic, data access

---

### 2. Дублиран код за redirect
**Местоположение:** Всички версии

**Проблем:**
```php
// Този код се повтаря 3+ пъти във всеки файл
$host  = $_SERVER['HTTP_HOST'];
$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
$extra = 'login_forma.php';
header("Location: http://$host$uri/$extra");
exit;
```

**Препоръка:**
```php
// Създайте helper функция
function redirect($page) {
    header("Location: $page");
    exit;
}

// Използване:
redirect('login_forma.php');
```

---

### 3. Липса на централизирана обработка на грешки
**Проблем:**
- Грешките се обработват различно на различни места
- Try-catch блокове са много подробни
- Някои места имат обработка на грешки, други не

**Препоръка:**
- Използвайте централизиран error handler
- Логвайте грешки, не ги показвайте на потребителя
- Използвайте custom exception classes

---

### 4. Липса на input validation
**Проблем:**
- Няма проверка на дължината на username/password
- Няма проверка за валидни символи
- Само се проверява дали са set

**Препоръка:**
```php
// Валидирайте входните данни
if (strlen($username) < 3 || strlen($username) > 50) {
    die('Invalid username length');
}
if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    die('Username contains invalid characters');
}
```

---

### 5. Смесване на HTML и PHP логика
**Проблем:**
```php
<head>
<?php
require_once('db.php');
// SQL queries...
?>
<br/><a href="logout.php">Изход</a><br/>
</head>
```

**Защо е проблем:**
- HTML е в `<head>` вместо `<body>`
- PHP логика е вътре в HTML структурата
- Трудно четене и поддръжка

**Препоръка:**
- Изпълнете цялата логика преди HTML output
- Използвайте templating engine (Twig, Blade)
- Разделете MVC: Model (db queries) → Controller (logic) → View (HTML)

---

### 6. Липса на проверка за активна сесия в db.php
**Проблем:**
- `db.php` се включва в `check_login.php` преди `session_start()`
- Но се включва и в `add_img.php` след `session_start()`
- Това може да причини предупреждения

**Препоръка:**
```php
// Проверка дали сесията е вече стартирана
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
```

---

### 7. Липса на document root проверка
**Проблем:**
- Файловете `db.php` могат да бъдат достъпени директно от браузъра
- Credentials могат да се видят в source code view

**Препоръка:**
```php
// В началото на всеки include файл
if (!defined('APP_RUNNING')) {
    die('Direct access not permitted');
}

// В index.php
define('APP_RUNNING', true);
```

---

## СРАВНЕНИЕ НА ТРИТЕ ПОДХОДА

### Процедурен подход (Procedural)
**Предимства:**
- Прост и директен
- Добър за начинаещи
- Лесен за разбиране

**Недостатъци:**
- Verbose синтаксис
- Много функции за запомняне
- Трудна абстракция и повторно използване

### ООП подход (OOP MySQLi)
**Предимства:**
- По-чист синтаксис от процедурния
- По-лесен за четене
- По-добра организация на кода

**Недостатъци:**
- Все още е специфичен за MySQL
- Не толкова feature-rich като PDO

### PDO подход (PHP Data Objects)
**Предимства:**
- Database-agnostic (работи с MySQL, PostgreSQL, SQLite и др.)
- Най-чист и кратък синтаксис
- Най-добри практики (named parameters, fetch modes)
- Exception handling by default
- **ПРЕПОРЪЧИТЕЛЕН за нови проекти**

**Недостатъци:**
- Малко по-абстрактен за начинаещи

---

## ПРЕПОРЪКИ

### Какво да научите от този пример:

1. **Prepared statements са задължителни** - Всички три подхода използват prepared statements, което е правилно

2. **MD5 НЕ е сигурен** - Никога не използвайте MD5 за пароли в реални проекти

3. **Винаги използвайте htmlspecialchars()** - За всички изходни данни към браузъра

4. **Файлове качвани от потребители са опасни** - Валидирайте всичко: type, size, extension, content

5. **Security е многослойна** - Един security механизъм не е достатъчен

6. **Използвайте PDO за нови проекти** - Най-модерният и гъвкав подход

### Какво да НЕ правите в production:

- Използване на MD5 за пароли
- Съхраняване на пароли в plain text
- chmod 777 на файлове
- Валидация само по MIME type
- Извеждане на database errors на потребителя
- Hardcoded credentials в код
- Липса на HTTPS
- Липса на CSRF защита
- Липса на rate limiting

---

## ЗАКЛЮЧЕНИЕ

Този код е  **учебен пример** за демонстриране на различните подходи за работа с MySQL в PHP, но **НЕ трябва да се използва в production** без сериозни доработки на security механизмите.

**Ключови уроци:**
1. PDO е най-модерният и препоръчителен подход
2. Security е комплексна тема, изискваща многослойна защита
3. Никога не вярвайте на потребителски вход (input validation)
4. Винаги escape-вайте output (XSS prevention)
5. Използвайте съвременни криптографски функции (password_hash)
6. Следвайте принципа на най-малките привилегии (least privilege)

**За студенти:** Използвайте този анализ като checklist когато пишете собствени приложения!
