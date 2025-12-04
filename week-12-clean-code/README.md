# Week 12: Clean Code Principles

Този проект е рефакториран вариант на Week 11 (Secure Image Gallery), който демонстрира **Clean Code** принципите на Robert C. Martin.

## Какво е Clean Code?

Clean Code е код, който е:
- **Лесен за четене** - друг разработчик може да го разбере бързо
- **Лесен за поддръжка** - промените не създават неочаквани проблеми
- **Лесен за тестване** - всяка част може да се тества изолирано
- **Самодокументиращ се** - имената обясняват какво прави кодът

---

## Приложени Clean Code Принципи

### 1. Meaningful Names (Смислени имена)

**Week 11 (преди):**
```php
$user['uname']
$user['upassenc']
function dd(...$vars)
```

**Week 12 (след):**
```php
$user->getUsername()
$user->getPasswordHash()
// Премахнати "магически" функции като dd()
```

**Защо?** Имената трябва да разкриват намерението. `getPasswordHash()` е по-ясно от `upassenc`.

---

### 2. Single Responsibility Principle (SRP)

Всеки клас има **една причина да се промени**.

**Week 11:** `Auth.php` съдържаше:
- Автентикация
- Сесийна логика
- Валидация
- Директен достъп до база данни

**Week 12:** Разделено на:

| Клас | Отговорност |
|------|-------------|
| `AuthenticationService` | Само автентикация |
| `UserRepository` | Само достъп до потребители в БД |
| `Credentials` (Value Object) | Само валидация на входни данни |
| Session handling | В `bootstrap.php` |

```
src/
├── Services/
│   └── AuthenticationService.php    # Бизнес логика за автентикация
├── Infrastructure/
│   └── Repositories/
│       └── MySqlUserRepository.php  # Достъп до данни
└── ValueObjects/
    └── Credentials.php              # Валидация на входни данни
```

---

### 3. Dependency Inversion Principle (DIP)

**Високонивовите модули не трябва да зависят от ниско-нивовите. И двата трябва да зависят от абстракции.**

**Week 11:**
```php
class Auth {
    public function __construct() {
        // Директно създава Connection - твърда зависимост!
        $this->pdo = Connection::getInstance()->getPdo();
    }
}
```

**Week 12:**
```php
// Интерфейс (абстракция)
interface UserRepositoryInterface {
    public function findByUsername(string $username): ?User;
}

// Service зависи от интерфейс, не от конкретна имплементация
class AuthenticationService implements AuthenticatorInterface {
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}
}
```

**Защо?** Можем лесно да заменим MySQL с PostgreSQL, Redis, или mock за тестове.

---

### 4. Interface Segregation Principle (ISP)

**Малки, фокусирани интерфейси вместо един голям.**

```php
// Лош пример - един голям интерфейс
interface DatabaseInterface {
    public function findUser($id);
    public function saveUser($user);
    public function findImage($id);
    public function saveImage($image);
    public function generateToken();
    // ... още 20 метода
}

// Добър пример - Week 12
interface UserRepositoryInterface {
    public function findById(int $id): ?User;
    public function findByUsername(string $username): ?User;
    public function save(User $user): bool;
}

interface ImageRepositoryInterface {
    public function findByUserId(int $userId): array;
    public function save(Image $image): bool;
    public function delete(int $imageId): bool;
}
```

---

### 5. Value Objects

**Обекти, които представят стойност и са immutable.**

**Week 11:**
```php
$username = trim($_POST['user']);
$password = $_POST['pass'];
// Валидацията е разпръсната навсякъде
```

**Week 12:**
```php
final readonly class Credentials {
    private function __construct(
        private string $username,
        private string $password,
    ) {}

    public static function fromInput(string $username, string $password): self {
        $username = trim($username);
        self::validateUsername($username);  // Валидация на едно място
        self::validatePassword($password);
        return new self($username, $password);
    }
}
```

**Защо?**
- Валидацията е на едно място
- Обектът винаги е в валидно състояние
- Immutable = по-малко бъгове

---

### 6. Named Constructors за Exceptions

**Week 11:**
```php
throw new PDOException('Database connection error. Please contact administrator.');
```

**Week 12:**
```php
final class AuthenticationException extends DomainException {
    public static function invalidCredentials(): self {
        return new self(
            'Authentication failed: invalid credentials',  // За лог
            'Грешно потребителско име или парола'          // За потребител
        );
    }

    public static function sessionExpired(): self {
        return new self(
            'Authentication failed: session expired',
            'Сесията ви изтече. Моля, влезте отново.'
        );
    }
}

// Използване - самодокументиращо се:
throw AuthenticationException::invalidCredentials();
```

**Защо?**
- По-четимо от `throw new Exception('error code 1')`
- Разделя техническо съобщение от потребителско
- Лесно за търсене в кода

---

### 7. Guard Clauses (Ранни return-и)

**Week 11:**
```php
public function upload(array $file): string|false {
    if (!$this->validateUploadError($file['error'])) {
        return false;
    } else {
        if (!$this->validateFileSize($file['size'])) {
            $this->error = 'Файлът е твърде голям';
            return false;
        } else {
            // ... още вложени if-ове
        }
    }
}
```

**Week 12:**
```php
public function upload(UploadedFile $file): string {
    $this->validateNoUploadError($file);    // Хвърля exception при грешка
    $this->validateFileSize($file);
    $this->validateExtension($file);
    $this->validateImageContent($file);

    // Ако стигнем дотук - всичко е OK
    $destination = $this->generateDestinationPath($file);
    $this->moveFile($file, $destination);

    return $destination;
}
```

