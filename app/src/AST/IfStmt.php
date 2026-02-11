<?php

namespace Compilador\AST;

final class IfStmt extends Statement
{
    public function __construct(
        public IExpr $condition,
        public IStmt $thenBranch,
        public ?IStmt $elseBranch
    ) {}
}
