# 📸 Instagram Gallery - Smarty Demo Project

Учебен проект за демонстрация на **Smarty Template Engine** с практики за подобряване на сигурността и респонсивен дизайн.

## 🎯 Цел на проекта

Този проект е създаден за **образователни цели** и демонстрира:
- ✅ Използване на Smarty 5.x template engine
- ✅ Модерни security практики (защита от SQL Injection, CSRF, XSS)
- ✅ Безопасно качване и съхранение на файлове
- ✅ Responsive design с CSS Grid и Flexbox
- ✅ Интеграция с jQuery 
- ✅ MVC-подобна структура без framework

## 🚀 Функционалности

- **Автентикация**: Secure login система с bcrypt password hashing
- **Галерия**: Преглед на качени изображения с модерен card layout
- **Upload**: Безопасно качване на изображения (JPG, PNG, GIF)
- **Drag & Drop**: jQuery UI интеграция за интерактивност
- **Responsive**: Mobile-first design за всички устройства

## 📋 Изисквания

- **PHP**: 7.4 или по-нова версия
- **MySQL/MariaDB**: 5.7+ (препоръчително 8.0+)
- **Composer**: За dependency management
- **Web Server**: Apache/Nginx с mod_rewrite
- **GD Library**: За image processing

## 🛠️ Инсталация

### 1. Клониране на проекта

```bash
# Ако използвате Git
git clone <repository-url> smarty_lekcia
cd smarty_lekcia

# Или просто копирайте файловете
```

### 2. Инсталиране на dependencies

```bash
composer install
```

### 3. Конфигурация на базата данни

**A. Създаване на базата данни:**

```bash
mysql -u root -p
```

```sql
CREATE DATABASE lekcii CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**B. Импортиране на schema:**

```bash
mysql -u root -p lekcii < lekcii_updated.sql
```

Или използвайте phpMyAdmin:
1. Отворете phpMyAdmin
2. Изберете базата `lekcii`
3. Import → `lekcii_updated.sql`

**C. Генериране на password hashes:**

Отворете в браузъра: `http://localhost/smarty_lekcia/generate_password_hashes.php`

Копирайте SQL заявките и ги изпълнете в phpMyAdmin.

**⚠️ ВАЖНО:** Изтрийте файла `generate_password_hashes.php` след използване!

### 4. Environment конфигурация

Копирайте `.env.example` като `.env`:

```bash
copy .env.example .env  # Windows
cp .env.example .env    # Linux/Mac
```

Редактирайте `.env` файла с вашите настройки:

```env
DB_HOST=localhost
DB_USER=root
DB_PASS=your_password_here
DB_NAME=lekcii
```

### 5. Permissions (Linux/Mac)

```bash
chmod 755 pics/
chmod 755 templates_c/
chmod 755 cache/
```

### 6. Готово!

Отворете в браузъра: `http://localhost/smarty_lekcia/`

**Тестови акаунти:**
- Username: `ivan` / Password: `123`
- Username: `petr` / Password: `321`

## 📁 Структура на проекта

```
smarty_lekcia/
├── index.php              # Главна страница
├── login_forma.php        # Login форма
├── check_login.php        # Автентикация
├── upload_image.php       # Upload на изображения
├── list_pics.php          # Основна галерия
├── list_pics2.php         # Галерия с drag & drop
├── explode.php            # Image processing
├── logout.php             # Изход от системата
├── db.php                 # Database & security functions
│
├── style.css              # Main CSS (CSS Grid, Flexbox)
├── style2.css             # Login page CSS
├── jquery.min.js          # jQuery 3.7.1
├── jquery-ui-*.js         # jQuery UI
│
├── templates/             # Smarty templates
│   ├── index.tpl          # Master layout
│   ├── header.tpl         # Header partial
│   ├── menu.tpl           # Navigation partial
│   ├── footer.tpl         # Footer partial
│   ├── home.tpl           # Home page content
│   ├── add_img.tpl        # Upload form
│   ├── list_pics.tpl      # Gallery view
│   ├── list_pics2.tpl     # Drag & drop gallery
│   └── jquery.tpl         # jQuery UI scripts
│
├── templates_c/           # Compiled templates (auto-generated)
├── cache/                 # Template cache
├── pics/                  # Uploaded images
├── vendor/                # Composer dependencies
│
├── .env                   # Environment config (DO NOT COMMIT!)
├── .env.example           # Template за .env
├── .gitignore             # Git ignore rules
├── composer.json          # PHP dependencies
├── lekcii_updated.sql     # Database schema
├── README.md              # Тази документация
└── SECURITY.md            # Security обяснения
```

