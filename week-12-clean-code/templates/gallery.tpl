<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Галерия | Clean Code Demo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Clean Code Gallery</h1>
        <div class="user-info">
            <span>Здравей, {$username}!</span>
            <a href="logout.php">Изход</a>
        </div>
    </header>

    <main>
        {if $flash}
            <div class="alert alert-{$flash.type}">
                {$flash.message}
            </div>
        {/if}

        <section class="upload-section">
            <h2>Качване на изображение</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="{$csrf_token}">

                <div class="form-group">
                    <label for="image">Избери изображение:</label>
                    <input type="file" id="image" name="image" accept="image/*" required>
                    <small>Разрешени формати: JPG, PNG, GIF. Максимален размер: 10MB</small>
                </div>

                <button type="submit">Качи</button>
            </form>
        </section>

        <section class="gallery-section">
            <h2>Моите изображения</h2>

            {if $images|count > 0}
                <div class="gallery">
                    {foreach $images as $image}
                        <div class="gallery-item">
                            <img src="{$image->getPath()}" alt="Image {$image->getId()}" loading="lazy">
                        </div>
                    {/foreach}
                </div>
            {else}
                <p class="empty-state">Все още нямате качени изображения.</p>
            {/if}
        </section>
    </main>

    <footer>
        <p>Week 12: Clean Code Principles Demo</p>
    </footer>
</body>
</html>
