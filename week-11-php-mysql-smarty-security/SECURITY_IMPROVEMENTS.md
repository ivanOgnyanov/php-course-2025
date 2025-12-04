# Week 11: Security Improvements - Сравнение с Week 9 и Week 10

## Цел на упражнението
Това упражнение демонстрира как да трансформирате несигурно PHP приложение в **production-ready** код с модерни security практики.

---

## СРАВНЕНИЕ: Week 9 → Week 10 → Week 11

### Week 9 (Базов код с проблеми)
- MD5 за пароли
- Паролите в plain text
- Липса на OOP структура
- Смесване на HTML и PHP
- SQL injection защита, но остарели практики

### Week 10 (Частични подобрения)
- password_verify() вместо MD5
- CSRF tokens
- getimagesize() валидация
- Smarty templates
- .env файлове
- Все още има проблеми с архитектурата

### Week 11 (Production-Ready код)
- **Пълна OOP архитектура**
- **PSR-4 autoloading**
- **Разделяне на отговорностите (SoC)**
- **Модерни security практики**
- **Готов за реално използване**

---

## MAJOR SECURITY IMPROVEMENTS

### 1. PASSWORD HASHING: MD5 → Bcrypt

#### ❌ Week 9 (ОПАСНО!):
```php
// check_login.php
$sqlQuery = 'SELECT id, MD5(upass) AS pass_hash FROM users
WHERE uname = ? AND upass = ?';
```

**Проблеми:**
- MD5 е счупен от 2004 година
- Rainbow tables атаки
- Паролите са в plain text в базата
- Бързо brute force

#### ✅ Week 11 (СИГУРНО!):
```php
// src/Auth/Auth.php
$stmt = $this->pdo->prepare('SELECT id, uname, upassenc FROM users WHERE uname = ?');
$stmt->execute([$username]);
$user = $stmt->fetch();

if (!password_verify($password, $user['upassenc'])) {
    return false;
}
```

**Подобрения:**
- `password_hash()` с bcrypt (default cost=10)
- Автоматично salt
- Timing attack защита
- Future-proof (може да се upgrade-не към argon2)

---

### 2. FILE UPLOAD: MIME Type → Real Content Validation

#### ❌ Week 9 (УЯЗВИМО!):
```php
if ($userfile_type != 'image/jpeg' && $userfile_type != 'image/pjpeg' ...) {
    echo "Разрешено е качването само на снимки";
}

$upfile = "pics/$today$userfile_name"; // User-controlled filename!
chmod("$upfile", 0777); // ОПАСНО!
```

**Проблеми:**
- MIME type може да се подправи
- User-controlled filename (path traversal)
- chmod 777 позволява изпълнение на код

#### ✅ Week 11 (СИГУРНО!):
```php
// src/FileUpload/ImageUpload.php
private function validateImageContent(string $filePath): bool {
    // getimagesize() проверява РЕАЛНОТО съдържание
    $imageInfo = @getimagesize($filePath);

    if ($imageInfo === false) {
        return false;
    }

    return in_array($imageInfo['mime'], $this->allowedMimeTypes, true);
}

private function generateSafeFilename(string $extension): string {
    $timestamp = date('YmdHis');
    $random = bin2hex(random_bytes(8));
    return "{$timestamp}_{$random}.{$extension}";
}

// В upload():
chmod($destination, 0644); // rw-r--r-- (само четене за публиката)
```

**Подобрения:**
- `getimagesize()` проверява реално съдържание
- Генерирано име (не user input)
- Whitelist на extensions
- chmod 0644 вместо 0777
- Няма изпълнение на код

---

### 3. XSS PROTECTION: No Escaping → Automatic Escaping

#### ❌ Week 9 (XSS УЯЗВИМО!):
```php
// list_pics.php
echo "<img src='{$row["pic_src"]}' />";
echo "Файлът $userfile_name беше качен успешно";
```

**Проблем:**
Атакуващ може да качи файл с име:
```
test.jpg' onerror='alert(document.cookie)
```

