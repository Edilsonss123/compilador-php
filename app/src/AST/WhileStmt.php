<?php

namespace Compilador\AST;

final class WhileStmt extends Statement
{
    public function __construct(
        public IExpr $condition,
        public IStmt $body
    ) {}
}
