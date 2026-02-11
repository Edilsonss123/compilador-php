<?php

namespace Compilador\AST;

final class ReturnStmt extends Statement
{
    public function __construct(
        public ?IExpr $value
    ) {}
}
