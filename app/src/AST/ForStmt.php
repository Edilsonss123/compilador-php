<?php

namespace Compilador\AST;

final class ForStmt extends Statement
{
    public function __construct(
        public ?IExpr $init,
        public ?IExpr $condition,
        public ?IExpr $increment,
        public IStmt $body
    ) {}
}
