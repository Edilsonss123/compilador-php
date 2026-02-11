<?php

namespace Compilador\AST;

final class ExpressionStmt extends Statement
{
    public function __construct(
        public IExpr $expression
    ) {}
}
