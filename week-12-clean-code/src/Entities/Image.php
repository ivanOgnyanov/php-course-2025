<?php

declare(strict_types=1);

namespace App\Entities;

use DateTimeImmutable;

/**
 * Image entity representing an uploaded image.
 *
 * Clean Code: Entities encapsulate business rules
 */
final class Image
{
    public function __construct(
        private readonly ?int $id,
        private readonly int $userId,
        private readonly string $path,
        private readonly DateTimeImmutable $uploadedAt,
    ) {
    }

    public static function create(int $userId, string $path): self
    {
        return new self(null, $userId, $path, new DateTimeImmutable());
    }

    public static function fromDatabase(array $row): self
    {
        return new self(
            (int) $row['id'],
            (int) $row['id_user'],
            $row['pic_src'],
            new DateTimeImmutable($row['uploaded_at']),
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getUploadedAt(): DateTimeImmutable
    {
        return $this->uploadedAt;
    }
}
