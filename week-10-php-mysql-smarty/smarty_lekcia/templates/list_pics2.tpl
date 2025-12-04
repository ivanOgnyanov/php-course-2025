{* Image Gallery with Drag & Drop - jQuery UI *}
<div class="gallery-container">
	<h2 class="gallery-title">✨ Моите снимки (Drag & Drop)</h2>
	<p class="gallery-subtitle">Потребител: <strong>{$smarty.session.valid_user|escape}</strong></p>

	{if isset($snimki) && count($snimki) > 0}
		{* Area за drag & drop експерименти *}
		<div id="exploader" class="experiment-area">
			<p class="experiment-hint">⬇️ Плъзнете изображения тук за експеримент</p>
		</div>

		<div id="pics_container" class="drop-container"></div>

		{* Галерия със снимки *}
		<div id="pics_list" class="draggable-gallery">
			{foreach $snimki as $element}
				<div class="draggable-card">
					<div class="image-wrapper">
						<img src="{$element.pic_src|escape}"
						     alt="Image {$element@iteration}"
						     class="draggable_list gallery-image"
						     loading="lazy">
					</div>
					<div class="drag-handle">
						<span class="drag-icon">⋮⋮</span>
					</div>
				</div>
			{/foreach}
		</div>

		<div class="gallery-stats">
			<p>📊 Общо <strong>{$element@total}</strong> снимки в галерията</p>
		</div>
	{else}
		<div class="empty-state">
			<span class="empty-icon">📭</span>
			<h3>Няма качени снимки</h3>
			<p>Качете първата си снимка, за да започнете галерията!</p>
			<a href="upload_image.php" class="btn btn-primary">Качи снимка</a>
		</div>
	{/if}
</div>
