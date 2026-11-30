<nav id="menu">
    <a href="index.php">Начало</a>
    <hr>
    <a href="upload_image.php">Качи снимка</a>
    <a href="list_pics.php">Списък снимки</a>
    <a href="list_pics2.php">Списък снимки 2</a>
    {if $smarty.session.role == 'admin'}
        <hr>
        <a href="admin.php">Администрация</a>
    {/if}
    <hr>
    {* Изходът е POST с CSRF токен, а не линк - вж. logout.php *}
    <form method="POST" action="logout.php" class="logout-form">
        <input type="hidden" name="csrf_token" value="{$csrfToken}">
        <button type="submit">Изход</button>
    </form>
</nav>
