# Week 11: Secure Image Gallery with Smarty

Production-ready PHP приложение с модерни security практики и OOP архитектура.

## 🎯 Цел на проекта

Това приложение демонстрира как да се преобразува **несигурен код** (Week 9) в **production-ready приложение** (Week 11) със:
- Модерна OOP архитектура
- Clean code principles
- Best practices

## 🔒 Security Features

- ✅ **Password hashing** с bcrypt
- ✅ **SQL Injection** защита (PDO + prepared statements)
- ✅ **CSRF Protection** (secure tokens)
- ✅ **XSS Protection** (automatic escaping)
- ✅ **Session Fixation** защита (session regeneration)
- ✅ **Secure File Upload** (multi-layer validation)
- ✅ **Path Traversal** защита (generated filenames)
- ✅ **Proper Permissions** (chmod 0644)
- ✅ **Error Handling** (no SQL error disclosure)
- ✅ **Environment Config** (.env files)

## 📁 Структура на проекта

```
week-11-php-mysql-smarty-security/
├── src/                        # Application classes
│   ├── Auth/
│   │   └── Auth.php           # Authentication logic
│   ├── Database/
│   │   └── Connection.php     # Database connection (Singleton)
│   ├── FileUpload/
│   │   └── ImageUpload.php    # Secure file upload
│   └── Security/
│       └── CSRF.php           # CSRF protection
├── templates/                  # Smarty templates
│   └── index.tpl
├── pics/                       # Uploaded images
├── cache/                      # Smarty cache
├── templates_c/                # Compiled templates
├── bootstrap.php               # Application bootstrap
├── composer.json               # Dependencies
├── .env.example                # Environment config template
├── database.sql                # Database schema
├── index.php                   # Main page
├── login_forma.php             # Login form
├── check_login.php             # Login processing
├── logout.php                  # Logout
└── SECURITY_IMPROVEMENTS.md    # Detailed security analysis
```

## 🚀 Quick Start

### Prerequisites
- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.3+
- Composer
- Apache/Nginx with mod_rewrite

### Installation

```bash
# 1. Clone или копирайте папката
cd week-11-php-mysql-smarty-security

# 2. Install Composer dependencies
composer install

# 3. Configure environment
cp .env.example .env
# Редактирайте .env с вашите database credentials

# 4. Create database and tables
mysql -u root -p < database.sql

# 5. Set directory permissions (Linux)
chmod 755 pics/ templates_c/ cache/

# 6. Access in browser
http://localhost/week-11-php-mysql-smarty-security/
```

### Default Login Credentials
- **Username**: `admin`
- **Password**: `admin123`

## 📋 Configuration (.env)

```env
# Database
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=lekcii

# Application
APP_ENV=development
APP_DEBUG=true

# Security
APP_KEY=change-this-to-random-32-char-string

# Session
SESSION_LIFETIME=7200
SESSION_SECURE=false  # Set to true in production with HTTPS
SESSION_SAMESITE=Strict

# File Upload
UPLOAD_MAX_SIZE=10485760  # 10 MB
ALLOWED_EXTENSIONS=jpg,jpeg,png,gif
```

## 🧪 Testing Security Features

### Test CSRF Protection
Опитайте да submit-нете форма без CSRF token:
```bash
curl -X POST http://localhost/.../check_login.php \
  -d "user=admin&pass=admin123"
```
✅ Трябва да redirect-не с error

### Test File Upload Security
Опитайте да качите PHP file като image:
1. Създайте `malicious.php.jpg`:
   ```php
   <?php system($_GET['cmd']); ?>
   ```
2. Upload през формата
3. ✅ Трябва да fail-не с "Not a valid image"

### Test XSS Protection
Quality файл с име: `test.jpg' onerror='alert(1)`
✅ Output трябва да е escaped: `test.jpg&#039; onerror=&#039;alert(1)`

## 📚 Learning Resources

### Key Files to Study:
1. **[src/Auth/Auth.php](src/Auth/Auth.php)** - Modern authentication
2. **[src/FileUpload/ImageUpload.php](src/FileUpload/ImageUpload.php)** - Secure file upload
3. **[src/Security/CSRF.php](src/Security/CSRF.php)** - CSRF protection
4. **[bootstrap.php](bootstrap.php)** - Application initialization
5. **[SECURITY_IMPROVEMENTS.md](SECURITY_IMPROVEMENTS.md)** - Detailed security analysis

