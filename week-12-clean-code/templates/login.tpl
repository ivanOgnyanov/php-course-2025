<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход | Clean Code Gallery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <h2>Вход в системата</h2>

        {if $flash}
            <div class="alert alert-{$flash.type}">
                {$flash.message}
            </div>
        {/if}

        <form method="POST" action="authenticate.php">
            <input type="hidden" name="csrf_token" value="{$csrf_token}">

            <div class="form-group">
                <label for="username">Потребителско име:</label>
                <input type="text" id="username" name="username" required
                       autocomplete="username"
                       minlength="3" maxlength="50"
                       pattern="[a-zA-Z0-9_]+"
                       title="Само букви, цифри и подчертавка">
            </div>

            <div class="form-group">
                <label for="password">Парола:</label>
                <input type="password" id="password" name="password" required
                       autocomplete="current-password"
                       minlength="6">
            </div>

            <div class="form-group">
                <button type="submit">Вход</button>
            </div>
        </form>
    </div>
</body>
</html>
