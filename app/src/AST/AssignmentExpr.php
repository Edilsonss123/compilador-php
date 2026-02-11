<?php

namespace Compilador\AST;

use Compilador\AST\Expression\IdentifierExpression;

final class AssignmentExpr extends Expression
{
    public function __construct(
        public IdentifierExpression $target,
        public IExpr $value
    ) {}
}
