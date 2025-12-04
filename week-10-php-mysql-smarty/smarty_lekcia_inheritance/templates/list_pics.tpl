{extends file="layout.tpl"}

{block name=content}
<p>Списък снимки</p>

{foreach $snimkinapotrebiteli as $element}
	<img src="{$element.pic_src}" alt="" style="width:200px">
	{if $element@iteration % 3 == 0}<br/>{/if}
{foreachelse}
	<p>Няма намерени резултати</p>
{/foreach}
{/block}

