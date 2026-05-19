<?php

declare(strict_types=1);

namespace App\Core;

use App\Controllers\ArticleController;
use App\Controllers\CategoryController;
use App\Controllers\HomeController;
use App\Repositories\ArticleRepository;
use App\Repositories\CategoryRepository;
use PDO;
use Smarty\Smarty;

final class App
{
    private array $config;
    private Router $router;
    private Smarty $smarty;
    private PDO $pdo;
    private CategoryRepository $categoryRepository;
    private ArticleRepository $articleRepository;

    public function __construct()
    {
        $this->config = require __DIR__ . '/../../config.php';
        $this->pdo = Database::getInstance($this->config['db']);
        $this->smarty = $this->createSmarty();
        $this->categoryRepository = new CategoryRepository($this->pdo);
        $this->articleRepository = new ArticleRepository($this->pdo);
        $this->router = new Router();
        $this->registerRoutes();
    }

    public function run(): void
    {
        try {
            $this->router->dispatch(
                $_SERVER['REQUEST_METHOD'],
                $_SERVER['REQUEST_URI'],
            );
        } catch (\Throwable $e) {
            http_response_code(500);
            echo '500 Internal Server Error';

            if (getenv('APP_DEBUG')) {
                echo '<pre>' . htmlspecialchars($e->getMessage() . "\n" . $e->getTraceAsString()) . '</pre>';
            }
        }
    }

    private function registerRoutes(): void
    {
        $home = new HomeController($this->smarty, $this->categoryRepository, $this->articleRepository);
        $category = new CategoryController($this->smarty, $this->categoryRepository, $this->articleRepository);
        $article = new ArticleController($this->smarty, $this->articleRepository);

        $this->router->add('GET', '/', [$home, 'index']);
        $this->router->add('GET', '/category/{id}', [$category, 'show']);
        $this->router->add('GET', '/article/{id}', [$article, 'show']);
    }

    private function createSmarty(): Smarty
    {
        $smarty = new Smarty();
        $smarty->setTemplateDir($this->config['smarty']['template_dir']);
        $smarty->setCompileDir($this->config['smarty']['compile_dir']);
        $smarty->setCacheDir($this->config['smarty']['cache_dir']);

        return $smarty;
    }
}
