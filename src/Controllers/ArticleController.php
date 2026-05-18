<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;

final class ArticleController extends BaseController
{
    public function show(int $id): void
    {
        echo "Article #{$id}";
    }
}
