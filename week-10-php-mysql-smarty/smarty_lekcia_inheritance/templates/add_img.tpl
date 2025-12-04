{extends file="layout.tpl"}

{block name=content}
{if isset($result)}<div>{$result}</div>{/if}
<form enctype="multipart/form-data" method="POST">
Изберете снимка за качване: <input type="file" name="mainpic" class="kutii"/>
<input type="hidden" name="MAX_FILE_SIZE" value="10485760" />
<input type="submit" class="butoni" value="Запис"/>
</form>
{/block} 