Резултат:
```html
<img src='pics/test.jpg' onerror='alert(document.cookie)' />
```

#### ✅ Week 11 (XSS ЗАЩИТА!):
```php
// index.php
$smarty->setEscapeHtml(true); // Automatic escaping!
$smarty->assign('images', $images);
```

```smarty
{* templates/index.tpl *}
{foreach $images as $image}
    <img src="{$image.pic_src|escape:'html'}" alt="Uploaded image">
{/foreach}
```

**Подобрения:**
- Smarty автоматично escape-ва всички променливи
- Защита от XSS по подразбиране
- Експлицитен `|escape:'html'` modifier за clarity

---

### 4. CSRF PROTECTION: None → Token-Based

#### ❌ Week 9 (CSRF УЯЗВИМО!):
```html
<form method="POST" action="check_login.php">
    <input type="text" name="user" />
    <input type="password" name="pass" />
    <input type="submit" />
</form>
```

**Проблем:**
Атакуващ може да създаде злонамерена страница:
```html
<form action="http://victim.com/upload_image.php" method="POST">
    <input type="hidden" name="file" value="malicious.php">
    <script>document.forms[0].submit();</script>
</form>
```

#### ✅ Week 11 (CSRF ЗАЩИТА!):
```php
// src/Security/CSRF.php
public static function generateToken(): string {
    $token = bin2hex(random_bytes(32));
    $_SESSION['csrf_token'] = $token;
    $_SESSION['csrf_token_time'] = time();
    return $token;
}

public static function validateToken(string $token): bool {
    // hash_equals() предотвратява timing attacks
    return hash_equals($_SESSION['csrf_token'], $token);
}
```

```php
// check_login.php
if (!CSRF::validateToken($_POST['csrf_token'])) {
    redirect('login_forma.php?err=3');
}
```

**Подобрения:**
- Cryptographically secure tokens
- Timing attack защита (hash_equals)
- Token expiration (1 час)
- Проверка във всички POST forms

---

### 5. SESSION SECURITY: Fixation → Regeneration

#### ❌ Week 9 (SESSION FIXATION!):
```php
function set_session($username, $id_user) {
    session_start();
    $_SESSION['valid_user'] = $username;
    $_SESSION['valid_user_id'] = $id_user;
    // Няма regeneration!
}
```

**Проблем:**
1. Атакуващ фиксира session ID: `PHPSESSID=attacker_controlled_id`
2. Жертвата се логва с този ID
3. Атакуващият има достъп

#### ✅ Week 11 (SESSION REGENERATION!):
```php
// src/Auth/Auth.php
private function setSession(array $user): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // ВАЖНО: Регенериране на session ID след login!
    session_regenerate_id(true);

    $_SESSION['valid_user'] = $user['uname'];
    $_SESSION['valid_user_id'] = $user['id'];
    $_SESSION['login_time'] = time();
    $_SESSION['last_activity'] = time();
}
```

```php
// bootstrap.php
ini_set('session.cookie_httponly', '1');  // No JavaScript access
ini_set('session.cookie_secure', '0');     // HTTPS in production
ini_set('session.cookie_samesite', 'Strict'); // CSRF protection
ini_set('session.use_strict_mode', '1');   // No attacker IDs
```

**Подобрения:**
- `session_regenerate_id(true)` след login
- HttpOnly cookies (XSS защита)
- SameSite=Strict (CSRF защита)
- Strict mode (отхвърля attacker session IDs)
- Session timeout

---

### 6. SQL INJECTION: Partial → Full Protection

#### ⚠️ Week 9 (ДОБРЕ, НО...):
```php
$stmt = mysqli_prepare($link, "SELECT * FROM users WHERE uname = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
```

**Проблем:**
- Използва prepared statements (добре!)
- Но смесва procedural код
- Няма централизирано error handling

#### ✅ Week 11 (ОТЛИЧНО!):
```php
// src/Database/Connection.php
public function query(string $sql, array $params = []): \PDOStatement {
    try {
        $stmt = $this->getPdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log('Query failed: ' . $e->getMessage());
        throw new PDOException('Database query error');
    }
}

// Използване:
$db = Connection::getInstance();
$images = $db->query(
    'SELECT id, pic_src FROM users_pics WHERE id_user = ?',
    [$userId]
)->fetchAll();
```

