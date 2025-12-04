{* Image Gallery Template - Card Layout *}
<div class="gallery-container">
	<h2 class="gallery-title">🖼️ Моите снимки</h2>

	{if isset($snimkinapotrebiteli) && count($snimkinapotrebiteli) > 0}
		<div class="image-grid">
			{foreach $snimkinapotrebiteli as $element}
				<div class="image-card">
					<div class="image-wrapper">
						<img src="{$element.pic_src|escape}" alt="Image {$element@iteration}" class="gallery-image" loading="lazy">
					</div>
					<div class="image-info">
						<span class="image-number">#{$element@iteration}</span>
						<span class="image-total">от {$element@total}</span>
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
