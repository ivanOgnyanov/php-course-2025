<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\FileUploaderInterface;
use App\Exceptions\FileUploadException;
use App\ValueObjects\UploadedFile;

/**
 * Secure image upload service.
 *
 * Clean Code Principles:
 * - Single Responsibility: Only handles image uploading
 * - Guard Clauses: Early returns for invalid states
 * - Small, focused validation methods
 * - Descriptive method names
 */
final class ImageUploadService implements FileUploaderInterface
{
    private readonly array $allowedExtensions;
    private readonly array $allowedMimeTypes;

    public function __construct(
        private readonly string $uploadDirectory,
        private readonly int $maxFileSize = 10485760,
        string $allowedExtensions = 'jpg,jpeg,png,gif',
        string $allowedMimeTypes = 'image/jpeg,image/png,image/gif'
    ) {
        $this->allowedExtensions = explode(',', $allowedExtensions);
        $this->allowedMimeTypes = explode(',', $allowedMimeTypes);
        $this->ensureUploadDirectoryExists();
    }

    /**
     * Upload image file.
     *
     * @throws FileUploadException
     */
    public function upload(UploadedFile $file): string
    {
        $this->validateFile($file);

        $destination = $this->generateDestinationPath($file);
        $this->moveFile($file, $destination);
        $this->setSecurePermissions($destination);

        return $destination;
    }

    public function delete(string $path): bool
    {
        if (!file_exists($path)) {
            return false;
        }

        return unlink($path);
    }

    /**
     * @throws FileUploadException
     */
    private function validateFile(UploadedFile $file): void
    {
        $this->validateNoUploadError($file);
        $this->validateFileSize($file);
        $this->validateExtension($file);
        $this->validateImageContent($file);
    }

    /**
     * @throws FileUploadException
     */
    private function validateNoUploadError(UploadedFile $file): void
    {
        if ($file->isEmpty()) {
            throw FileUploadException::noFileUploaded();
        }

        if ($file->hasError()) {
            throw FileUploadException::fromErrorCode($file->getErrorCode());
        }
    }

    /**
     * @throws FileUploadException
     */
    private function validateFileSize(UploadedFile $file): void
    {
        if ($file->getSize() > $this->maxFileSize) {
            throw FileUploadException::fileTooLarge($this->maxFileSize);
        }
    }

    /**
     * @throws FileUploadException
     */
    private function validateExtension(UploadedFile $file): void
    {
        if (!in_array($file->getExtension(), $this->allowedExtensions, true)) {
            throw FileUploadException::invalidExtension($this->allowedExtensions);
        }
    }

    /**
     * @throws FileUploadException
     */
    private function validateImageContent(UploadedFile $file): void
    {
        $imageInfo = @getimagesize($file->getTemporaryPath());

        if ($imageInfo === false) {
            throw FileUploadException::invalidImageContent();
        }

        if (!in_array($imageInfo['mime'], $this->allowedMimeTypes, true)) {
            throw FileUploadException::invalidImageContent();
        }
    }

    private function generateDestinationPath(UploadedFile $file): string
    {
        $timestamp = date('YmdHis');
        $randomPart = bin2hex(random_bytes(8));
        $extension = $file->getExtension();

        return sprintf(
            '%s%s_%s.%s',
            $this->uploadDirectory,
            $timestamp,
            $randomPart,
            $extension
        );
    }

    /**
     * @throws FileUploadException
     */
    private function moveFile(UploadedFile $file, string $destination): void
    {
        if (!move_uploaded_file($file->getTemporaryPath(), $destination)) {
            throw FileUploadException::uploadFailed();
        }
    }

    private function setSecurePermissions(string $path): void
    {
        chmod($path, 0644);
    }

    private function ensureUploadDirectoryExists(): void
    {
        if (!is_dir($this->uploadDirectory)) {
            mkdir($this->uploadDirectory, 0755, true);
        }
    }
}
