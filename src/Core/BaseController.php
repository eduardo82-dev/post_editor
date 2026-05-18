<?php

declare(strict_types=1);

namespace App\Core;

use Smarty\Smarty;

abstract class BaseController
{
    public function __construct(
        protected readonly Smarty $smarty,
    ) {}

    protected function render(string $template, array $data = []): void
    {
        foreach ($data as $key => $value) {
            $this->smarty->assign($key, $value);
        }

        $this->smarty->display($template);
    }
}
