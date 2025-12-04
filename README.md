# PHP Course 2025

Учебни материали за курс по PHP програмиране.

## Важно

Хранилището съдържа **учебни примери**, които се използват за **образователни цели и експерименти**. Кодът демонстрира различни концепции и техники, но **НЕ е предназначен за директно използване в продукционна среда**.

Преди да използвате който и да е код в реален проект:
- Прегледайте и адаптирайте кода според вашите нужди
- Добавете подходяща валидация и error handling
- Конфигурирайте правилно средата за сигурност
- Тествайте задълбочено всички функционалности

## Структура

```
php-course-2025/
│
├── week-9-php-mysql-login/       # MySQL + PHP Login система
│   ├── procedural/               # Процедурен подход
│   ├── oop/                      # Обектно-ориентиран подход
│   └── pdo/                      # PDO подход
│
├── week-10-php-mysql-smarty/     # Smarty Template Engine
│   ├── smarty_lekcia_basic/      # Най-съкратен вариант на използване на Smarty
│   ├── smarty_lekcia_inheritance/# Пълен пример с използване на наследяване на шаблони
│   └── smarty_lekcia/            # Пълен пример с присвояване на променливи за шаблоните 
│
├── week-11-php-mysql-smarty-security/  # Security практики
│   └── src/                      # OOP класове за сигурност
│       ├── Auth/                 # Автентикация
│       ├── Database/             # Database connection
│       ├── FileUpload/           # Сигурно качване на файлове
│       └── Security/             # CSRF защита
│
└── week-12-clean-code/           # Clean Code принципи
    └── src/
        ├── Contracts/            # Интерфейси
        ├── Entities/             # Domain обекти
        ├── ValueObjects/         # Value Objects
        ├── Exceptions/           # Custom exceptions
        ├── Services/             # Бизнес логика
        └── Infrastructure/       # Repositories, Database
```

## Съдържание по седмици

### Week 9: PHP + MySQL Login
Основи на работата с MySQL в PHP - три различни подхода:
- **Procedural** - класически процедурен стил с `mysqli_*` функции
- **OOP** - обектно-ориентиран подход с `mysqli` класа
- **PDO** - PHP Data Objects за database abstraction

### Week 10: Smarty Template Engine
Разделяне на логика и презентация:
- Основен синтаксис на Smarty
- Template inheritance (наследяване на шаблони)
- Работа с променливи, цикли и условия

### Week 11: Security Best Practices
Сигурност в PHP приложения:
- Password hashing с `password_hash()` / `password_verify()`
- SQL Injection защита с prepared statements
- CSRF токени
- XSS защита
- Сигурно качване на файлове

### Week 12: Clean Code Principles
Принципи за чист код (Robert C. Martin):
- SOLID принципи
- Repository Pattern
- Dependency Injection
- Value Objects
- Named Constructors за Exceptions

## Изисквания

- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.3+
- Composer
- Apache/Nginx

## Инсталация

```bash
# Clone
git clone https://github.com/ivanOgnyanov/php-course-2025.git

# За всяка седмица с composer.json:
cd week-XX-folder
composer install
cp .env.example .env  # ако има
```

## Лиценз

Този код е предназначен за образователни цели.
