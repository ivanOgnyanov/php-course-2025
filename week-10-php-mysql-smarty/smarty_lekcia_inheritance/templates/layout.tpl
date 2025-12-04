<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>{block name=title}Page title{/block}</title>
<link rel="stylesheet" href="style.css" type="text/css" />
<script src="jquery.min.js"></script>
<script src="jquery-ui-1.10.4.custom.min.js"></script>
{block name=scripts}{/block}
</head>

<body>
	<div id="wrapper">
		<div id="header">
			{include file="header.tpl"}
		</div>

		<div id="left">
			<div id="mainnav">
				{include file="menu.tpl"}
			</div>
		</div>

		<div id="maincontent">
			{block name=content}
				<p>Default content</p>
			{/block}
		</div>

		<div id="footer">
			{include file="footer.tpl"}
		</div>
	</div>
</body>
</html>