**Защо?** По-плосък код, по-лесен за четене.

---

### 8. Repository Pattern

**Абстрахира достъпа до данни от бизнес логиката.**

```
┌─────────────────┐     ┌──────────────────────┐     ┌─────────────┐
│ Authentication  │────▶│ UserRepository       │────▶│  Database   │
│ Service         │     │ Interface            │     │             │
└─────────────────┘     └──────────────────────┘     └─────────────┘
                               ▲
                               │ implements
                        ┌──────┴───────┐
                        │ MySqlUser    │
                        │ Repository   │
                        └──────────────┘
```

**Ползи:**
- Бизнес логиката не знае нищо за MySQL
- Лесна смяна на база данни
- Лесно тестване с mock repository

---

### 9. Thin Controllers

**Week 11:** `index.php` съдържа 82 реда с:
- Автентикация
- CSRF валидация
- File upload логика
- Database queries
- Smarty конфигурация

**Week 12:** `public/index.php`:
```php
// Инициализация
$container = Container::getInstance();
$auth = $container->getAuthenticator();

// Проверка за автентикация
$user = $auth->getCurrentUser();
if ($user === null) {
    redirect('login.php');
}

// Делегиране към service
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handleImageUpload($container, $user);
}

// Render
$images = $gallery->getUserImages($user);
renderGalleryView($user, $images, $csrf);
```

---

### 10. Dependency Injection Container

**Централизирано създаване на обекти:**

```php
final class Container {
    public function getAuthenticator(): AuthenticatorInterface {
        return $this->resolve('authenticator', fn() => new AuthenticationService(
            $this->getUserRepository(),
            (int) ($_ENV['SESSION_LIFETIME'] ?? 7200)
        ));
    }
}
```

**Ползи:**
- Всички зависимости на едно място
- Lazy loading (създава само когато е нужно)
- Лесна конфигурация

---

## Структура на проекта

```
week-12-clean-code/
├── public/                      # Web-достъпни файлове
│   ├── index.php               # Thin controller за галерия
│   ├── login.php               # Login страница
│   ├── authenticate.php        # Login handler
│   ├── logout.php              # Logout handler
│   └── style.css
│
├── src/
│   ├── Contracts/              # Интерфейси (абстракции)
│   │   ├── AuthenticatorInterface.php
│   │   ├── UserRepositoryInterface.php
│   │   ├── ImageRepositoryInterface.php
│   │   ├── FileUploaderInterface.php
│   │   └── TokenGeneratorInterface.php
│   │
│   ├── Entities/               # Domain обекти
│   │   ├── User.php
│   │   └── Image.php
│   │
│   ├── ValueObjects/           # Immutable стойностни обекти
│   │   ├── Credentials.php
│   │   └── UploadedFile.php
│   │
│   ├── Exceptions/             # Custom exceptions
│   │   ├── DomainException.php
│   │   ├── AuthenticationException.php
│   │   ├── ValidationException.php
│   │   ├── FileUploadException.php
│   │   └── DatabaseException.php
│   │
│   ├── Services/               # Бизнес логика
│   │   ├── AuthenticationService.php
│   │   ├── CsrfTokenService.php
│   │   ├── ImageUploadService.php
│   │   └── GalleryService.php
│   │
│   ├── Infrastructure/         # Имплементации
│   │   ├── Database/
│   │   │   └── DatabaseConnection.php
│   │   └── Repositories/
│   │       ├── MySqlUserRepository.php
│   │       └── MySqlImageRepository.php
│   │
│   └── Http/                   # HTTP helpers
│       ├── Container.php
│       └── FlashMessage.php
│
├── templates/                  # Smarty templates
│   ├── login.tpl
│   └── gallery.tpl
│
├── storage/                    # Runtime files
│   ├── uploads/
│   ├── cache/
│   ├── compiled/
│   └── logs/
│
├── bootstrap.php              # Application bootstrap
├── composer.json
├── .env.example
└── database.sql
```

---

## Сравнение: Week 11 vs Week 12

| Аспект | Week 11 | Week 12 |
|--------|---------|---------|
| **Файлове** | Flat structure | Layered architecture |
| **Зависимости** | Твърдо закодирани | Dependency Injection |
| **Exceptions** | Generic messages | Named constructors |
| **Валидация** | Разпръсната | Value Objects |
| **Data access** | В бизнес логиката | Repository pattern |
| **Testability** | Трудно | Лесно (mock interfaces) |

---

## Quick Start

```bash
# 1. Install dependencies
composer install

# 2. Configure
cp .env.example .env

# 3. Create database
mysql -u root -p < database.sql

# 4. Access
http://localhost/week-12-clean-code/public/
```

**Login:** admin / admin123

---

## Homework

1. **Easy:** Добавете метод `findByEmail()` в `UserRepositoryInterface`
2. **Medium:** Имплементирайте Rate Limiting като отделен Service
3. **Advanced:** Напишете unit тестове за `AuthenticationService` с mock repository

---

## Ресурси

- [Clean Code](https://www.amazon.com/Clean-Code-Handbook-Software-Craftsmanship/dp/0132350882) - Robert C. Martin
- [SOLID Principles](https://en.wikipedia.org/wiki/SOLID)
- [PHP: The Right Way](https://phptherightway.com/)

---

**Week 12: Clean Code Principles - PHP Course 2025**
