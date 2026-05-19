<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Repositories\ArticleRepository;
use Smarty\Smarty;

final class ArticleController extends BaseController
{
    public function __construct(
        Smarty $smarty,
        private readonly ArticleRepository $articleRepository,
    ) {
        parent::__construct($smarty);
    }

    public function show(int $id): void
    {
        $article = $this->articleRepository->findById($id);

        if (!$article) {
            http_response_code(404);
            echo '404 Not Found';
            return;
        }

        $this->articleRepository->incrementViewCount($id);

        $categoryIds = array_map(fn($c) => $c->categoryId, $article->categories);
        $similar = $this->articleRepository->findSimilar($id, $categoryIds);

        $this->render('article.tpl', [
            'article' => $article,
            'similar' => $similar,
        ]);
    }
}
