<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Repositories\ArticleRepository;
use App\Repositories\CategoryRepository;
use Smarty\Smarty;

final class CategoryController extends BaseController
{
    public function __construct(
        Smarty $smarty,
        private readonly CategoryRepository $categoryRepository,
        private readonly ArticleRepository $articleRepository,
    ) {
        parent::__construct($smarty);
    }

    public function show(int $id): void
    {
        $category = $this->categoryRepository->findById($id);

        if (!$category) {
            http_response_code(404);
            echo '404 Not Found';
            return;
        }

        $sort = $_GET['sort'] ?? 'date';
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 6;

        $articles = $this->articleRepository->findByCategory($id, $sort, $page, $perPage);
        $total = $this->articleRepository->countByCategory($id);
        $totalPages = (int) ceil($total / $perPage);

        $this->render('category.tpl', [
            'category'    => $category,
            'articles'    => $articles,
            'sort'        => $sort,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
        ]);
    }
}
