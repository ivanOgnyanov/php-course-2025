{extends file="layout.tpl"}

{block name="title"}Моите снимки - {$smarty.block.parent}{/block}

{block name="content"}
    <p>Списък снимки</p>
    {foreach $photos as $photo}
        <img src="{$photo.file_path}" class="photo-thumb" alt="">
        {if $photo@iteration is div by 3}<br>{/if}
    {foreachelse}
        <p>Няма намерени резултати</p>
    {/foreach}
{/block}