### Compare with Previous Versions:
- **Week 9**: `../week-9-php-mysql-login/` - Baseline (with security issues)
- **Week 10**: `../week-10-php-mysql-smarty/` - Partial improvements
- **Week 11**: This folder - Production-ready

## 🎓 Homework Exercises

### Beginner Level:
1. ✏️ Добавете email field в users таблицата
2. ✏️ Добавете "Forgot Password" функционалност
3. ✏️ Имплементирайте image deletion feature

### Intermediate Level:
4. ✏️ Добавете Rate Limiting class (max 5 login attempts per 15 min)
5. ✏️ Имплементирайте Remember Me с database tokens
6. ✏️ Добавете automatic image resize преди запис

### Advanced Level:
7. ✏️ Имплементирайте 2FA (Two-Factor Authentication)
8. ✏️ Добавете Security Headers (CSP, X-Frame-Options, HSTS)
9. ✏️ Създайте Admin panel с user management

## 🔧 Troubleshooting

### "Class not found" errors
```bash
# Regenerate autoload files
composer dump-autoload
```

### Permission denied errors
```bash
# Set proper permissions
chmod 755 pics/ templates_c/ cache/
chown -R www-data:www-data pics/ templates_c/ cache/
```

### Session errors
```bash
# Check session directory permissions
ls -la /var/lib/php/sessions/
```

### Database connection errors
1. Check MySQL is running: `sudo systemctl status mysql`
2. Verify credentials in `.env`
3. Check user has permissions: `GRANT ALL ON lekcii.* TO 'root'@'localhost';`

## 🐛 Common Mistakes to Avoid

### ❌ DON'T:
```php
// DON'T use MD5 for passwords
$hash = md5($password);

// DON'T trust MIME type only
if ($_FILES['file']['type'] == 'image/jpeg') { ... }

// DON'T use user input in filenames
$filename = $_FILES['file']['name'];

// DON'T show SQL errors to users
die('SQL Error: ' . $e->getMessage());

// DON'T hardcode credentials
$password = 'admin123';
```

### ✅ DO:
```php
// DO use password_hash()
$hash = password_hash($password, PASSWORD_DEFAULT);

// DO validate real content
$imageInfo = getimagesize($file);

// DO generate safe filenames
$filename = bin2hex(random_bytes(16)) . '.jpg';

// DO log errors, show generic messages
error_log($e->getMessage());
die('An error occurred');

// DO use environment variables
$password = $_ENV['DB_PASS'];
```

## 📊 Performance Tips

### Enable OPcache (production):
```ini
; php.ini
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=10000
```

### Database Indexing:
```sql
-- Add indexes for faster queries
CREATE INDEX idx_user_id ON users_pics(id_user);
CREATE INDEX idx_username ON users(uname);
```

### Smarty Caching:
```php
$smarty->setCaching(Smarty::CACHING_LIFETIME_CURRENT);
$smarty->setCacheLifetime(3600);
```

## 🌟 Production Checklist

Before deploying to production:

- [ ] Change `APP_ENV=production` in `.env`
- [ ] Set `APP_DEBUG=false`
- [ ] Generate strong `APP_KEY`
- [ ] Enable `SESSION_SECURE=true` (requires HTTPS)
- [ ] Set proper file permissions (755/644)
- [ ] Enable HTTPS with valid SSL certificate
- [ ] Configure firewall rules
- [ ] Set up automated backups
- [ ] Enable error logging
- [ ] Add security headers
- [ ] Implement rate limiting
- [ ] Set up monitoring

## 🤝 Contributing

Този проект е учебен материал. Предложения за подобрения са добре дошли!

## 📄 License

MIT License - free to use for educational purposes

## 👨‍🏫 About

Създаден за PHP Course 2025 - Week 11
Демонстрира production-ready security practices

---

**⚠️ IMPORTANT SECURITY NOTE:**
Този код е production-ready, но винаги правете проверки преди да качите кода в реална среда!


