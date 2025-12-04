<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * Exception for file upload failures.
 *
 * Clean Code: Each exception type describes a specific failure scenario
 */
final class FileUploadException extends DomainException
{
    public static function noFileUploaded(): self
    {
        return new self(
            'No file was uploaded',
            'Не е избран файл за качване'
        );
    }

    public static function fileTooLarge(int $maxSizeBytes): self
    {
        $maxSizeMB = round($maxSizeBytes / 1024 / 1024, 2);

        return new self(
            "File exceeds maximum size of {$maxSizeBytes} bytes",
            "Файлът е твърде голям. Максимален размер: {$maxSizeMB} MB"
        );
    }

    public static function invalidExtension(array $allowed): self
    {
        $extensions = implode(', ', $allowed);

        return new self(
            'Invalid file extension',
            "Неразрешено разширение. Разрешени: {$extensions}"
        );
    }

    public static function invalidImageContent(): self
    {
        return new self(
            'File is not a valid image',
            'Файлът не е валидно изображение'
        );
    }

    public static function uploadFailed(): self
    {
        return new self(
            'Failed to move uploaded file',
            'Грешка при качване на файла'
        );
    }

    public static function fromErrorCode(int $errorCode): self
    {
        $message = match ($errorCode) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Файлът е твърде голям',
            UPLOAD_ERR_PARTIAL => 'Файлът е частично качен',
            UPLOAD_ERR_NO_TMP_DIR => 'Липсва временна директория',
            UPLOAD_ERR_CANT_WRITE => 'Грешка при запис на диска',
            default => 'Неизвестна грешка при качване'
        };

        return new self("Upload error code: {$errorCode}", $message);
    }
}
