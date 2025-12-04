{* ЗАБЕЛЕЖКА: Този template демонстрира CSRF защита и HTML5 file validation *}
{if isset($result)}<div class="result-message">{$result}</div>{/if}
<form enctype="multipart/form-data" method="POST">
	{* CSRF Token - защита от Cross-Site Request Forgery атаки *}
	<input type="hidden" name="csrf_token" value="{$csrf_token}">

	<label for="mainpic">Изберете снимка за качване:</label>
	<input type="file" name="mainpic" id="mainpic" class="kutii" accept="image/jpeg,image/png,image/gif" required />

	<input type="hidden" name="MAX_FILE_SIZE" value="10485760" />
	<input type="submit" class="butoni" value="Запис"/>
</form> 