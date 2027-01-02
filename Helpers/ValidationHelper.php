<?php

declare(strict_types=1);

namespace Helpers;

use InvalidArgumentException;

class ValidationHelper
{
    public static function integer(
        mixed $value,
        int $min = PHP_INT_MIN,
        int $max = PHP_INT_MAX
    ): int {
        $value = filter_var(
            $value,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => $min,
                    'max_range' => $max,
                ],
            ]
        );

        if ($value === false) {
            throw new InvalidArgumentException(
                'The provided value is not a valid integer.'
            );
        }

        return $value;
    }
}