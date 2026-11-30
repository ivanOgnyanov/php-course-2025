{* Подход 1: основният шаблон. Частите идват като готов HTML от fetch(), затова се извеждат с nofilter. *}
<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="utf-8">
    <title>Снимки</title>
    <link rel="stylesheet" href="style.css">
    <script src="jquery.min.js"></script>
    <script src="jquery-ui.min.js"></script>
    {$scripts nofilter}
</head>
<body>
    <div id="wrapper">
        <div id="header">{$header nofilter}</div>
        <div id="left">
            <div id="mainnav">{$menu nofilter}</div>
        </div>
        <div id="maincontent">{$content nofilter}</div>
        <div id="footer">{$footer nofilter}</div>
    </div>
</body>
</html>
