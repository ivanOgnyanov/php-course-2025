# 🔒 Security Documentation

Този документ обяснява security мерките имплементирани в проекта и защо те са важни.

**ЗАБЕЛЕЖКА:** Четете внимателно този документ за да разберете security best practices.

---

## 📚 Съдържание

1. [SQL Injection Protection](#sql-injection-protection)
2. [Password Security](#password-security)
3. [CSRF Protection](#csrf-protection)
4. [XSS Protection](#xss-protection)
5. [File Upload Security](#file-upload-security)
6. [Path Traversal Protection](#path-traversal-protection)
7. [Session Security](#session-security)
8. [Error Handling](#error-handling)
9. [Security Checklist](#security-checklist)

---

## 1. SQL Injection Protection

### ❌ ГРЕШЕН Начин (Уязвим код):

```php
// НИКОГА не правете това!
$username = $_POST['user'];
$query = "SELECT * FROM users WHERE uname='$username'";
```

**Атака:**
```
Username: admin' OR '1'='1
Resulting query: SELECT * FROM users WHERE uname='admin' OR '1'='1'
```

### ✅ ПРАВИЛЕН Начин:

```php
// Използвайте prepared statements
$stmt = mysqli_prepare($link, "SELECT * FROM users WHERE uname = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
```

### Защо е важно?

SQL Injection позволява на атакуващия да:
- Извлече чувствителни данни (пароли, лична информация)
- Модифицира/изтрива данни
- Изпълнява административни операции
- В някои случаи - изпълнява OS commands

### Имплементация в проекта:

**Файлове:**
- `check_login.php` - Login authentication
- `list_pics.php` - Gallery listing
- `upload_image.php` - File upload

**Всички database заявки използват prepared statements!**

---

## 2. Password Security

### ❌ ГРЕШЕН Начин:

```php
// Plaintext пароли - МНОГО ОПАСНО!
INSERT INTO users (password) VALUES ('$password');

// MD5/SHA1 - DEPRECATED!
$hash = md5($password);

// MySQL PASSWORD() function - DEPRECATED!
SELECT * FROM users WHERE password(upass) = password('$input');
```

### ✅ ПРАВИЛЕН Начин:

```php
// Bcrypt hashing - SECURE!
$hash = password_hash($password, PASSWORD_DEFAULT);

// Проверка:
if (password_verify($input_password, $stored_hash)) {
    // Парола е правилна
}
```

### Защо е важно?

- **Password breaches** са много чести
- **Rainbow tables** могат да crack MD5/SHA1 за минути
- **Bcrypt** е специално designed да е БАВЕН (защита от brute force)
- **Bcrypt** автоматично генерира salt

### Bcrypt Features:

```
$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy
│││ │  │                                                   │
│││ │  │                                                   └─ Hash (31 chars)
│││ │  └────────────────────────────────────────────────── Salt (22 chars)
│││ └─ Cost factor (10 = 2^10 rounds)
││└─ Algorithm (bcrypt)
│└─ Version (2y)
└─ Identifier ($)
```

### Имплементация в проекта:

**Файл:** `check_login.php`

```php
// Hashing при регистрация
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Verification при login
if (password_verify($password, $row['upassenc'])) {
    // Success
}
```

---

## 3. CSRF Protection

### Какво е CSRF?

**Cross-Site Request Forgery** - атака където зложелател принуждава потребител да изпълни нежелани действия на сайт където е автентикиран.

### Пример атака:

```html
<!-- Зложелателен сайт -->
<img src="http://yoursite.com/delete_account.php" />
<!-- Ако потребителят е логнат, акаунтът му ще бъде изтрит! -->
```

### ✅ ЗАЩИТА - CSRF Tokens:

**1. Генериране на token:**

```php
// db.php
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
```

**2. Добавяне във формата:**

```html
<form method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
    <!-- Other fields -->
</form>
```

**3. Валидация:**

```php
if (!validate_csrf_token($_POST['csrf_token'])) {
    die('CSRF token validation failed!');
}
```

### Имплементация в проекта:

**Защитени форми:**
- Login форма (`login_forma.php`)
- Upload форма (`upload_image.php`)

**Файлове:**
- `db.php` - token генериране и валидация
- `check_login.php` - token проверка
- `upload_image.php` - token проверка

---

## 4. XSS Protection

### Какво е XSS?

**Cross-Site Scripting** - injection на malicious scripts в trusted websites.

### ❌ ГРЕШЕН Начин:

```php
// Direct output - UNSAFE!
echo $_GET['username'];
```

**Атака:**
```
URL: ?username=<script>alert('XSS')</script>
```

### ✅ ПРАВИЛЕН Начин:

```php
// Escape output
echo htmlspecialchars($_GET['username'], ENT_QUOTES, 'UTF-8');
```

**Smarty Templates:**

```smarty
{* Automatic escaping *}
{$username|escape}

{* Or use htmlspecialchars in PHP *}
```

### Имплементация в проекта:

- Всички user inputs се escape-ват преди output
- Smarty templates използват `|escape` modifier
- `explode.php` използва `htmlspecialchars()` за output

---

## 5. File Upload Security

### ❌ ОПАСНИ Практики:

```php
// 1. MIME type може да се подправи!
if ($_FILES['file']['type'] == 'image/jpeg') {
    // UNSAFE!
}

// 2. Използване на user filename
$filename = $_FILES['file']['name'];
move_uploaded_file($tmp, "uploads/$filename"); // DANGEROUS!

// 3. chmod 0777 - МНОГО ОПАСНО!
chmod($file, 0777);
```

### ✅ ПРАВИЛЕН Начин:

**1. Проверка на реално съдържание:**

```php
$image_info = getimagesize($temp_file);
if ($image_info === false) {
    die('Not a valid image!');
}

// Check MIME type from actual content
if (!in_array($image_info['mime'], ['image/jpeg', 'image/png', 'image/gif'])) {
    die('Invalid image type!');
}
```

**2. Безопасно име на файл:**

```php
function generate_safe_filename($original_filename) {
    $extension = strtolower(pathinfo($original_filename, PATHINFO_EXTENSION));

    // Whitelist
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($extension, $allowed)) {
        return false;
    }

    // Random filename
    $timestamp = date('YmdHis');
    $random = bin2hex(random_bytes(8));
    return "{$timestamp}_{$random}.{$extension}";
}
```

**3. Правилни permissions:**

```php
// Read/write for owner, read for others
chmod($file, 0644);
```

### Защо е важно?

Небезопасни file uploads могат да доведат до:
- **Remote Code Execution** - upload на PHP shell
- **Path Traversal** - overwrite на system files
- **XSS** - upload на HTML files със scripts
- **DoS** - upload на огромни файлове

### Имплементация в проекта:

**Файл:** `upload_image.php`

```php
// 1. Validate real content
if (!validate_image($userfile)) {
    die('Invalid image!');
}

// 2. Safe filename
$safe_filename = generate_safe_filename($userfile_name);

// 3. Safe permissions
chmod($upfile, 0644);
```

---

## 6. Path Traversal Protection

### Какво е Path Traversal?

Атака където зложелател използва `../` за достъп до файлове извън разрешената директория.

### ❌ УЯЗВИМ Код:

```php
// DANGEROUS!
$file = $_GET['file'];
include("pages/$file");
```

**Атака:**
```
?file=../../../../etc/passwd
Result: include("pages/../../../../etc/passwd")
```

### ✅ ЗАЩИТА:

**1. Валидация на path:**

```php
$allowed_dir = 'pics/';
$file_path = $_GET['src'];

// Remove null bytes
$file_path = str_replace(chr(0), '', $file_path);

// Check for path traversal attempts
if (strpos($file_path, '..') !== false) {
    die('Invalid path!');
}

// Verify file is in allowed directory
$real_path = realpath($file_path);
if (strpos($real_path, realpath($allowed_dir)) !== 0) {
    die('Access denied!');
}
```

### Имплементация в проекта:

**Файл:** `explode.php`

```php
// 1. Remove null bytes
$exploding_pic = str_replace(chr(0), '', $_GET['src']);

// 2. Check for traversal
if (strpos($exploding_pic, '..') !== false) {
    die('Invalid file path');
}

// 3. Verify directory
$real_path = realpath($exploding_pic);
if (strpos($real_path, realpath('pics/')) !== 0) {
    die('Access denied');
}
```

---

## 7. Session Security

### ❌ НЕБЕЗОПАСНИ Sessions:

```php
// Default session settings - NOT SECURE!
session_start();

// Storing passwords in cookies - VERY BAD!
setcookie('password', $hashed_password);
```

### ✅ СИГУРНИ Sessions:

```php
// Configure before session_start()
ini_set('session.cookie_httponly', 1);  // XSS protection
ini_set('session.cookie_secure', 1);     // HTTPS only
ini_set('session.cookie_samesite', 'Strict'); // CSRF protection
ini_set('session.use_strict_mode', 1);   // Session fixation protection

session_start();

// Regenerate ID after login
session_regenerate_id(true);
```

### Session Hijacking Prevention:

**Какво е session hijacking?**
- Зложелател краде session ID
- Влиза в акаунта без да знае паролата

**Защити:**
1. **httponly** - JavaScript не може да чете cookie
2. **secure** - Cookie се изпраща само през HTTPS
3. **samesite** - Cookie не се изпраща при cross-site requests
4. **regenerate_id** - Нов ID след login (защита от session fixation)

### Имплементация в проекта:

**Файл:** `db.php`

```php
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', 0); // 1 за production с HTTPS!
    ini_set('session.cookie_samesite', 'Strict');
    ini_set('session.use_strict_mode', 1);
}
```

**Файл:** `check_login.php`

```php
function set_session($username, $id_user) {
    session_start();
    session_regenerate_id(true); // Regenerate!
    $_SESSION['valid_user'] = $username;
    $_SESSION['valid_user_id'] = $id_user;
}
```

---

## 8. Error Handling

### ❌ INFORMATION DISCLOSURE:

```php
// НИКОГА не показвайте database errors!
$result = mysqli_query($link, $query) or die(mysqli_error($link));
```

**Изход при грешка:**
```
You have an error in your SQL syntax near 'SELECT * FROM users WHERE id='
```

**Това разкрива:**
- Database структурата
- Table/column имена
- Query syntax

### ✅ ПРАВИЛЕН Error Handling:

```php
// Log errors, show generic message
if ($result === false) {
    error_log('Database error: ' . mysqli_error($link));
    die('An error occurred. Please try again later.');
}
```

### Production Configuration:

```php
// php.ini or .htaccess
display_errors = Off
log_errors = On
error_log = /var/log/php_errors.log
```

### Имплементация в проекта:

Всички database операции:

```php
if ($stmt === false) {
    error_log('Prepare failed: ' . mysqli_error($link));
    die('An error occurred. Please try again later.');
}
```

---

## 9. Security Checklist

### ✅ Pre-Deployment Checklist:

#### Database Security
- [ ] Всички queries използват prepared statements
- [ ] Database user има минимални permissions (не root!)
- [ ] Database password е силна (16+ chars)
- [ ] Backup система е setup

#### Authentication
- [ ] Passwords са hashed с bcrypt
- [ ] Sessions използват secure settings
- [ ] Session ID се regenerate след login
- [ ] Remember me използва tokens (не password hashes!)

#### Input Validation
- [ ] Всички user inputs са validated
- [ ] File uploads са properly validated
- [ ] Path traversal е prevented
- [ ] CSRF tokens на всички форми

#### Output Security
- [ ] Всички outputs са escaped
- [ ] XSS protection е enabled
- [ ] Content-Type headers са правилни

#### Configuration
- [ ] `display_errors` е Off в production
- [ ] HTTPS е enabled (`secure` cookies)
- [ ] `.env` file НЕ е в Git
- [ ] Sensitive files са защитени (.htaccess)

#### Files & Directories
- [ ] `pics/` има правилни permissions (755)
- [ ] `templates_c/` има write permissions
- [ ] `.env` е в `.gitignore`
- [ ] Development files са изтрити (generate_password_hashes.php)

#### Headers & Security
- [ ] `X-Frame-Options: DENY`
- [ ] `X-Content-Type-Options: nosniff`
- [ ] `X-XSS-Protection: 1; mode=block`
- [ ] Content-Security-Policy е configured

### 🔍 Security Testing

**Test за:**
1. SQL Injection - опитайте `' OR '1'='1`
2. XSS - опитайте `<script>alert('XSS')</script>`
3. CSRF - направете request без token
4. Path Traversal - опитайте `../../../etc/passwd`
5. File Upload - опитайте да upload-нете `.php` файл

---

## 📖 Ресурси

- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [PHP Security Guide](https://www.phptherightway.com/#security)
- [Mozilla Web Security](https://infosec.mozilla.org/guidelines/web_security)
- [Prepared Statements](https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php)
- [Password Hashing](https://www.php.net/manual/en/function.password-hash.php)

---

## 🐛 Reporting Security Issues

Ако откриете security vulnerability:

1. **НЕ** отваряйте public issue
2. Изпратете email на: security@example.com
3. Дайте детайли за vulnerability
4. Изчакайте отговор преди публично disclosure

---

**Remember:** Security е процес, не еднократно действие. Винаги stay updated с latest security practices!