**Подобрения:**
- PDO вместо mysqli (по-модерно)
- Singleton pattern (една връзка)
- Централизирано error handling
- Не разкрива SQL грешки на потребителя
- Cleaner синтаксис

---

## ARCHITECTURE IMPROVEMENTS

### Преди (Week 9): Procedural Spaghetti Code
```
week-9-php-mysql-login/
├── procedural/
│   ├── db.php (global variables!)
│   ├── check_login.php (HTML + PHP mixed!)
│   ├── add_img.php (duplicate code!)
│   └── list_pics.php
```

**Проблеми:**
- Глобални променливи
- Дублиран код (redirect логика се повтаря 10+ пъти)
- Смесване на HTML и PHP
- Няма разделяне на отговорностите
- Трудно тестване
- Невъзможно за scale

### След (Week 11): Modern OOP Architecture
```
week-11-php-mysql-smarty-security/
├── src/
│   ├── Auth/
│   │   └── Auth.php (Single Responsibility!)
│   ├── Database/
│   │   └── Connection.php (Singleton Pattern!)
│   ├── FileUpload/
│   │   └── ImageUpload.php (Encapsulation!)
│   └── Security/
│       └── CSRF.php (Separation of Concerns!)
├── templates/ (Clean separation!)
├── bootstrap.php (Centralized config!)
├── composer.json (PSR-4 autoloading!)
└── .env (Environment-based config!)
```

**Подобрения:**
- **PSR-4 Autoloading**: `use App\Auth\Auth;`
- **Single Responsibility**: Всеки клас има една задача
- **Dependency Injection**: Класовете получават зависимости
- **Namespaces**: Няма naming conflicts
- **Testable**: Може да се unit test-ва
- **Maintainable**: Лесна поддръжка
- **Scalable**: Може да расте

---

## CODE COMPARISON: Before vs After

### Login Logic

#### ❌ Before (Week 9 - 164 реда):
```php
<?php
require_once('db.php'); // Global $link
function set_session($username, $id_user) {
    session_start();
    $_SESSION['valid_user'] = $username;
    $_SESSION['valid_user_id'] = $id_user;
}

if (isset($_POST['user']) && isset($_POST['pass'])) {
    $username = $_POST['user'];
    $password = $_POST['pass'];

    $stmt = mysqli_prepare($link, "SELECT id, MD5(upass) AS pass_hash...");
    mysqli_stmt_bind_param($stmt, 'ss', $username, $password);
    mysqli_stmt_execute($stmt);

    // ... 100+ lines of duplicate redirect logic ...
}

if (!empty($_SESSION['valid_user'])) {
    $host = $_SERVER['HTTP_HOST'];
    $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
    $extra = 'add_img.php';
    header("Location: http://$host$uri/$extra");
    exit;
} else {
    if (isset($username)) {
        $host = $_SERVER['HTTP_HOST'];
        $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
        $extra = 'login_forma.php?err=1';
        header("Location: http://$host$uri/$extra");
        exit;
    } else {
        // More duplicate code...
    }
}
?>
```

#### ✅ After (Week 11 - 25 реда):
```php
<?php
define('APP_RUNNING', true);
require_once 'bootstrap.php';

use App\Auth\Auth;
use App\Security\CSRF;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login_forma.php');
}

if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
    redirect('login_forma.php?err=3');
}

$auth = new Auth();
$user = $auth->login($_POST['user'], $_POST['pass']);

if ($user === false) {
    redirect('login_forma.php?err=1');
}

redirect('index.php');
```

**164 реда → 25 реда!** (85% намаление)

---

## SECURITY CHECKLIST: Week 9 vs Week 11

