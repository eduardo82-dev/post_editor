<?php

declare(strict_types=1);

namespace App\Models;

final readonly class Article
{
    public function __construct(
        public int     $articleId,
        public string  $title,
        public string  $description,
        public string  $text,
        public ?string $image,
        public int     $viewCount,
        public string  $createdAt,
        public array   $categories = [],
    ) {}

    public static function fromArray(array $row, array $categories = []): self
    {
        return new self(
            articleId: (int) $row['article_id'],
            title: $row['title'],
            description: $row['description'],
            text: $row['text'],
            image: $row['image'] ?? null,
            viewCount: (int) $row['view_count'],
            createdAt: $row['created_at'],
            categories: $categories,
        );
    }
}
