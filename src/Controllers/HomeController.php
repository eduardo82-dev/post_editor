<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Repositories\ArticleRepository;
use App\Repositories\CategoryRepository;
use Smarty\Smarty;

final class HomeController extends BaseController
{
    public function __construct(
        Smarty $smarty,
        private readonly CategoryRepository $categoryRepository,
        private readonly ArticleRepository $articleRepository,
    ) {
        parent::__construct($smarty);
    }

    public function index(): void
    {
        $categories = $this->categoryRepository->findWithArticles();

        $data = [];
        foreach ($categories as $category) {
            $data[] = [
                'category' => $category,
                'articles' => $this->articleRepository->findLatestByCategory($category->categoryId),
            ];
        }

        $this->render('home.tpl', ['sections' => $data]);
    }
}
