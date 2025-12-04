# 🚀 Quick Start Guide

## За Студенти - Бързо Стартиране

### 📋 Предпоставки

✅ XAMPP инсталиран и стартиран
✅ Composer вече е изпълнен (`composer update` завършен)

---

## 1️⃣ Създаване на Базата Данни

### Отворете phpMyAdmin:
```
http://localhost/phpmyadmin
```

### Създайте базата данни:
```sql
CREATE DATABASE lekcii CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Импортирайте схемата:
1. Изберете базата `lekcii`
2. Кликнете на **Import**
3. Изберете файла `lekcii_updated.sql`
4. Кликнете **Go**

---

## 2️⃣ Генериране на Пароли

### Отворете в браузъра:
```
http://localhost/smarty_lekcia/generate_password_hashes.php
```

### Копирайте SQL заявките и ги изпълнете в phpMyAdmin:
```sql
UPDATE users SET upassenc = '$2y$10$...' WHERE uname = 'ivan';
UPDATE users SET upassenc = '$2y$10$...' WHERE uname = 'petr';
```

### ⚠️ ВАЖНО: Изтрийте файла след използване!
```
Изтрийте: generate_password_hashes.php
```

---

## 3️⃣ Отворете Приложението

### Главна страница:
```
http://localhost/smarty_lekcia/
```

Ще бъдете пренасочени към login страницата.

---

## 4️⃣ Влезте в Системата

### Тестови акаунти:

**Акаунт 1:**
- Username: `ivan`
- Password: `123`

**Акаунт 2:**
- Username: `petr`
- Password: `321`

---

## ✅ Готово!

След успешен login ще видите:
- 🏠 **Начало** - Welcome страница с features
- 📤 **Качи снимка** - Upload форма
- 🖼️ **Списък снимки** - Основна галерия
- ✨ **Списък снимки (Drag)** - Галерия с drag & drop

---

## 🐛 Ако Нещо Не Работи

### Проверка 1: Apache и MySQL стартирани?
Отворете XAMPP Control Panel и проверете дали Apache и MySQL са в **Running** статус.

### Проверка 2: Базата данни създадена?
```sql
-- В phpMyAdmin изпълнете:
SHOW DATABASES LIKE 'lekcii';
```

### Проверка 3: Паролите генерирани?
```sql
-- Проверете дали има hash-ове:
SELECT id, uname, LEFT(upassenc, 20) FROM users;
```

Трябва да видите hash-ове започващи с `$2y$10$...`

### Проверка 4: Permissions на директории?
```bash
# Windows - не е нужно
# Linux/Mac:
chmod 755 pics/
chmod 755 templates_c/
chmod 755 cache/
```

### Проверка 5: PHP грешки?
Проверете в:
```
C:\xampp\apache\logs\error.log
```

---

## 📚 Допълнителна Информация

- **Пълна документация**: Вижте `README.md`
- **Security обяснения**: Вижте `SECURITY.md`
- **Composer грешки**: Изпълнете `composer update`

---

## 🎯 Често Срещани Проблеми

### "Access denied for user 'root'@'localhost'"
**Решение:** Проверете credentials в `.env` файла

### "Table 'lekcii.users' doesn't exist"
**Решение:** Импортирайте `lekcii_updated.sql` в phpMyAdmin

### "Call to undefined function password_hash()"
**Решение:** PHP версията е твърде стара (нужна е 7.4+)

### Снимките не се качват
**Решение:** Създайте директория `pics/` ако не съществува

### CSS не се зарежда
**Решение:** Проверете дали `style.css` файлът съществува

---

**Успех с обучението! 🎓**
