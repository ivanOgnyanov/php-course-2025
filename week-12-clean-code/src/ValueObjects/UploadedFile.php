<?php

declare(strict_types=1);

namespace App\ValueObjects;

/**
 * Value Object representing an uploaded file.
 *
 * Clean Code Principles:
 * - Value Objects are immutable
 * - They validate themselves on construction
 * - They encapsulate related data
 */
final readonly class UploadedFile
{
    public function __construct(
        private string $temporaryPath,
        private string $originalName,
        private int $size,
        private int $errorCode,
    ) {
    }

    public static function fromGlobal(array $fileData): self
    {
        return new self(
            $fileData['tmp_name'],
            $fileData['name'],
            (int) $fileData['size'],
            (int) $fileData['error'],
        );
    }

    public function getTemporaryPath(): string
    {
        return $this->temporaryPath;
    }

    public function getOriginalName(): string
    {
        return $this->originalName;
    }

    public function getSize(): int
    {
        return $this->size;
    }

    public function getErrorCode(): int
    {
        return $this->errorCode;
    }

    public function getExtension(): string
    {
        return strtolower(pathinfo($this->originalName, PATHINFO_EXTENSION));
    }

    public function hasError(): bool
    {
        return $this->errorCode !== UPLOAD_ERR_OK;
    }

    public function isEmpty(): bool
    {
        return empty($this->originalName) || $this->errorCode === UPLOAD_ERR_NO_FILE;
    }
}
