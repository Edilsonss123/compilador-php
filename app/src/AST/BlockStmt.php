<?php

namespace Compilador\AST;

final class BlockStmt extends Statement
{
    /**
     * @param IStmt[] $statements
     */
    public function __construct(
        public array $statements
    ) {}
}
