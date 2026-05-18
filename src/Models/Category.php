<?php

declare(strict_types=1);

namespace App\Models;

final readonly class Category
{
    public function __construct(
        public int $categoryId,
        public string $name,
        public string $description,
        public string $createdAt,
    ) {}

    public static function fromArray(array $row): self
    {
        return new self(
            categoryId: (int) $row['category_id'],
            name: $row['name'],
            description: $row['description'] ?? '',
            createdAt: $row['created_at'],
        );
    }
}
