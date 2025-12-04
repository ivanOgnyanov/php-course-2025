<?php

declare(strict_types=1);

namespace App\Contracts;

use App\ValueObjects\UploadedFile;

/**
 * Contract for file upload handling.
 *
 * Clean Code: Dependency Inversion Principle
 * - High-level modules don't depend on low-level modules
 * - Both depend on abstractions
 */
interface FileUploaderInterface
{
    /**
     * Upload a file and return the stored path.
     *
     * @throws \App\Exceptions\FileUploadException
     */
    public function upload(UploadedFile $file): string;

    public function delete(string $path): bool;
}
