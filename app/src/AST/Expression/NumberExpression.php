<?php

namespace Compilador\AST\Expression;

use Compilador\AST\Expression;

final class NumberExpression extends Expression
{
    public function __construct(
        public int|float $value
    ) {
    }
}
