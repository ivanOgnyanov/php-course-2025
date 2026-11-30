<?php
require_once __DIR__ . '/auth.php';

const MAX_SIZE = 10 * 1024 * 1024;   // 10 MB
const ALLOWED_TYPES = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP];

$message = '';
$uploaded = null;

if (!empty($_FILES['mainpic'])) {
    $file = $_FILES['mainpic'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $message = match ($file['error']) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Твърде голям файл.',
            UPLOAD_ERR_PARTIAL => 'Файлът е частично качен.',
            UPLOAD_ERR_NO_FILE => 'Не е избран файл.',
            default => 'Файлът не е качен. Проблем на сървъра.',
        };
    } elseif ($file['size'] > MAX_SIZE) {
        $message = 'Максималният допустим размер е 10 MB.';
    } else {
        // Типът се проверява по съдържанието на файла, а не по $file['type'], който идва от браузъра
        $info = getimagesize($file['tmp_name']);

        if ($info === false || !in_array($info[2], ALLOWED_TYPES, true)) {
            $message = 'Разрешено е качването само на снимки (JPEG, PNG, GIF, WebP).';
        } else {
            // Името се генерира от сървъра - името от потребителя не се използва
            $upfile = 'pics/' . bin2hex(random_bytes(16)) . image_type_to_extension($info[2]);

            if (!move_uploaded_file($file['tmp_name'], $upfile)) {
                $message = 'Проблем при запис в директорията.';
            } else {
                $mysqli->execute_query(
                    'INSERT INTO users_pics (id_user, pic_src) VALUES (?, ?)',
                    [$_SESSION['user_id'], $upfile]
                );
                $uploaded = $upfile;
                $message = 'Файлът „' . $file['name'] . '“ беше качен успешно.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="bg">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Качване на снимка</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<form enctype="multipart/form-data" method="POST">
		<p>Изберете снимка за качване:</p>
		<input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_SIZE ?>" />
		<p><input type="file" name="mainpic" accept="image/*" required /></p>
		<p><input type="submit" value="Качи" /></p>

		<?php if ($message !== ''): ?>
			<p><?= htmlspecialchars($message) ?></p>
		<?php endif; ?>
		<?php if ($uploaded !== null): ?>
			<img src="<?= htmlspecialchars($uploaded) ?>" alt="" style="width: 250px; border-radius: 10%;" />
		<?php endif; ?>

		<br><p><a href="list_pics.php">Списък снимки</a> · <a href="index.php">Начало</a> · <a href="logout.php">Изход</a></p>
	</form>
</body>
</html>
