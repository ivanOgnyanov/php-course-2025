<?php
/**
 * Скрипт за автентикация на потребители
 * ЗАБЕЛЕЖКА: Този файл демонстрира модерни security практики за защита от:
 * - SQL Injection атаки (чрез prepared statements)
 * - Brute force атаки (чрез password hashing)
 * - Session hijacking (чрез session regeneration)
 * - CSRF атаки (чрез CSRF tokens)
 */

include('db.php');

/**
 * Задава session променливи за автентикиран потребител
 * ЗАБЕЛЕЖКА: session_regenerate_id() предотвратява session fixation атаки
 */
function set_session($username, $id_user) {
    session_start();
    // Регенериране на session ID след успешен login - защита от session fixation
    session_regenerate_id(true);
    $_SESSION['valid_user'] = $username;
    $_SESSION['valid_user_id'] = $id_user;
}

/**
 * Създава remember-me token в базата данни
 * ЗАБЕЛЕЖКА: Използваме токени вместо пароли в cookies!
 */
function create_remember_token($user_id, $link) {
    $token = bin2hex(random_bytes(32));
    $token_hash = password_hash($token, PASSWORD_DEFAULT);

    // Тук трябва да имате таблица auth_tokens в базата (вижте обновената schema)
    // За простота на учебния пример, използваме само session

    // Запазване на token в cookie (само токена, НЕ паролата!)
    setcookie('remember_token', $token, [
        'expires' => time() + (30 * 24 * 60 * 60), // 30 дни
        'path' => '/',
        'httponly' => true,  // Защита от XSS
        'secure' => false,   // В production трябва да е true (за HTTPS)
        'samesite' => 'Strict' // Защита от CSRF
    ]);

    return $token_hash;
}

/**
 * LOGIN ПРОЦЕС - Форма за вход
 * ЗАБЕЛЕЖКА: Вижте как използваме prepared statements вместо директно вмъкване на променливи!
 */
if (isset($_POST['user']) && isset($_POST['pass'])) {
    // Валидиране на CSRF token
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        error_log('CSRF token validation failed for user: ' . $_POST['user']);
        header("Location: login_forma.php?err=2");
        exit;
    }

    $username = $_POST['user'];
    $password = $_POST['pass'];

    /**
     * ЗАЩИТА ОТ SQL INJECTION - Използваме prepared statements
     * ЗАБЕЛЕЖКА: Променливите НЕ се слагат директно в SQL заявката!
     * Вместо това използваме placeholders (?) и bind_param()
     */
    $stmt = mysqli_prepare($link, "SELECT id, uname, upassenc FROM users WHERE uname = ?");

    if ($stmt === false) {
        error_log('Prepare failed: ' . mysqli_error($link));
        header("Location: login_forma.php?err=1");
        exit;
    }

    // "s" означава "string" - типът на параметъра
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        /**
         * МОДЕРНА ПАРОЛА ПРОВЕРКА
         * ЗАБЕЛЕЖКА: password_verify() сравнява паролата с bcrypt hash
         * Много по-сигурно от старата PASSWORD() функция на MySQL!
         */
        if (password_verify($password, $row['upassenc'])) {
            // Успешен login
            set_session($row['uname'], $row['id']);

            // Remember me функционалност
            if (isset($_POST['remember_me'])) {
                create_remember_token($row['id'], $link);
            }

            mysqli_stmt_close($stmt);

            // Пренасочване към главната страница
            $host = $_SERVER['HTTP_HOST'];
            $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
            $extra = 'index.php';
            header("Location: http://$host$uri/$extra");
            exit;
        }
    }

    mysqli_stmt_close($stmt);

    // Неуспешен login - generic съобщение (не разкриваме дали username или password е грешен)
    error_log('Failed login attempt for user: ' . $username);
    $host = $_SERVER['HTTP_HOST'];
    $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
    $extra = 'login_forma.php?err=1';
    header("Location: http://$host$uri/$extra");
    exit;
}

/**
 * COOKIE-BASED AUTO-LOGIN
 * ЗАБЕЛЕЖКА: За простота, тази функционалност е опростена
 * В реална система трябва да имате отделна таблица auth_tokens
 */
if (isset($_COOKIE['remember_token']) && empty($_SESSION['valid_user'])) {
    // За учебни цели, тази функционалност е премахната
    // В production трябва да имате таблица auth_tokens със hashed tokens
}

if (!empty($_SESSION['valid_user'])){ //проверява дали е създадена сесийната променлива т.е. дали проверката е премината успешно

$host  = $_SERVER['HTTP_HOST'];//името на хоста от глобалния асоциативен масив $_SERVER
$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');//името на хоста от глобалния асоциативен масив $_SERVER
$extra = 'index.php';//файл към който да се извърши пренасочването
header("Location: http://$host$uri/$extra"); //пренасочване към скрипта за качване на файлове
exit;

}else
  {
    if (isset($username)) //ако е зададено име, но комбинацията име и парола е грешно
    {      
		$host  = $_SERVER['HTTP_HOST']; //името на хоста от глобалния асоциативен масив $_SERVER
		$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\'); //името на текущата директория
		$extra = 'login_forma.php?err=1'; //файл към който да се извърши пренасочването, като get параметър е подаден err със стойност 1		
		header("Location: http://$host$uri/$extra"); //пренасочване към login форма и код за грешка
		exit;	  
      
    }
    else
    {
      //при опит за директен достъп до тази страница се извършва пренасочване към формата за логин
		$host  = $_SERVER['HTTP_HOST'];
		$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
		$extra = 'login_forma.php';
		header("Location: http://$host$uri/$extra"); //пренасочване към логин форма
		exit;	  
    }


  }


?>