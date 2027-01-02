<?php

declare(strict_types=1);

namespace Response;

interface HTTPRenderer
{
    public function getFields(): array;

    public function getContent(): string;
}