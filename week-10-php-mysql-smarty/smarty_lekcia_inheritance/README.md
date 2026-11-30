# Сайт за снимки със Smarty

Подход 2 - наследяване на шаблони: всяка страница наследява `layout.tpl` с `{extends}` и предефинира блоковете си. Основен шаблон: `templates/layout.tpl`.

Кодът е към лекцията „Система за шаблони Smarty“.

## Подготовка (веднъж)

1. Като `root` изпълнете `database.sql` - в phpMyAdmin (раздел SQL, без избрана база) или от командния ред:
   ```
   mysql -u root -p -e "source database.sql"
   ```
   Скриптът създава отделна база `smarty_gallery` с таблиците `users`, `photos` и `remember_tokens`, демонстрационен потребител и акаунта `gallery_app`. Базите от предишните седмици не се променят. Двете папки (`smarty_lekcia_basic/` и `smarty_lekcia_inheritance/`) използват една и съща база - скриптът се изпълнява само веднъж.
2. В тази папка инсталирайте Smarty 5:
   ```
   composer update
   ```
3. Отворете `index.php` в браузъра и влезте с **demo** / **Demo-2026!** или се регистрирайте.

Изисква PHP 8.2+ (`execute_query`) и разширението GD (за `explode.php`).

## Файлове

| Файл | Роля |
|---|---|
| `smarty.php` | функцията `createSmarty()` - директории и автоматично екраниране на едно място |
| `index.php` → `home.tpl` | начална страница |
| `upload_image.php` → `add_img.tpl` | качване на снимка; съобщението се показва с `{if}` |
| `photo_upload.php` | `saveUploadedPhoto()` - проверка и запис на качената снимка |
| `list_pics.php` → `list_pics.tpl` | снимките на потребителя с `{foreach}` / `{foreachelse}` |
| `list_pics2.php` → `list_pics2.tpl` + `jquery.tpl` | същият списък с jQuery ефекти, `@iteration`, `@total` |
| `explode.php` | разрязва снимка на парчета (AJAX) - само снимки на влезлия потребител |
| `nova.php` → `nova.tpl` | нова страница за 2 минути |
| `header.tpl`, `menu.tpl`, `footer.tpl` | общите части |
| `database.sql` | цялата база `smarty_gallery` |
| `auth.php`, `check_login.php`, `logout.php`, `login_forma.php`, `register.php`, `remember.php`, `db.php`, `config.php` | входът и връзката с базата - както в `week-9-php-mysql-login/secure/`, но за базата `smarty_gallery` |

Снимките се записват в `pics/` на тази папка, а пътят - в таблицата `photos`. Двете папки ползват една база, затова снимка, качена от другата папка, се вижда в списъка, но файлът ѝ не е тук.
