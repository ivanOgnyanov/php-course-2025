{* Подход 2: общият layout. Страниците го наследяват с {extends} и предефинират само блоковете, които се различават. *}
<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="utf-8">
    <title>{block name="title"}Снимки{/block}</title>
    <link rel="stylesheet" href="style.css">
    <script src="jquery.min.js"></script>
    <script src="jquery-ui.min.js"></script>
    {block name="scripts"}{/block}
</head>
<body>
    <div id="wrapper">
        <div id="header">{include file="header.tpl"}</div>
        <div id="left">
            <div id="mainnav">{include file="menu.tpl"}</div>
        </div>
        <div id="maincontent">
            {block name="content"}
                <p>Съдържание по подразбиране</p>
            {/block}
        </div>
        <div id="footer">{include file="footer.tpl"}</div>
    </div>
</body>
</html>
