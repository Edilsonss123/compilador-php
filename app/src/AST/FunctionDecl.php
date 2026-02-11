<?php

namespace Compilador\AST;

final class FunctionDecl extends Statement
{
    /**
     * @param string[] $params
     */
    public function __construct(
        public string $name,
        public array $params,
        public BlockStmt $body
    ) {}
}
