{extends file="layout.tpl"}

{block name=scripts}
{include file="jquery.tpl"}
{/block}

{block name=content}
<p>Списък снимки на <strong>{$smarty.session.valid_user}</strong></p>

{if $snimki}
<div id="exploader" style="margin-left:auto; width:650px; margin-right:auto;text-align:center;"></div>
<div id="pics_container" style="margin-left:auto; width:650px; margin-right:auto;text-align:center;"></div>
<div id="pics_list" style="margin-left:auto; width:650px; margin-right:auto">
{foreach $snimki as $element}
<img src="{$element.pic_src}" class="draggable_list" alt="" style="width:200px">
{if $element@iteration is div by 3}<br/>{/if}
{foreachelse}
<p>Няма намерени резултати</p>
{/foreach}
<p>Общо {$element@total} снимки</p>
</div>
{/if}
{/block}