| Security Feature | Week 9 | Week 10 | Week 11 |
|-----------------|--------|---------|---------|
| **Password Hashing** | ❌ MD5 | ✅ bcrypt | ✅ bcrypt |
| **SQL Injection Protection** | ⚠️ Prepared statements | ✅ Prepared statements | ✅ PDO + Error handling |
| **CSRF Protection** | ❌ None | ⚠️ Basic tokens | ✅ Secure tokens + timing |
| **XSS Protection** | ❌ None | ⚠️ Manual escaping | ✅ Auto-escaping |
| **Session Fixation** | ❌ Vulnerable | ⚠️ Partial | ✅ Regeneration |
| **File Upload Security** | ❌ MIME type only | ⚠️ getimagesize() | ✅ Multi-layer validation |
| **chmod Permissions** | ❌ 0777 | ❌ 0777 | ✅ 0644 |
| **Path Traversal** | ❌ User filename | ⚠️ basename() | ✅ Generated filename |
| **Error Disclosure** | ❌ Shows SQL errors | ⚠️ Logs errors | ✅ Logs + generic messages |
| **Credentials in Code** | ❌ Hardcoded | ⚠️ .env | ✅ .env + gitignore |
| **HTTP vs HTTPS** | ❌ HTTP only | ❌ HTTP only | ⚠️ Configurable |
| **Rate Limiting** | ❌ None | ❌ None | ⚠️ Prepared for |
| **Input Validation** | ⚠️ Basic | ⚠️ Basic | ✅ Comprehensive |
| **Session Timeout** | ❌ None | ❌ None | ✅ Configurable |
| **Security Headers** | ❌ None | ❌ None | ⚠️ Prepared for |

**Legend:**
- ❌ Липсва или опасно
- ⚠️ Частично имплементирано
- ✅ Правилно имплементирано

---

## BEST PRACTICES DEMONSTRATED

### 1. Defense in Depth (Многослойна защита)
```php
// ImageUpload.php - 7 слоя на валидация!
1. validateUploadError()     // PHP upload errors
2. validateFileSize()         // Size limit
3. validateExtension()        // Whitelist extensions
4. validateImageContent()     // Real content check (getimagesize)
5. validateMimeType()         // MIME type cross-check
6. generateSafeFilename()     // No user input in filename
7. chmod 0644                 // Proper permissions
```

### 2. Principle of Least Privilege
```php
// Database permissions
GRANT SELECT, INSERT, UPDATE, DELETE ON lekcii.* TO 'app_user'@'localhost';
// НЕ даваме DROP, CREATE, ALTER

// File permissions
chmod($destination, 0644);  // rw-r--r--
// НЕ даваме execute (0755) или world-write (0777)
```

### 3. Fail Securely
```php
// При грешка, deny access
public function requireAuth(): void {
    if (!$this->isLoggedIn()) {
        redirect('login_forma.php'); // Deny by default
        exit;
    }
}

// Generic error messages
if ($user === false) {
    redirect('login_forma.php?err=1'); // "Invalid credentials"
    // НЕ казваме "User not found" vs "Wrong password"
}
```

### 4. Don't Trust User Input
```php
// НИКОГА не вярваме на user input
$extension = $this->getFileExtension($file['name']);
// Whitelist проверка
if (!in_array($extension, $this->allowedExtensions, true)) {
    return false;
}

// НИКОГА не използваме user filename
$safeFilename = $this->generateSafeFilename($extension);
// Генерираме собствено име
```

### 5. Separation of Concerns
```php
// Authentication logic
$auth = new Auth();

// File upload logic
$uploader = new ImageUpload();

// CSRF protection
CSRF::validateToken($token);

// Database operations
$db = Connection::getInstance();

// Всяка отговорност е в отделен клас!
```

---

## INSTALLATION & SETUP

### Стъпки за инсталация:

```bash
# 1. Clone или копирайте папката
cd week-11-php-mysql-smarty-security

# 2. Install dependencies
composer install

# 3. Configure environment
cp .env.example .env
# Редактирайте .env с вашите credentials

# 4. Create database
mysql -u root -p < database.sql

# 5. Set permissions
chmod 755 pics/ templates_c/ cache/

# 6. Access in browser
http://localhost/week-11-php-mysql-smarty-security/
```

