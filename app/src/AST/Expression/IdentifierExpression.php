<?php

namespace Compilador\AST\Expression;

use Compilador\AST\Expression;

final class IdentifierExpression extends Expression
{
    public function __construct(
        public string $name
    ) {
    }
}
