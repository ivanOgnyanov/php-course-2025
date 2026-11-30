# Сайт за снимки - защитена версия

Сайтът от седмица 10 (`smarty_lekcia_inheritance`), допълнен с мерките от лекцията „Сигурност в PHP приложения“.

## Подготовка (веднъж)

1. Като `root` изпълнете `database.sql` - в phpMyAdmin (раздел SQL, без избрана база) или от командния ред:
   ```
   mysql -u root -p -e "source database.sql"
   ```
   Скриптът създава базата `secure_gallery`, двама демонстрационни потребители и акаунта `secure_gallery_app`.
2. Копирайте `.env.example` като `.env` и попълнете `DB_PASS` с паролата от `CREATE USER` в `database.sql`.
3. В тази папка инсталирайте Smarty 5:
   ```
   composer update
   ```
4. Отворете `http://localhost/php-course-2025/week-11-php-mysql-smarty-security/secure/public/`
   и влезте с **demo** / **Demo-Gallery-2026** или **admin** / **Admin-Gallery-2026**.

Изисква PHP 8.2+ и разширението GD.

### Публичната папка

На истински сървър `DocumentRoot` сочи към `public/` и всичко останало (`src/`, `templates/`, `.env`, `logs/`, `vendor/`)
е недостъпно от браузъра. В XAMPP това се прави с VirtualHost в `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

```apache
<VirtualHost *:80>
    ServerName gallery.localhost
    DocumentRoot "C:/xampp/htdocs/php-course-2025/week-11-php-mysql-smarty-security/secure/public"
</VirtualHost>
```

След рестарт на Apache сайтът е на `http://gallery.localhost/`. Ако сайтът се отваря през `htdocs`,
файлът `.htaccess` в тази папка забранява достъпа до всичко извън `public/` - опитайте
`.../secure/.env` и `.../secure/src/db.php` в браузъра.

## Какво е добавено спрямо седмица 10

| Мярка | Файл | Лекция |
|---|---|---|
| публична папка, `.env` извън нея, `.htaccess` | `public/`, `.env.example`, `.htaccess` | A02 |
| грешки в браузъра само при `APP_DEBUG=true`, иначе в `logs/php_errors.log` | `src/errors.php` | A02 |
| HTTP заглавия: CSP, `nosniff`, `Referrer-Policy`, HSTS при HTTPS | `src/security.php` | A02 |
| JavaScript в отделен файл - CSP забранява вградените скриптове | `public/js/gallery.js` | A02, XSS |
| забрана за изпълнение на PHP в папката за качени файлове | `public/pics/.htaccess` | A02 |
| CSRF токен във всяка форма; изходът е POST | `src/security.php`, `templates/menu.tpl` | CSRF |
| роли и страница само за администратори | `src/auth.php` (`requireRole`), `public/admin.php` | A01 |
| проверка на собствеността на снимката | `public/explode.php` | A01 |
| до 5 неуспешни опита за вход за 15 минути от IP адрес | `src/login_attempts.php` | A07 |
| едно съобщение и еднакво време при грешно име или парола | `public/check_login.php` | A07 |
| пароли от поне 15 символа, черен списък, без изисквания за видове символи | `src/passwords.php`, `data/common-passwords.txt` | A07 |
| `password_needs_rehash` при вход | `public/check_login.php` | A07 |
| настройки на сесията, собствено име на бисквитката, изход след 30 минути без действие (по-строгият вариант - заради администраторския панел) | `src/session.php` | A07 |
| журнал на събитията по сигурността (без пароли и токени) | `logs/security.log`, `public/admin.php` | A09 |
| при неуловена грешка - общо съобщение, подробности в лога | `src/errors.php` | A10 |
| акаунт на базата само с `SELECT, INSERT, UPDATE, DELETE` | `database.sql` | A05 |

## Файлове

```
secure/
├── public/              ← единствената папка, достъпна от браузъра
│   ├── index.php, login_forma.php, check_login.php, logout.php, register.php
│   ├── upload_image.php, list_pics.php, list_pics2.php, explode.php, admin.php
│   ├── js/gallery.js, style.css, login.css, jquery*.js, police.jpg
│   └── pics/            ← качените снимки (.htaccess забранява PHP)
├── src/                 ← bootstrap.php и функциите на приложението
├── templates/           ← Smarty шаблоните
├── data/                ← черният списък с пароли
├── logs/                ← php_errors.log, security.log
├── templates_c/, cache/ ← създават се от Smarty
├── .env.example, .htaccess, composer.json, database.sql
```

Всяка страница започва с `require_once __DIR__ . '/../src/bootstrap.php';` - той зарежда `.env`, настройва
грешките, изпраща заглавията за сигурност, стартира сесията и създава `$mysqli`.
