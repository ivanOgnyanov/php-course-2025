<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories;

use App\Contracts\ImageRepositoryInterface;
use App\Entities\Image;
use App\Infrastructure\Database\DatabaseConnection;

/**
 * MySQL implementation of ImageRepository.
 *
 * Clean Code: Same principles as UserRepository
 */
final class MySqlImageRepository implements ImageRepositoryInterface
{
    public function __construct(
        private readonly DatabaseConnection $database
    ) {
    }

    /**
     * @return Image[]
     */
    public function findByUserId(int $userId): array
    {
        $statement = $this->database->query(
            'SELECT id, id_user, pic_src, uploaded_at
             FROM users_pics
             WHERE id_user = ?
             ORDER BY id DESC',
            [$userId]
        );

        return array_map(
            fn(array $row) => Image::fromDatabase($row),
            $statement->fetchAll()
        );
    }

    public function save(Image $image): bool
    {
        $this->database->query(
            'INSERT INTO users_pics (id_user, pic_src) VALUES (?, ?)',
            [$image->getUserId(), $image->getPath()]
        );

        return true;
    }

    public function delete(int $imageId): bool
    {
        $this->database->query(
            'DELETE FROM users_pics WHERE id = ?',
            [$imageId]
        );

        return true;
    }
}
