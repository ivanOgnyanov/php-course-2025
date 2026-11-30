{extends file="layout.tpl"}

{block name="title"}Моите снимки - {$smarty.block.parent}{/block}

{block name="scripts"}
    {include file="jquery.tpl"}
{/block}

{block name="content"}
    <p>Списък снимки на <strong>{$smarty.session.username}</strong></p>

    {if $photos}
        <div id="selected-photo"></div>
        <div id="photo-tiles"></div>
        <div id="photo-list">
            {foreach $photos as $photo}
                <img src="{$photo.file_path}" class="photo-thumb" alt="">
                {if $photo@iteration is div by 3}<br>{/if}   {* нов ред след всеки 3 снимки *}
            {/foreach}
            <p>Общо {$photo@total} снимки</p>
        </div>
    {else}
        <p>Няма намерени резултати</p>
    {/if}
{/block}
