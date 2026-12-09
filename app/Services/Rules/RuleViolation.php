<?php

declare(strict_types=1);

namespace App\Services\Rules;

use RuntimeException;

/** A business rule refused the operation. $rule is a stable machine-readable reason code. */
final class RuleViolation extends RuntimeException
{
    /** @param array<string,string|int> $params placeholders for the translated message, e.g. ['code' => '6740200099'] */
    public function __construct(public readonly string $rule, string $message, public readonly array $params = [])
    {
        parent::__construct($message);
    }
}
