<?php

namespace Compilador\AST;

final class EchoStmt extends Statement
{
    public function __construct(
        public IExpr $expression
    ) {}
}
