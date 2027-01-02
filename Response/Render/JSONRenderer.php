<?php

declare(strict_types=1);

namespace Response\Render;

use Override;
use Response\HTTPRenderer;

class JSONRenderer implements HTTPRenderer
{
    public function __construct(
        private array $data
    ) {}

    #[Override]
    public function getFields(): array
    {
        return [
            'Content-Type' => 'application/json; charset=UTF-8'
        ];
    }

    #[Override]
    public function getContent(): string
    {
        return json_encode($this->data,JSON_THROW_ON_ERROR);    // JsonExceptionをスローするオプション
    }
}