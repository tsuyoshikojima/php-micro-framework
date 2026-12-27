<?php

declare(strict_types=1);

namespace Commands;

class Argument
{
    public function __construct(
        private string $argument,
        private string $description = '',
        private bool $required = true,  // オプションの指定が必須か
        private bool $allowAsShort = false  // 短縮形を許可するか
    ){}

    public function getArgument(): string
    {
        return $this->argument;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function description(string $description): Argument
    {
        $this->description = $description;
        return $this;   // インスタンスを返すことによってメソッドチェーンが可能になる
    }

    public function isRequired(): bool
    {
        return $this->required;
    }

    public function required(bool $required): Argument
    {
        $this->required = $required;
        return $this;
    }

    public function isShortAllowed(): bool
    {
        return $this->allowAsShort;
    }

    public function allowAsShort(bool $allowAsShort): Argument
    {
        $this->allowAsShort = $allowAsShort;
        return $this;
    }
}