## 🔒 Security Features

Този проект демонстрира **production-ready security практики**:

### ✅ SQL Injection Protection
- Prepared statements за всички database заявки
- Параметризирани queries с mysqli

### ✅ CSRF Protection
- Token-based CSRF validation
- Проверка във всички форми

### ✅ XSS Protection
- Output escaping с htmlspecialchars
- Smarty `|escape` modifier

### ✅ Secure Password Storage
- Bcrypt hashing с `password_hash()`
- Проверка с `password_verify()`
- Никога не се съхраняват plain text пароли

### ✅ Secure File Uploads
- MIME type validation
- Real content validation с `getimagesize()`
- Whitelist на разширения
- Случайни имена на файлове
- Path traversal protection

### ✅ Session Security
- `httponly` флаг (XSS protection)
- `samesite` флаг (CSRF protection)
- Session regeneration след login

**Вижте `SECURITY.md` за детайли.**

## 🎨 Design Features

### Modern CSS
- **CSS Variables** за лесна персонализация
- **CSS Grid** за layout
- **Flexbox** за компоненти
- **Responsive design** (mobile-first)
- **Smooth animations** и transitions

### Instagram-Inspired Design
- Gradient header
- Card-based gallery
- Hover effects
- Modern typography

## 📚 Smarty Features Demonstrated

- Template inheritance и nesting
- Partial templates (includes)
- Variable assignment и filters
- Loops (`{foreach}`) с `@iteration`, `@total`
- Conditionals (`{if}`)
- Template caching
- Escape modifiers за security

## 🧪 Testing

За тестване на проекта:

1. **Login системата**: Опитайте грешни credentials
2. **Upload**: Опитайте да качите non-image файл
3. **Gallery**: Качете няколко снимки
4. **Drag & Drop**: Тествайте jQuery UI функционалността
5. **Responsive**: Отворете на mobile device или resize browser

## ⚠️ Важни Забележки

### За Production Deployment

**НИКОГА НЕ качвайте този код директно в продукционна среда без:**

1. ✅ Да смените database credentials
2. ✅ Да enable HTTPS (`SESSION_SECURE=true`)
3. ✅ Да disable `APP_DEBUG`
4. ✅ Да изтриете `generate_password_hashes.php`
5. ✅ Да review `.env` файла
6. ✅ Да configure backup система
7. ✅ Да добавите rate limiting

### За Учебни Цели

Този проект е опростен за учебни цели. За реално production приложение:

- Използвайте **MVC framework** (Laravel, Symfony)
- Използвайте **ORM** (Eloquent, Doctrine)
- Добавете **testing suite** (PHPUnit)
- Имплементирайте **logging** (Monolog)
- Използвайте **dependency injection**
- Добавете **API layer** (RESTful/GraphQL)

## 📖 Ресурси за Учене

- [Smarty Documentation](https://www.smarty.net/docs/en/)
- [PHP Security Guide](https://www.phptherightway.com/#security)
- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [CSS Grid Guide](https://css-tricks.com/snippets/css/complete-guide-grid/)
- [MDN Web Docs](https://developer.mozilla.org/)

## 🤝 Contributing

За предложения и подобрения:
1. Fork проекта
2. Създайте feature branch
3. Commit промените
4. Push към branch
5. Отворете Pull Request


### За упражнение:

1. Добавете странициране към галерията
2. Имплементирайте изтриване на снимки
3. Добавете регистрация на потребител
4. Създайте администраторски панел
5. Добавете функционалност за преоразмеряване на снимки
6. Имплементирайте функция за търсене
7. Добавете image categories/tags

## 🐛 Известни проблеми

- jQuery UI е остаряла версия (запазена за съвместимост)
- Няма многоезичност
- Няма валидация в реално време на формите

**Изработено с ❤️ за образователни цели**

**Технологии:** PHP + Smarty + MySQL + jQuery
