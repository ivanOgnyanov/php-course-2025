<?php
/**
 * Image Upload Class
 * ЗАБЕЛЕЖКА: Този клас демонстрира СИГУРНО качване на файлове
 */

namespace App\FileUpload;

class ImageUpload
{
    private array $allowedExtensions;
    private array $allowedMimeTypes;
    private int $maxFileSize;
    private string $uploadDir;
    private ?string $error = null;

    public function __construct()
    {
        $this->allowedExtensions = explode(',', $_ENV['ALLOWED_EXTENSIONS'] ?? 'jpg,jpeg,png,gif');
        $this->allowedMimeTypes = explode(',', $_ENV['ALLOWED_MIME_TYPES'] ?? 'image/jpeg,image/png,image/gif');
        $this->maxFileSize = (int)($_ENV['UPLOAD_MAX_SIZE'] ?? 10485760); // 10MB
        $this->uploadDir = $_ENV['UPLOAD_DIR'] ?? 'pics/';

        // Създаване на upload директория ако не съществува
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    /**
     * Upload image
     * ЗАБЕЛЕЖКА: Виждайте многослойната валидация!
     *
     * @param array $file $_FILES['fieldname'] array
     * @return string|false Path to uploaded file or false on error
     */
    public function upload(array $file): string|false
    {
        // 1. Проверка за upload грешки
        if (!$this->validateUploadError($file['error'])) {
            return false;
        }

        // 2. Проверка на размера
        if (!$this->validateFileSize($file['size'])) {
            $this->error = 'Файлът е твърде голям. Максимален размер: ' .
                          round($this->maxFileSize / 1024 / 1024, 2) . ' MB';
            return false;
        }

        // 3. Проверка на разширението
        $extension = $this->getFileExtension($file['name']);
        if (!$this->validateExtension($extension)) {
            $this->error = 'Неразрешено разширение. Разрешени: ' . implode(', ', $this->allowedExtensions);
            return false;
        }

        // 4. ВАЖНО: Проверка на реалното съдържание (не само MIME type!)
        if (!$this->validateImageContent($file['tmp_name'])) {
            $this->error = 'Файлът не е валидно изображение';
            return false;
        }

        // 5. Генериране на безопасно име
        $safeFilename = $this->generateSafeFilename($extension);
        $destination = $this->uploadDir . $safeFilename;

        // 6. Преместване на файла
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $this->error = 'Грешка при качване на файла';
            error_log('Failed to move uploaded file to: ' . $destination);
            return false;
        }

        // 7. Задаване на правилни permissions (НЕ 777!)
        chmod($destination, 0644);

        return $destination;
    }

    /**
     * Validate upload error code
     */
    private function validateUploadError(int $error): bool
    {
        if ($error === UPLOAD_ERR_OK) {
            return true;
        }

        $this->error = match($error) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Файлът е твърде голям',
            UPLOAD_ERR_PARTIAL => 'Файлът е частично качен',
            UPLOAD_ERR_NO_FILE => 'Не е избран файл',
            UPLOAD_ERR_NO_TMP_DIR => 'Липсва временна директория',
            UPLOAD_ERR_CANT_WRITE => 'Грешка при запис на диска',
            UPLOAD_ERR_EXTENSION => 'PHP extension спря качването',
            default => 'Неизвестна грешка при качване'
        };

        return false;
    }

    /**
     * Validate file size
     */
    private function validateFileSize(int $size): bool
    {
        return $size > 0 && $size <= $this->maxFileSize;
    }

    /**
     * Get file extension
     */
    private function getFileExtension(string $filename): string
    {
        return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    }

    /**
     * Validate file extension
     */
    private function validateExtension(string $extension): bool
    {
        return in_array($extension, $this->allowedExtensions, true);
    }

    /**
     * Validate image content (не само MIME type!)
     * ЗАБЕЛЕЖКА: getimagesize() проверява реалното съдържание на файла!
     */
    private function validateImageContent(string $filePath): bool
    {
        // getimagesize() връща FALSE ако файлът не е валидно изображение
        $imageInfo = @getimagesize($filePath);

        if ($imageInfo === false) {
            return false;
        }

        // Допълнителна проверка на MIME type
        return in_array($imageInfo['mime'], $this->allowedMimeTypes, true);
    }

    /**
     * Generate safe filename
     * ЗАБЕЛЕЖКА: НИКОГА не използвайте директно потребителското име!
     */
    private function generateSafeFilename(string $extension): string
    {
        // Timestamp + random bytes = уникално име
        $timestamp = date('YmdHis');
        $random = bin2hex(random_bytes(8));

        return "{$timestamp}_{$random}.{$extension}";
    }

    /**
     * Get last error message
     */
    public function getError(): ?string
    {
        return $this->error;
    }
}
