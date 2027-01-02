<?php

declare(strict_types=1);

namespace Response\Render;

use Exception;
use Override;
use Response\HTTPRenderer;

class HTMLRenderer implements HTTPRenderer
{
    public function __construct(
        private string $viewFile,
        private array $data = []
    ) {}

    #[Override]
    public function getFields(): array
    {
        return [
            'Content-Type' => 'text/html; charset=UTF-8'
        ];
    }

    #[Override]
    public function getContent(): string
    {
        $viewPath = $this->getViewPath($this->viewFile);

        if (!file_exists($viewPath)) {
            throw new Exception("View file {$viewPath} does not exist.");
        }

        extract($this->data);
        ob_start();
        require $viewPath;
        return $this->getHeader() . ob_get_clean() . $this->getFooter();
    }

    private function getHeader(): string
    {
        ob_start();

        require $this->getViewPath('layout/header');

        return ob_get_clean();
    }

    private function getFooter(): string
    {
        ob_start();

        require $this->getViewPath('layout/footer');

        return ob_get_clean();
    }

    private function getViewPath(string $path): string
    {
        return sprintf("%s/Views/%s.php", dirname(__DIR__, 2), $path);
    }
}