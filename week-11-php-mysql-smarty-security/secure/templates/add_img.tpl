{extends file="layout.tpl"}

{block name="title"}Качване на снимка - {$smarty.block.parent}{/block}

{block name="content"}
    {if isset($message)}<div class="message">{$message}</div>{/if}
    <form enctype="multipart/form-data" method="POST">
        <input type="hidden" name="csrf_token" value="{$csrfToken}">
        <input type="hidden" name="MAX_FILE_SIZE" value="{$maxUploadSize}">
        Изберете снимка за качване: <input type="file" name="photo" accept="image/*" required>
        <input type="submit" value="Запис">
    </form>
{/block}
