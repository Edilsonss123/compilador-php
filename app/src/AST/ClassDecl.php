<?php

namespace Compilador\AST;

final class ClassDecl extends Statement
{
    public function __construct(
        public string $name,
        public BlockStmt $body
    ) {}
}
