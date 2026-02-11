<?php

namespace Compilador\AST;

final class Program extends Node
{
    /**
     * @param IStmt[] $statements
     */
    public function __construct(
        public InitialStmt $initial,
        public array $statements
        ,
        public FinishStmt $finish
    ) {
    }
}
