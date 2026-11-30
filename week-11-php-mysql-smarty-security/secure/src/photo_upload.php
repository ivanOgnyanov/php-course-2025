<?php
// Проверка и запис на качена снимка. Използва се от public/upload_image.php.
const MAX_UPLOAD_SIZE = 10 * 1024 * 1024;   // 10 MB
const ALLOWED_IMAGE_TYPES = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP];
const PHOTOS_DIR = 'pics';                  // спрямо public/

/**
 * Записва качената снимка в public/pics/ и в таблицата photos.
 * Връща съобщение за резултата, което се показва на потребителя.
 */
function saveUploadedPhoto(array $file, int $userId, mysqli $mysqli): string
{
    if (!isset($file['error']) || !is_int($file['error'])) {
        return 'Изберете един файл.';
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return uploadErrorMessage($file['error']);
    }
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        return 'Максималният допустим размер е 10 MB.';
    }

    // Типът се проверява по съдържанието на файла, а не по $file['type'], който идва от браузъра
    $imageInfo = getimagesize($file['tmp_name']);
    if ($imageInfo === false || !in_array($imageInfo[2], ALLOWED_IMAGE_TYPES, true)) {
        return 'Разрешено е качването само на снимки (JPEG, PNG, GIF, WebP).';
    }

    // Името и разширението се определят от сървъра - името от потребителя не се използва
    $photoPath = PHOTOS_DIR . '/' . bin2hex(random_bytes(16)) . image_type_to_extension($imageInfo[2]);

    if (!move_uploaded_file($file['tmp_name'], APP_ROOT . '/public/' . $photoPath)) {
        return 'Проблем при запис в директорията.';
    }

    $mysqli->execute_query('INSERT INTO photos (user_id, file_path) VALUES (?, ?)', [$userId, $photoPath]);

    return 'Файлът „' . $file['name'] . '“ беше качен успешно.';
}

function uploadErrorMessage(int $errorCode): string
{
    return match ($errorCode) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Твърде голям файл.',
        UPLOAD_ERR_PARTIAL => 'Файлът е частично качен.',
        UPLOAD_ERR_NO_FILE => 'Не е избран файл.',
        default => 'Файлът не е качен. Проблем на сървъра.',
    };
}