### Default Login:
- **Username**: admin
- **Password**: admin123

---

## TESTING SCENARIOS

### 1. Test CSRF Protection
```bash
# Опитайте да submit-нете форма без token
curl -X POST http://localhost/.../check_login.php \
  -d "user=admin&pass=admin123"
# Трябва да redirect-не с error
```

### 2. Test File Upload Security
```bash
# Опитайте да качите PHP file като image
# Създайте файл: malicious.php.jpg
<?php system($_GET['cmd']); ?>

# Upload през формата
# Трябва да fail-не с "Not a valid image"
```

### 3. Test XSS Protection
```bash
# Опитайте да quality файл с име:
test.jpg' onerror='alert(1)

# В output трябва да видите escaped version:
# test.jpg&#039; onerror=&#039;alert(1)
```

### 4. Test Session Fixation
```bash
# 1. Set custom session ID
curl -b "SECURE_GALLERY_SESSION=attacker_id" http://localhost/.../login_forma.php

# 2. Login
# Session ID трябва да се промени след login!
```

---

## HOMEWORK EXERCISES ЗА СТУДЕНТИ

### Beginner Level:
1. Добавете email field в users таблицата
2. Добавете "Forgot Password" функционалност
3. Имплементирайте image deletion

### Intermediate Level:
4. Добавете Rate Limiting class (max 5 login attempts)
5. Имплементирайте Remember Me с tokens таблица
6. Добавете image resize преди запис

### Advanced Level:
7. Имплементирайте 2FA (Two-Factor Authentication)
8. Добавете Security Headers (CSP, X-Frame-Options, etc.)
9. Създайте Admin panel с user management

---

## FURTHER IMPROVEMENTS (Production Checklist)

За реално production приложение, добавете:

### Security:
- [ ] Rate limiting (max login attempts)
- [ ] IP blocking след N failed attempts
- [ ] Security headers (CSP, HSTS, X-Frame-Options)
- [ ] SSL/TLS certificate (HTTPS)
- [ ] Content Security Policy
- [ ] Subresource Integrity

### Monitoring:
- [ ] Error logging (Monolog)
- [ ] Security audit log
- [ ] Performance monitoring
- [ ] Alert system за security events

### Testing:
- [ ] Unit tests (PHPUnit)
- [ ] Integration tests
- [ ] Security penetration testing
- [ ] Load testing

### DevOps:
- [ ] Docker containerization
- [ ] CI/CD pipeline
- [ ] Automated backups
- [ ] Staging environment

---

## CONCLUSION

### Key Takeaways:

1. **Security е многослойна**: Един механизъм не е достатъчен
2. **Modern PHP е безопасен**: Използвайте `password_hash()`, PDO, prepared statements
3. **Architecture matters**: OOP + MVC правят кода maintainable
4. **Never trust user input**: Валидирайте всичко
5. **Fail securely**: При грешка, deny access

### Еволюция на кода:
```
Week 9:  Функционален, но ОПАСЕН в production
         ↓
Week 10: По-добър, но все още има проблеми
         ↓
Week 11: Production-ready с модерни практики
```

### Използвайте Week 11 като template за реални проекти!

---

## RESOURCES

### Официална документация:
- [PHP password_hash()](https://www.php.net/manual/en/function.password-hash.php)
- [PDO Documentation](https://www.php.net/manual/en/book.pdo.php)
- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [Smarty Documentation](https://smarty-php.github.io/smarty/)

### Security guides:
- [PHP The Right Way](https://phptherightway.com/#security)
- [OWASP PHP Security Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/PHP_Configuration_Cheat_Sheet.html)

### Tools:
- [Composer](https://getcomposer.org/)
- [PHPUnit](https://phpunit.de/)
- [PHP_CodeSniffer](https://github.com/squizlabs/PHP_CodeSniffer)

---

**Въпроси? Проблеми? Feedback?**
Този проект е учебен материал. Използвайте го за да научите security best practices!

**Happy Secure Coding! 🔒**
