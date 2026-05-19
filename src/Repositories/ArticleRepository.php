<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Article;
use App\Models\Category;
use PDO;
use PDOStatement;

final readonly class ArticleRepository
{
    public function __construct(
        private PDO $pdo,
    ) {}

    public function findById(int $id): ?Article
    {
        $query = $this->createStatementQuery('SELECT * FROM articles WHERE article_id = ?', [$id]);
        $row = $query->fetch();

        if (!$row) {
            return null;
        }

        return Article::fromArray($row, $this->getCategoriesForArticle($id));
    }

    public function findLatestByCategory(int $categoryId, int $limit = 3): array
    {
        $sql = '
            SELECT a.*
            FROM articles a
            INNER JOIN article_categories ac ON ac.article_id = a.article_id
            WHERE ac.category_id = ?
            ORDER BY a.created_at DESC
            LIMIT ?
        ';

        $query = $this->createStatementQuery($sql, [$categoryId, $limit]);

        return array_map(fn(array $row) => Article::fromArray($row), $query->fetchAll());
    }

    public function findByCategory(int $categoryId, string $sort = 'date', int $page = 1, int $perPage = 6): array
    {
        $orderBy = $sort === 'views' ? 'a.view_count DESC' : 'a.created_at DESC';
        $offset = ($page - 1) * $perPage;

        $sql = "
            SELECT a.*
            FROM articles a
            INNER JOIN article_categories ac ON ac.article_id = a.article_id
            WHERE ac.category_id = ?
            ORDER BY {$orderBy}
            LIMIT ? OFFSET ?
        ";

        $query = $this->createStatementQuery($sql, [$categoryId, $perPage, $offset]);

        return array_map(fn(array $row) => Article::fromArray($row), $query->fetchAll());
    }

    public function countByCategory(int $categoryId): int
    {
        $sql = '
            SELECT COUNT(*)
            FROM articles a
            INNER JOIN article_categories ac ON ac.article_id = a.article_id
            WHERE ac.category_id = ?
        ';

        $query = $this->createStatementQuery($sql, [$categoryId]);

        return (int) $query->fetchColumn();
    }

    public function findSimilar(int $articleId, array $categoryIds, int $limit = 3): array
    {
        if (empty($categoryIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));

        $sql = "
            SELECT a.*, COUNT(ac.category_id) AS relevance
            FROM articles a
            INNER JOIN article_categories ac ON ac.article_id = a.article_id
            WHERE ac.category_id IN ({$placeholders})
              AND a.article_id != ?
            GROUP BY a.article_id
            ORDER BY relevance DESC, a.created_at DESC
            LIMIT ?
        ";

        $query = $this->createStatementQuery($sql, [...$categoryIds, $articleId, $limit]);

        return array_map(fn(array $row) => Article::fromArray($row), $query->fetchAll());
    }

    public function incrementViewCount(int $id): void
    {
        $this->createStatementQuery(
            'UPDATE articles SET view_count = view_count + 1 WHERE article_id = ?',
            [$id],
        );
    }

    private function getCategoriesForArticle(int $articleId): array
    {
        $sql = '
            SELECT c.*
            FROM categories c
            INNER JOIN article_categories ac ON ac.category_id = c.category_id
            WHERE ac.article_id = ?
            ORDER BY c.name
        ';

        $query = $this->createStatementQuery($sql,[$articleId]);

        return array_map(Category::fromArray(...), $query->fetchAll());
    }

    private function createStatementQuery(string $sql, array $bindings): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($bindings);

        return $stmt;
    }
}
