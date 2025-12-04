<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\FileUploaderInterface;
use App\Contracts\ImageRepositoryInterface;
use App\Entities\Image;
use App\Entities\User;
use App\ValueObjects\UploadedFile;

/**
 * Gallery service orchestrating image operations.
 *
 * Clean Code Principles:
 * - Facade Pattern: Simplifies complex operations
 * - Dependency Injection: All dependencies passed in
 * - Single Responsibility: Coordinates gallery operations
 */
final class GalleryService
{
    public function __construct(
        private readonly ImageRepositoryInterface $imageRepository,
        private readonly FileUploaderInterface $uploader
    ) {
    }

    /**
     * Upload image for user.
     */
    public function uploadImage(User $user, UploadedFile $file): Image
    {
        $path = $this->uploader->upload($file);
        $image = Image::create($user->getId(), $path);
        $this->imageRepository->save($image);

        return $image;
    }

    /**
     * Get all images for user.
     *
     * @return Image[]
     */
    public function getUserImages(User $user): array
    {
        return $this->imageRepository->findByUserId($user->getId());
    }

    /**
     * Delete image.
     */
    public function deleteImage(int $imageId, string $path): bool
    {
        $this->uploader->delete($path);

        return $this->imageRepository->delete($imageId);
    }
}
