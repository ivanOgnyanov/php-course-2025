<p>Списък снимки</p>

{foreach $photos as $photo}
    <img src="{$photo.file_path}" class="photo-thumb" alt="">
    {if $photo@iteration is div by 3}<br>{/if}
{foreachelse}
    <p>Няма намерени резултати</p>
{/foreach}
