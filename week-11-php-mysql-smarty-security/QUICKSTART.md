# Quick Start Guide - Week 11 Secure Gallery

## 5-Minute Setup

### Step 1: Install Dependencies (1 min)
```bash
cd week-11-php-mysql-smarty-security
composer install
```

### Step 2: Configure Environment (1 min)
```bash
cp .env.example .env
```

Редактирайте `.env`:
```env
DB_HOST=localhost
DB_USER=root
DB_PASS=           # Your MySQL password
DB_NAME=lekcii
```

### Step 3: Create Database (1 min)
```bash
mysql -u root -p < database.sql
```

Или през phpMyAdmin:
1. Отворете http://localhost/phpmyadmin
2. Import → Choose `database.sql`

### Step 4: Set Permissions (30 sec)
```bash
chmod 755 pics/ templates_c/ cache/
```

### Step 5: Access Application (30 sec)
Отворете браузър:
```
http://localhost/week-11-php-mysql-smarty-security/
```

**Login credentials:**
- Username: `admin`
- Password: `admin123`

---

## What You Get

✅ Secure login system (bcrypt passwords)
✅ CSRF protection on all forms
✅ Secure file upload (multi-layer validation)
✅ XSS protection (automatic escaping)
✅ Session security (regeneration + timeouts)
✅ Modern OOP architecture (PSR-4)
✅ Clean code with Smarty templates

---

## Common Issues

### "Composer not found"
```bash
# Install Composer
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php
php -r "unlink('composer-setup.php');"
sudo mv composer.phar /usr/local/bin/composer
```

### "Permission denied" on directories
```bash
# Fix permissions
sudo chown -R www-data:www-data pics/ templates_c/ cache/
chmod 755 pics/ templates_c/ cache/
```

### "Database connection failed"
1. Check MySQL is running: `sudo systemctl status mysql`
2. Verify credentials in `.env`
3. Test connection: `mysql -u root -p`

### "Class not found" errors
```bash
# Regenerate autoload
composer dump-autoload
```

---

## Next Steps

1. 📖 Read [SECURITY_IMPROVEMENTS.md](SECURITY_IMPROVEMENTS.md) for detailed security analysis
2. 🔍 Compare with Week 9 code to see improvements
3. 💻 Try the homework exercises in [README.md](README.md)
4. 🧪 Test the security features

---

## Test It Works

### 1. Login Test
- Go to login page
- Enter `admin` / `admin123`
- Should redirect to gallery

### 2. Upload Test
- Upload a JPG/PNG/GIF image
- Should show "Файлът беше качен успешно!"
- Image should display in gallery

### 3. Security Test
- Try to upload a `.php` file
- Should fail with "Not a valid image"

---

**Ready to code! 🚀**
