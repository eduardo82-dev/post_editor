<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Category;
use PDO;

final readonly class CategoryRepository
{
    public function __construct(
        private PDO $pdo,
    ) {}

    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM categories ORDER BY name');

        return array_map(Category::fromArray(...), $stmt->fetchAll());
    }

    public function findById(int $id): ?Category
    {
        $stmt = $this->pdo->prepare('SELECT * FROM categories WHERE category_id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? Category::fromArray($row) : null;
    }

    public function findWithArticles(): array
    {
        $sql = '
            SELECT c.*
            FROM categories c
            WHERE EXISTS (
                SELECT 1 FROM article_categories ac WHERE ac.category_id = c.category_id
            )
            ORDER BY c.name
        ';

        $stmt = $this->pdo->query($sql);

        return array_map(Category::fromArray(...), $stmt->fetchAll());
    }
}
