<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Entities\Image;

/**
 * Contract for image data access.
 *
 * Clean Code: Single Responsibility - only handles image persistence
 */
interface ImageRepositoryInterface
{
    /**
     * @return Image[]
     */
    public function findByUserId(int $userId): array;

    public function save(Image $image): bool;

    public function delete(int $imageId): bool;
}
