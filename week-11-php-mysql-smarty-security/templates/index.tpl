<!DOCTYPE html>
<html lang="bg">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Instagram Gallery - Smarty Demo</title>

	{* CSS Стилове *}
	<link rel="stylesheet" href="style.css" type="text/css" />

	{* jQuery Libraries *}
	<script src="jquery.min.js"></script>
	<script src="jquery-ui-1.10.4.custom.min.js"></script>

	{* Допълнителни скриптове (jQuery plugins, etc.) *}
	{$scripts}
</head>

<body>
	<div id="wrapper">
		{* Header Section *}
		<header id="header">
			{$header}
		</header>

		{* Navigation Sidebar *}
		<aside id="sidebar">
			<nav id="mainnav">
				{$menu}
			</nav>
		</aside>

		{* Main Content Area *}
		<main id="maincontent">
			{$maincontent}
		</main>

		{* Footer Section *}
		<footer id="footer">
			{$footer}
		</footer>
	</div>
</body>
</html>
