<?php
// Разрязва снимка на парчета (за ефекта „експлозия“ в list_pics2.php).
// Извиква се с AJAX: explode.php?src=pics/име.jpg
require_once __DIR__ . '/../src/bootstrap.php';
require_once APP_ROOT . '/src/auth.php';

requireLogin($mysqli);

const TILE_COLUMNS = 3;
const TILE_ROWS = 2;
const TILES_DIR = 'pics/tiles';

/**
 * Разрязва изображението на $columns x $rows парчета и ги записва в pics/tiles/.
 * Връща пътищата до парчетата - ред по ред, отляво надясно.
 */
function splitImageIntoTiles(string $imagePath, int $columns, int $rows): array
{
    $source = imagecreatefromstring(file_get_contents(__DIR__ . '/' . $imagePath));
    $tileWidth = intdiv(imagesx($source), $columns);
    $tileHeight = intdiv(imagesy($source), $rows);
    $baseName = pathinfo($imagePath, PATHINFO_FILENAME);

    if (!is_dir(__DIR__ . '/' . TILES_DIR)) {
        mkdir(__DIR__ . '/' . TILES_DIR, 0755, true);
    }

    $tilePaths = [];
    for ($row = 0; $row < $rows; $row++) {
        for ($column = 0; $column < $columns; $column++) {
            $tilePath = sprintf('%s/%s_%d_%d.jpg', TILES_DIR, $baseName, $row, $column);

            if (!is_file(__DIR__ . '/' . $tilePath)) {   // вече разрязана снимка не се обработва отново
                $tile = imagecreatetruecolor($tileWidth, $tileHeight);
                imagecopy($tile, $source, 0, 0, $column * $tileWidth, $row * $tileHeight, $tileWidth, $tileHeight);
                imagejpeg($tile, __DIR__ . '/' . $tilePath);
            }
            $tilePaths[] = $tilePath;
        }
    }

    return $tilePaths;
}

$photoPath = $_GET['src'] ?? '';

// Разрешени са само снимки на влезлия потребител - пътят се сверява с базата (A01 и path traversal):
// не може да се подаде чужда снимка или произволен файл (например ../.env)
$isOwnPhoto = is_string($photoPath) && $mysqli->execute_query(
    'SELECT 1 FROM photos WHERE user_id = ? AND file_path = ?',
    [$_SESSION['user_id'], $photoPath]
)->num_rows === 1;

if (!$isOwnPhoto || !is_file(__DIR__ . '/' . $photoPath)) {
    http_response_code(404);
    exit;
}

foreach (splitImageIntoTiles($photoPath, TILE_COLUMNS, TILE_ROWS) as $tilePath) {
    echo '<img src="' . htmlspecialchars($tilePath) . '" class="photo-tile" alt="">';
}
